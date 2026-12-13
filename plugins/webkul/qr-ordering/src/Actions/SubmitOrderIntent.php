<?php

namespace Webkul\QrOrdering\Actions;

use App\Actions\Edge\NotifyEdgeDevices;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Webkul\QrOrdering\Models\Channel;
use Webkul\QrOrdering\Models\GuestSession;
use Webkul\QrOrdering\Models\OrderIntent;
use Webkul\RestaurantPos\Actions\ScheduleOrder;
use Webkul\RestaurantPos\Models\OrderType;

class SubmitOrderIntent
{
    public function __construct(
        public QuoteOrderIntent $quoteOrderIntent,
        public ResolveBranchPreOrderAvailability $resolveBranchPreOrderAvailability,
        public ScheduleOrder $scheduleOrder,
    ) {}

    public function execute(Channel $channel, ?GuestSession $guestSession, array $attributes): OrderIntent
    {
        return DB::transaction(function () use ($channel, $guestSession, $attributes): OrderIntent {
            $channel = Channel::query()->lockForUpdate()->findOrFail($channel->getKey());
            abort_unless($channel->is_active && $channel->mode === 'browse_and_order', 404);
            if ($guestSession !== null) {
                $guestSession = $channel->guestSessions()->lockForUpdate()->find($guestSession->getKey());
                abort_unless($guestSession?->isUsable(), 401);
            }
            abort_if($channel->requires_table_token && $guestSession === null, 401);
            $requestHash = hash('sha256', json_encode($attributes, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            $existing = $channel->orderIntents()->where('idempotency_key', $attributes['idempotency_key'])->first();

            if ($existing) {
                abort_unless(
                    $existing->guest_session_id === null
                        ? $guestSession === null
                        : $guestSession !== null && (int) $existing->guest_session_id === (int) $guestSession->getKey(),
                    404,
                );
                abort_if($existing->request_hash !== $requestHash, 409, 'The idempotency key was already used with a different order.');

                return $existing;
            }

            $availability = $this->resolveBranchPreOrderAvailability->execute($channel);
            if (! $availability['enabled']) {
                throw ValidationException::withMessages(['pre_order' => $availability['message']]);
            }

            $quote = $this->quoteOrderIntent->execute($channel, $attributes);
            if (isset($attributes['quote_fingerprint'])
                && ! hash_equals($this->quoteOrderIntent->fingerprint($quote, $attributes['scheduled_at'] ?? null), $attributes['quote_fingerprint'])) {
                abort(409, __('qr-ordering::filament.pre_order.quote_changed'));
            }
            $quote['branch_online_at_submission'] = $availability['branch_online'];
            $quote['fulfilment_at_submission'] = $availability['fulfilment'];

            $paymentMethod = $attributes['payment_method'] ?? 'pay_at_counter';
            $requiresPayment = $attributes['order_type'] === 'takeaway';
            $publicId = (string) Str::uuid();
            if (isset($attributes['scheduled_at'])) {
                if (! $requiresPayment || $paymentMethod !== 'pay_at_counter') {
                    throw ValidationException::withMessages(['scheduled_at' => __('qr-ordering::filament.pre_order.scheduled_takeaway_only')]);
                }
                $requestedTime = Carbon::parse($attributes['scheduled_at']);
                if ($requestedTime->lt(now()->addMinutes(30)) || $requestedTime->gt(now()->addDays(7))) {
                    throw ValidationException::withMessages(['scheduled_at' => __('qr-ordering::filament.pre_order.scheduled_time_unavailable')]);
                }
                $profile = $channel->profile;
                $orderType = OrderType::query()->where('is_active', true)->where('code', 'takeaway')
                    ->where(fn ($query) => $query->where('company_id', $profile->company_id)->orWhereNull('company_id'))
                    ->orderByRaw('CASE WHEN company_id IS NULL THEN 1 ELSE 0 END')->orderBy('id')->first();
                if (! $orderType || blank($attributes['customer']['name'] ?? null)) {
                    throw ValidationException::withMessages(['scheduled_at' => __('qr-ordering::filament.pre_order.scheduled_details_required')]);
                }
                $scheduled = $this->scheduleOrder->execute([
                    'company_id'     => $profile->company_id,
                    'profile_id'     => $profile->getKey(),
                    'order_type_id'  => $orderType->getKey(),
                    'source_channel' => 'online_qr',
                    'scheduled_at'   => $attributes['scheduled_at'],
                    'customer_name'  => $attributes['customer']['name'],
                    'customer_phone' => $attributes['customer']['phone'] ?? null,
                    'notes'          => $attributes['notes'] ?? null,
                    'payload'        => $quote + ['qr_intent_public_id' => $publicId],
                    'total'          => $quote['total'],
                ]);
                $quote['scheduled_order_id'] = $scheduled->public_id;
                $quote['requested_fulfilment_at'] = $scheduled->scheduled_at->toIso8601String();
            }

            $intent = $channel->orderIntents()->create([
                'public_id'        => $publicId,
                'guest_session_id' => $guestSession?->getKey(),
                'idempotency_key'  => $attributes['idempotency_key'],
                'request_hash'     => $requestHash,
                'status'           => isset($quote['scheduled_order_id']) ? 'scheduled' : ($requiresPayment ? 'awaiting_payment' : 'pending_edge'),
                'source_channel'   => 'online_qr',
                'payment_status'   => $requiresPayment || $paymentMethod === 'cod' ? 'unpaid' : 'not_required',
                'payment_method'   => $paymentMethod,
                'catalog_version'  => $quote['catalog_version'],
                'total'            => $quote['total'],
                'payload'          => $quote,
                'version'          => 1,
                'submitted_at'     => now(),
            ]);

            $companyId = $channel->profile()->value('company_id');
            app(NotifyEdgeDevices::class)->execute($companyId === null ? null : (int) $companyId);

            return $intent;
        }, 3);
    }
}
