# barcode HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/web.php`

- `Route::middleware(['web', PersistNativeShell::class, RenderHostedNativeUi::class])->group(function (): void { Route::get('barcode', function () { if (auth()->check()) { return redirect()->route('barcode.dashboard');`
- `Route::middleware(['web', PersistNativeShell::class, RenderHostedNativeUi::class, SetUpPanel::class.':admin'])->prefix('admin/barcode')->name('barcode.')->group(function (): void { Route::get('/login', Login::class)->name('login');`
- `Route::middleware([Authenticate::class])->group(function (): void { Route::get('/', Dashboard::class)->name('dashboard');`
- `Route::get('/inventory-adjustments', Adjustments::class)->name('adjustments');`
- `Route::get('/operations/{operationType}', Transfers::class)->name('transfers');`
- `Route::get('/operations/{operationType}/transfers/{operation}', Operation::class)->name('operation');`

## Controllers and endpoint effects

- No plugin HTTP controllers found.

## Form Request writable fields

- No plugin Form Request classes found.

## JSON Resource fields

- No plugin JsonResource classes found.
