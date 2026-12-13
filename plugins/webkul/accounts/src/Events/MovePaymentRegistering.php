<?php

namespace Webkul\Account\Events;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Events\Dispatchable;
use Webkul\Account\Models\Move;

class MovePaymentRegistering
{
    use Dispatchable;

    /** @param Collection<int, Move> $moves */
    public function __construct(public Collection $moves) {}
}
