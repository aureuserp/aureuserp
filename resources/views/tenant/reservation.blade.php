@if (session('reservation_reference'))
    <p role="status">{{ __('tenant-site.reservation.received', ['reference' => session('reservation_reference')]) }}</p>
@endif
@if ($errors->reservation->any())
    <ul role="alert">
        @foreach ($errors->reservation->all() as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
<form method="post" action="{{ route('tenant.reservations.store', [], false) }}">
    @csrf
    <input type="hidden" name="request_id" value="{{ old('request_id', (string) Illuminate\Support\Str::uuid()) }}">
    <label for="reservation-branch">{{ __('tenant-site.reservation.branch') }}</label>
    <select name="company_id" id="reservation-branch" required>
        <option value="">{{ __('tenant-site.pickup.choose_branch') }}</option>
        @foreach ($reservationBranches as $branch)
            <option value="{{ $branch->id }}" @selected((string) old('company_id') === (string) $branch->id)>{{ $branch->name }}</option>
        @endforeach
    </select>
    <label for="reservation-time">{{ __('tenant-site.reservation.time') }} ({{ config('app.timezone') }})</label>
    <input type="datetime-local" id="reservation-time" name="starts_at" value="{{ old('starts_at') }}" required>
    <label for="reservation-name">{{ __('tenant-site.reservation.name') }}</label>
    <input id="reservation-name" name="guest_name" value="{{ old('guest_name') }}" autocomplete="name" maxlength="255" required>
    <label for="reservation-phone">{{ __('tenant-site.reservation.phone') }}</label>
    <input type="tel" id="reservation-phone" name="guest_phone" value="{{ old('guest_phone') }}" autocomplete="tel" maxlength="50" required>
    <label for="reservation-guests">{{ __('tenant-site.reservation.guests') }}</label>
    <input type="number" id="reservation-guests" name="party_size" value="{{ old('party_size', 2) }}" min="1" max="1000" required>
    <label for="reservation-notes">{{ __('tenant-site.reservation.notes') }}</label>
    <textarea id="reservation-notes" name="notes" maxlength="500">{{ old('notes') }}</textarea>
    <button type="submit" class="btn">{{ __('tenant-site.reservation.submit') }}</button>
</form>
