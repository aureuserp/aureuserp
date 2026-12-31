<?php

namespace Webkul\Barcode\Http\Controllers;

use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class Logout
{
    public function __invoke(Request $request): RedirectResponse
    {
        Filament::auth()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('barcode.login');
    }
}
