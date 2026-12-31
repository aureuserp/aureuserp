<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Webkul\Support\Filament\Clusters\Settings\Pages\ManageDocumentLayout;
use Webkul\Support\Models\Company;
use Webkul\Support\Settings\CompanyAwareSettingsRepository;
use Webkul\Support\Support\DocumentLayout;

require_once __DIR__.'/../../Helpers/CompanyHelper.php';
require_once __DIR__.'/../../Helpers/FilamentHelper.php';
require_once __DIR__.'/../../Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensureERPInstalled();

    Storage::fake('public');

    DB::table('settings')->where('group', 'document_layout')->whereNotNull('company_id')->delete();
});

function documentLayoutTestPng(string $path, int $size): void
{
    Storage::disk('public')->put($path, '');

    imagepng(imagecreatetruecolor($size, $size), Storage::disk('public')->path($path));
}

it('resolves the document layout of the document company, not the active one', function () {
    $other = CompanyHelper::company();

    DB::table('settings')->insert([
        'group'      => 'document_layout',
        'name'       => 'primary_color',
        'company_id' => $other->id,
        'payload'    => json_encode('#ff0000'),
        'locked'     => false,
    ]);

    expect(DocumentLayout::for($other)['primary_color'])->toBe('#ff0000')
        ->and(DocumentLayout::for(CompanyHelper::company())['primary_color'])->not->toBe('#ff0000');
});

it('prints the company logo on a document rendered with the shared layout', function () {
    $company = CompanyHelper::company();

    $company->partner()->update(['avatar' => 'company-logos/logo.png']);

    documentLayoutTestPng('company-logos/logo.png', 40);

    $html = Blade::render('<x-support::document :company="$company" title="Test document">body</x-support::document>', [
        'company' => $company->fresh(),
    ]);

    expect($html)->toContain('class="doc-logo"')
        ->and($html)->toContain('Test document')
        ->and($html)->toContain('body');
});

it('embeds a resized logo instead of the original file', function () {
    documentLayoutTestPng('big.png', 1200);

    $src = DocumentLayout::logoFromPath('big.png');

    [$width, $height] = getimagesizefromstring(base64_decode(substr($src, strpos($src, ',') + 1)));

    expect($height)->toBe(DocumentLayout::LOGO_MAX_HEIGHT)
        ->and($width)->toBe(DocumentLayout::LOGO_MAX_HEIGHT);
});

it('does not inherit logo and footer from the default company for another company', function () {
    $default = DocumentLayout::settingsFor(null);
    $other = CompanyHelper::company();

    DB::table('settings')->insert([
        ['group' => 'document_layout', 'name' => 'primary_color', 'company_id' => $other->id, 'payload' => json_encode('#ff0000'), 'locked' => false],
    ]);

    DB::table('settings')->where('group', 'document_layout')->whereNull('company_id')->where('name', 'footer_text')->update(['payload' => json_encode('Default footer')]);

    expect(DocumentLayout::settingsFor($other->id)['footer_text'])->toBeNull();
});

it('does not inherit the logo, tagline and footer of the default company for a company without its own layout', function () {
    $other = CompanyHelper::company();

    foreach (['logo' => 'document-layout/default.png', 'company_tagline' => 'Default tagline', 'footer_text' => 'Default footer'] as $name => $value) {
        DB::table('settings')->where('group', 'document_layout')->whereNull('company_id')->where('name', $name)->update(['payload' => json_encode($value)]);
    }

    $repository = new CompanyAwareSettingsRepository(config('settings.repositories.database'));

    $properties = $repository->getPropertiesInGroupForCompany('document_layout', $other->id);

    expect(DocumentLayout::settingsFor($other->id))->toMatchArray(['logo' => null, 'company_tagline' => null, 'footer_text' => null])
        ->and($properties)->toMatchArray(['logo' => null, 'company_tagline' => null, 'footer_text' => null]);
});

it('refuses to embed files outside the storage and public roots', function () {
    expect(DocumentLayout::logoFromPath(base_path('composer.json')))->toBeNull()
        ->and(DocumentLayout::logoFromPath('../composer.json'))->toBeNull();
});

it('does not allow clearing the paper size or the background of the document layout', function () {
    FilamentHelper::actingAs(['page_support_manage_document_layout']);

    Livewire::test(ManageDocumentLayout::class)
        ->set('data.paper_format', null)
        ->set('data.background', null)
        ->call('save')
        ->assertHasFormErrors(['paper_format' => 'required', 'background' => 'required']);
});

it('shows the company logo in the live preview when no document logo is uploaded', function () {
    $user = FilamentHelper::actingAs(['page_support_manage_document_layout']);

    $company = Company::find($user->default_company_id);

    $company->partner()->update(['avatar' => 'company-logos/preview-logo.png']);

    documentLayoutTestPng('company-logos/preview-logo.png', 40);

    $html = Livewire::test(ManageDocumentLayout::class)
        ->set('data.logo', [])
        ->instance()
        ->buildPreviewHtml();

    expect($html)->toContain('class="doc-logo"')
        ->and($html)->not->toContain('Your logo');
});

it('keeps a top margin on every printed page after the first', function () {
    $html = Blade::render('<x-support::document :company="$company" title="Margins" :is-pdf="true">body</x-support::document>', [
        'company' => CompanyHelper::company(),
    ]);

    expect($html)->toMatch('/@page\s*\{[^}]*margin:\s*30px 0;/')
        ->and($html)->toMatch('/@page :first\s*\{\s*margin-top:\s*0;/');
});

it('saves the chosen font and uses it in the live preview', function () {
    $user = FilamentHelper::actingAs(['page_support_manage_document_layout']);

    $component = Livewire::test(ManageDocumentLayout::class)
        ->set('data.font', 'DejaVu Serif');

    expect($component->instance()->buildPreviewHtml())->toContain("font-family: 'DejaVu Serif'");

    $component->call('save')->assertHasNoFormErrors();

    expect(DocumentLayout::settingsFor($user->default_company_id)['font'])->toBe('DejaVu Serif');
});
