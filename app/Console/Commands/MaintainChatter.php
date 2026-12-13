<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;
use Webkul\Chatter\Models\Attachment;
use Webkul\Chatter\Models\Message;
use Webkul\Chatter\Notifications\ChatterDatabaseNotification;
use Webkul\Chatter\Services\ChatterNotificationService;
use Webkul\Security\Models\User;

#[Signature('chatter:maintain {--tenant=} {--escalate} {--privatize} {--retain-days=} {--apply}')]
#[Description('Preview or apply overdue activity alerts, private storage migration or attachment retention')]
class MaintainChatter extends Command
{
    private int $errors = 0;

    public function handle(): int
    {
        $days = $this->option('retain-days');
        $tenantId = $this->option('tenant');
        if (count(array_filter([$this->option('escalate'), $this->option('privatize'), $days !== null])) !== 1
            || (! $this->option('escalate') && blank($tenantId))
            || ($days !== null && (! ctype_digit($days) || (int) $days < 1 || (int) $days > 36500))) {
            $this->error('Select one operation. Storage changes require --tenant and retention requires a positive number of days.');

            return self::INVALID;
        }

        $query = Tenant::query()->when(filled($tenantId), fn ($query) => $query->whereKey($tenantId));
        if (filled($tenantId) && ! $query->exists()) {
            return self::INVALID;
        }

        $query->eachById(function (Tenant $tenant) use ($days): void {
            if (! $tenant->isReadyForRequests()) {
                if (filled($this->option('tenant'))) {
                    $this->errors++;
                }

                return;
            }

            try {
                $tenant->run(function () use ($days): void {
                    if (! Schema::hasTable('chatter_messages')) {
                        return;
                    }

                    if (! Schema::hasTable('chatter_access_events')) {
                        throw new RuntimeException('Chatter migration required.');
                    }

                    if ($this->option('escalate')) {
                        $this->escalate();

                        return;
                    }

                    $files = Attachment::query();
                    if ($days !== null) {
                        $files->where('created_at', '<', now()->subDays((int) $days))->where('file_path', 'like', 'chatter-private/%');
                    } else {
                        $files->where('file_path', 'not like', 'chatter-private/%');
                    }

                    $files->eachById(function (Attachment $file) use ($days): void {
                        try {
                            $file->getConnection()->transaction(function () use ($file, $days): void {
                                $file = Attachment::query()->lockForUpdate()->find($file->id);
                                if (! $file || ! $file->messageable) {
                                    throw new RuntimeException('Missing document.');
                                }

                                $this->line(($this->option('apply') ? 'Apply' : 'Preview').' #'.$file->id);
                                if ($days === null) {
                                    $this->privatize($file);
                                } elseif ($this->option('apply') && $file->storageDisk() === 'local'
                                    && $file->created_at?->lt(now()->subDays((int) $days))) {
                                    $file->delete();
                                }
                            });
                        } catch (Throwable $exception) {
                            $this->errors++;
                            $this->warn('Skipped #'.$file->id);
                            report($exception);
                        }
                    });
                });
            } catch (Throwable $exception) {
                $this->errors++;
                report($exception);
            }
        });

        return $this->errors > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function privatize(Attachment $file): void
    {
        $source = $file->file_path;
        $public = Storage::disk('public');
        $private = Storage::disk('local');
        if (! preg_match('~^(?:(?:chats|messages|log)-attachments/[^/\\\\]+|sales-orders/[^/\\\\]+|(?:Request for Quotation|Purchase Order)-[^/\\\\]+\.pdf)$~D', $source)
            || str_contains($source, '..') || ! $public->exists($source)
            || Attachment::query()->where('file_path', $source)->whereKeyNot($file->id)->exists()
            || Message::query()->where('body', 'like', '%'.$source.'%')->exists()) {
            throw new RuntimeException('Missing, shared or embedded legacy file requires review.');
        }

        if (! $this->option('apply')) {
            return;
        }

        $target = 'chatter-private/archive/'.$file->id.'-'.hash('sha256', $source);
        $stream = $public->readStream($source);
        if (! is_resource($stream)) {
            throw new RuntimeException('Cannot read public file.');
        }

        try {
            if (! $private->put($target, $stream)
                || hash_file('sha256', $public->path($source)) !== hash_file('sha256', $private->path($target))) {
                throw new RuntimeException('Copy verification failed.');
            }
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        $file->update(['file_path' => $target]);
        Attachment::audit($file->messageable, 'migrated', $file);
        $file->getConnection()->afterCommit(function () use ($public, $source): void {
            if (! $public->delete($source)) {
                throw new RuntimeException('Public copy cleanup failed.');
            }
        });
    }

    private function escalate(): void
    {
        $due = Message::query()->where('type', 'activity')->whereNull('escalated_at')->where('date_deadline', '<', today());
        $due->eachById(function (Message $activity) use ($due): void {
            $activity->getConnection()->transaction(function () use ($activity, $due): void {
                $message = (clone $due)->lockForUpdate()->find($activity->id);
                if (! $message || ! $message->messageable) {
                    return;
                }

                $record = $message->messageable;
                $recipients = User::query()->where('is_active', true)
                    ->where(fn ($query) => $query->where('is_default', true)->orWhere('id', $message->assigned_to))
                    ->get()->filter(fn (User $user): bool => app(ChatterNotificationService::class)->mayRead($user, $record));
                if ($recipients->isEmpty()) {
                    $this->errors++;
                    $this->warn('No authorized recipient for activity #'.$message->id);

                    return;
                }

                if (! $this->option('apply')) {
                    $this->line('Preview activity #'.$message->id);

                    return;
                }

                foreach ($recipients as $recipient) {
                    $recipient->notify(new ChatterDatabaseNotification(
                        __('chatter::livewire/chatter-panel.alert', [], $recipient->language),
                        $message->summary ?: '#'.$message->id,
                        'heroicon-o-clock',
                        'warning',
                        $record->getChatterResourceUrl(),
                    ));
                }

                $message->forceFill(['escalated_at' => now()])->saveQuietly();
                Attachment::audit($record, 'escalated', messageId: $message->id);
            });
        });
    }
}
