<?php

namespace Webkul\Support\Filament\Clusters\Settings\Pages;

use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Webkul\Support\Filament\Clusters\Settings;
use Webkul\Support\Settings\DocumentLayoutSettings;

class ManageDocumentLayout extends SettingsPage
{
    use HasPageShield;

    protected static ?string $cluster = Settings::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 11;

    protected static string $settings = DocumentLayoutSettings::class;

    protected static function getPagePermission(): ?string
    {
        return 'page_support_manage_document_layout';
    }

    public static function getNavigationGroup(): string
    {
        return __('support::filament/clusters/manage-document-layout.group');
    }

    public function getBreadcrumbs(): array
    {
        return [
            __('support::filament/clusters/manage-document-layout.breadcrumb'),
        ];
    }

    public function getTitle(): string
    {
        return __('support::filament/clusters/manage-document-layout.title');
    }

    public static function getNavigationLabel(): string
    {
        return __('support::filament/clusters/manage-document-layout.title');
    }

    public function getRedirectUrl(): ?string
    {
        return static::getUrl();
    }

    public function selectTemplate(string $template): void
    {
        $this->data['template'] = $template;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(['default' => 1, 'xl' => 2])
                    ->schema([
                        Group::make()
                            ->schema([
                                Section::make(__('support::filament/clusters/manage-document-layout.form.sections.template.title'))
                                    ->description(__('support::filament/clusters/manage-document-layout.form.sections.template.description'))
                                    ->schema([
                                        Hidden::make('template'),

                                        View::make('support::filament.clusters.settings.pages.document-template-cards')
                                            ->viewData(fn (): array => ['selected' => $this->data['template'] ?? 'light'])
                                            ->columnSpanFull(),

                                        Select::make('background')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.background'))
                                            ->options([
                                                'blank'     => __('support::filament/clusters/manage-document-layout.backgrounds.blank'),
                                                'demo_logo' => __('support::filament/clusters/manage-document-layout.backgrounds.demo-logo'),
                                                'custom'    => __('support::filament/clusters/manage-document-layout.backgrounds.custom'),
                                            ])
                                            ->native(false)
                                            ->selectablePlaceholder(false)
                                            ->required()
                                            ->live(),

                                        FileUpload::make('background_image')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.background-image'))
                                            ->helperText(__('support::filament/clusters/manage-document-layout.form.fields.background-image-helper'))
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                                            ->disk('public')
                                            ->directory('document-layout')
                                            ->visibility('public')
                                            ->visible(fn (Get $get): bool => $get('background') === 'custom')
                                            ->live(),
                                    ]),

                                Section::make(__('support::filament/clusters/manage-document-layout.form.sections.brand.title'))
                                    ->description(__('support::filament/clusters/manage-document-layout.form.sections.brand.description'))
                                    ->columns(2)
                                    ->schema([
                                        FileUpload::make('logo')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.logo'))
                                            ->helperText(__('support::filament/clusters/manage-document-layout.form.fields.logo-helper'))
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                                            ->disk('public')
                                            ->directory('document-layout')
                                            ->visibility('public')
                                            ->columnSpanFull()
                                            ->live(),

                                        ColorPicker::make('primary_color')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.primary-color'))
                                            ->hexColor()
                                            ->live(onBlur: true),

                                        ColorPicker::make('secondary_color')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.secondary-color'))
                                            ->hexColor()
                                            ->live(onBlur: true),

                                        Toggle::make('show_logo')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.show-logo'))
                                            ->helperText(__('support::filament/clusters/manage-document-layout.form.fields.show-logo-helper'))
                                            ->live(),

                                        Toggle::make('show_company_details')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.show-company-details'))
                                            ->live(),
                                    ]),

                                Section::make(__('support::filament/clusters/manage-document-layout.form.sections.typography.title'))
                                    ->description(__('support::filament/clusters/manage-document-layout.form.sections.typography.description'))
                                    ->columns(2)
                                    ->schema([
                                        Select::make('paper_format')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.paper-format'))
                                            ->options([
                                                'A4'     => 'A4',
                                                'Letter' => 'US Letter',
                                                'A5'     => 'A5',
                                            ])
                                            ->native(false)
                                            ->selectablePlaceholder(false)
                                            ->required()
                                            ->live(),

                                        Select::make('font')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.font'))
                                            ->options([
                                                'DejaVu Sans'      => __('support::filament/clusters/manage-document-layout.fonts.dejavu'),
                                                'DejaVu Serif'     => 'DejaVu Serif',
                                                'DejaVu Sans Mono' => 'DejaVu Sans Mono',
                                                'Helvetica'        => 'Helvetica',
                                                'Times'            => 'Times',
                                                'Courier'          => 'Courier',
                                            ])
                                            ->native(false)
                                            ->selectablePlaceholder(false)
                                            ->required()
                                            ->live(),
                                    ]),

                                Section::make(__('support::filament/clusters/manage-document-layout.form.sections.content.title'))
                                    ->description(__('support::filament/clusters/manage-document-layout.form.sections.content.description'))
                                    ->schema([
                                        TextInput::make('company_tagline')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.company-tagline'))
                                            ->placeholder(__('support::filament/clusters/manage-document-layout.form.fields.company-tagline-placeholder'))
                                            ->maxLength(255)
                                            ->live(onBlur: true),

                                        Textarea::make('footer_text')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.footer-text'))
                                            ->rows(2)
                                            ->maxLength(255)
                                            ->live(onBlur: true),
                                    ]),

                                Section::make(__('support::filament/clusters/manage-document-layout.form.sections.data.title'))
                                    ->description(__('support::filament/clusters/manage-document-layout.form.sections.data.description'))
                                    ->columns(3)
                                    ->schema([
                                        Toggle::make('show_tax_id')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.show-tax-id'))
                                            ->live(),

                                        Toggle::make('show_bank_account')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.show-bank-account'))
                                            ->live(),

                                        Toggle::make('show_qr_code')
                                            ->label(__('support::filament/clusters/manage-document-layout.form.fields.show-qr-code'))
                                            ->live(),
                                    ]),
                            ]),

                        View::make('support::filament.clusters.settings.pages.document-layout-preview')
                            ->viewData(fn (): array => ['html' => $this->buildPreviewHtml()]),
                    ]),
            ]);
    }

    public function buildPreviewHtml(): string
    {
        $design = [
            'template'             => $this->data['template'] ?? 'light',
            'background'           => $this->data['background'] ?? 'blank',
            'background_image'     => is_string($this->data['background_image'] ?? null) ? $this->data['background_image'] : (is_array($this->data['background_image'] ?? null) ? (reset($this->data['background_image']) ?: null) : null),
            'logo'                 => is_string($this->data['logo'] ?? null) ? $this->data['logo'] : (is_array($this->data['logo'] ?? null) ? (reset($this->data['logo']) ?: null) : null),
            'primary_color'        => $this->data['primary_color'] ?? '#155dfc',
            'secondary_color'      => $this->data['secondary_color'] ?? '#111827',
            'font'                 => $this->data['font'] ?? 'DejaVu Sans',
            'paper_format'         => $this->data['paper_format'] ?? 'A4',
            'show_logo'            => (bool) ($this->data['show_logo'] ?? true),
            'show_company_details' => (bool) ($this->data['show_company_details'] ?? true),
            'company_tagline'      => $this->data['company_tagline'] ?? null,
            'footer_text'          => $this->data['footer_text'] ?? null,
            'show_tax_id'          => (bool) ($this->data['show_tax_id'] ?? true),
            'show_bank_account'    => (bool) ($this->data['show_bank_account'] ?? true),
            'show_qr_code'         => (bool) ($this->data['show_qr_code'] ?? false),
        ];

        return view('support::pdf.preview', ['design' => $design])->render();
    }
}
