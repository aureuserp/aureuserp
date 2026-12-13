<section class="section" id="pickup">
    <div class="container">
        <h2>{{ __('tenant-site.pickup.title') }}</h2>
        <form class="dish" id="pickup-form" data-labels="{{ json_encode(__('tenant-site.pickup')) }}">
            <label for="pickup-branch">{{ __('tenant-site.pickup.branch') }}</label>
            <select id="pickup-branch" required>
                <option value="">{{ __('tenant-site.pickup.choose_branch') }}</option>
                @foreach ($pickupChannels as $channel)
                    <option value="{{ $channel->slug }}"
                        data-menu="{{ route('api.v1.public.qr.menu', $channel->slug, false) }}"
                        data-quote="{{ route('api.v1.public.qr.orders.quote', $channel->slug, false) }}"
                        data-orders="{{ route('api.v1.public.qr.orders.store', $channel->slug, false) }}">
                        {{ $channel->profile->company->name }} · {{ $channel->name }}
                    </option>
                @endforeach
            </select>
            <fieldset id="pickup-order-fields" disabled hidden>
                <label for="pickup-type">{{ __('tenant-site.pickup.type') }}</label>
                <select id="pickup-type" required></select>
                <div id="pickup-time-fields">
                    <label for="pickup-slot">{{ __('tenant-site.pickup.time') }}</label>
                    <select id="pickup-slot" required></select>
                </div>
                <div id="pickup-delivery-fields" hidden>
                    <label for="pickup-zone">{{ __('tenant-site.pickup.zone') }}</label>
                    <select id="pickup-zone" required disabled></select>
                    <label for="pickup-address">{{ __('tenant-site.pickup.address') }}</label>
                    <input id="pickup-address" autocomplete="street-address" maxlength="500" required disabled>
                </div>
                <label for="pickup-name">{{ __('tenant-site.pickup.name') }}</label>
                <input id="pickup-name" autocomplete="name" maxlength="255" required>
                <label for="pickup-phone">{{ __('tenant-site.pickup.phone') }}</label>
                <input id="pickup-phone" type="tel" autocomplete="tel" maxlength="50">
                <label><input type="checkbox" id="pickup-whatsapp"> {{ __('tenant-site.pickup.whatsapp_consent') }}</label>
                <div id="pickup-items"></div>
                <p id="pickup-payment-note">{{ __('tenant-site.pickup.pay_at_counter') }}</p>
                <button type="button" id="pickup-refresh">{{ __('tenant-site.pickup.refresh') }}</button>
                <button type="button" id="pickup-quote">{{ __('tenant-site.pickup.review_price') }}</button>
                <output id="pickup-subtotal" aria-live="polite"></output>
                <button type="submit" class="btn" id="pickup-submit" disabled>{{ __('tenant-site.pickup.submit') }}</button>
            </fieldset>
            <p id="pickup-status" role="status" aria-live="polite"></p>
        </form>
    </div>
</section>
<script src="{{ asset('js/tenant-pickup.js') }}" defer></script>
