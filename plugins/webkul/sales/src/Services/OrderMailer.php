<?php

namespace Webkul\Sale\Services;

use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;
use Webkul\Partner\Models\Partner;
use Webkul\Sale\Enums\OrderState;
use Webkul\Sale\Mail\SaleOrderCancelQuotation;
use Webkul\Sale\Mail\SaleOrderQuotation;
use Webkul\Sale\Models\Order;
use Webkul\Support\Services\EmailService;

class OrderMailer
{
    public function sendQuotation(Order $record, array $data): array
    {
        $sent = [];

        $failed = [];

        foreach (Partner::withTrashed()->whereIn('id', $data['partners'])->get() as $partner) {
            if (empty($partner->email)) {
                $failed[$partner->name] = 'No email address';

                continue;
            }

            try {
                $this->deliverQuotation($record, $partner, $data);

                $sent[] = $partner->name;
            } catch (Exception $exception) {
                $failed[$partner->name] = 'Email service error: '.$exception->getMessage();
            }
        }

        if ($sent !== [] && $record->state === OrderState::DRAFT) {
            $record->state = OrderState::SENT;

            $record->save();
        }

        return ['sent' => $sent, 'failed' => $failed];
    }

    protected function deliverQuotation(Order $record, Partner $partner, array $data): void
    {
        $view = 'sales::mails.sale-order-quotation';

        $payload = $this->payload($record, $partner, $data, $record->state->getLabel());

        app(EmailService::class)->send(
            mailClass: SaleOrderQuotation::class,
            view: $view,
            payload: $payload,
            attachments: [[
                'path' => $data['file'],
                'name' => basename($data['file']),
            ]]
        );

        $message = $record->addMessage([
            'body' => view($view, compact('payload'))->render(),
            'type' => 'comment',
        ]);

        $record->addAttachments([$data['file']], ['message_id' => $message->id]);
    }

    /**
     * @return Collection<int, Partner>
     */
    public function cancellationRecipients(array $data): Collection
    {
        $recipients = Partner::withTrashed()->whereIn('id', $data['partners'] ?? [])->get();

        if ($recipients->isEmpty()) {
            throw ValidationException::withMessages([
                'partners' => __('sales::filament/clusters/orders/resources/quotation/actions/cancel-quotation.footer-actions.send-and-cancel.notification.missing-recipient'),
            ]);
        }

        if (blank($data['subject'] ?? null)) {
            throw ValidationException::withMessages([
                'subject' => __('sales::filament/clusters/orders/resources/quotation/actions/cancel-quotation.footer-actions.send-and-cancel.notification.missing-subject'),
            ]);
        }

        if (blank(trim(strip_tags((string) ($data['description'] ?? ''))))) {
            throw ValidationException::withMessages([
                'description' => __('sales::filament/clusters/orders/resources/quotation/actions/cancel-quotation.footer-actions.send-and-cancel.notification.missing-description'),
            ]);
        }

        $recipientWithoutEmail = $recipients->first(fn (Partner $partner): bool => blank($partner->email));

        if ($recipientWithoutEmail) {
            throw ValidationException::withMessages([
                'partners' => __('sales::filament/clusters/orders/resources/quotation/actions/cancel-quotation.footer-actions.send-and-cancel.notification.missing-email', ['partner' => $recipientWithoutEmail->name]),
            ]);
        }

        return $recipients;
    }

    /**
     * @param  Collection<int, Partner>|null  $recipients
     */
    public function sendCancellation(Order $record, array $data, ?Collection $recipients = null): void
    {
        $recipients ??= $this->cancellationRecipients($data);

        $view = 'sales::mails.sale-order-cancel-quotation';

        foreach ($recipients as $partner) {
            $payload = $this->payload($record, $partner, $data, 'Quotation');

            app(EmailService::class)->send(
                mailClass: SaleOrderCancelQuotation::class,
                view: $view,
                payload: $payload,
            );

            $record->addMessage([
                'body' => view($view, compact('payload'))->render(),
                'type' => 'comment',
            ]);
        }
    }

    protected function payload(Order $record, ?Partner $partner, array $data, string $modelName): array
    {
        return [
            'record_name' => $record->name,
            'model_name'  => $modelName,
            'subject'     => $data['subject'],
            'description' => $data['description'],
            'to'          => [
                'address' => $partner?->email,
                'name'    => $partner?->name,
            ],
        ];
    }
}
