<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Chatter\Models\Attachment;
use Webkul\Chatter\Services\ChatterNotificationService;
use Webkul\Security\Models\User;

class ChatterAttachmentController extends Controller
{
    public function __invoke(Request $request, int $attachment): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $file = Attachment::query()->with(['messageable', 'message'])->findOrFail($attachment);
        $record = $file->messageable;
        abort_unless($record && ($file->message_id === null || ($file->message
            && $file->message->messageable_type === $file->messageable_type
            && (int) $file->message->messageable_id === (int) $file->messageable_id)), 404);
        abort_unless(app(ChatterNotificationService::class)->mayRead($user, $record), 403);
        abort_if($record->company_id && $file->company_id && (int) $record->company_id !== (int) $file->company_id, 404);

        $disk = Storage::disk($file->storageDisk());
        abort_unless($file->file_path && $disk->exists($file->file_path), 404);

        Attachment::audit($record, 'download', $file);

        return $disk->download($file->file_path, basename($file->original_file_name ?: $file->file_path), [
            'Cache-Control'          => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
