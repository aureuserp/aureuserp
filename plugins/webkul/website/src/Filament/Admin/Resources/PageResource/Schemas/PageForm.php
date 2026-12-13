<?php

namespace Webkul\Website\Filament\Admin\Resources\PageResource\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\TextColor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Webkul\Website\Models\Page as PageModel;

class PageForm
{
    public static function configure(Schema $schema, array $customFormFields = []): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make(__('website::filament/admin/resources/page.form.sections.general.title'))
                            ->schema([
                                TextInput::make('title')
                                    ->label(__('website::filament/admin/resources/page.form.sections.general.fields.title'))
                                    ->required()
                                    ->live(onBlur: true)
                                    ->placeholder(__('website::filament/admin/resources/page.form.sections.general.fields.title-placeholder'))
                                    ->extraInputAttributes(['style' => 'font-size: 1.5rem;height: 3rem;'])
                                    ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                                TextInput::make('slug')
                                    ->disabled()
                                    ->dehydrated()
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(PageModel::class, 'slug', ignoreRecord: true),
                                RichEditor::make('content')
                                    ->label(__('website::filament/admin/resources/page.form.sections.general.fields.content'))
                                    ->required()
                                    ->resizableImages()
                                    ->fileAttachmentsDirectory('website/pages')
                                    ->fileAttachmentsVisibility('public')
                                    ->textColors(TextColor::getDefaults())
                                    ->customTextColors()
                                    ->toolbarButtons([
                                        ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link', 'textColor'],
                                        ['h2', 'h3'],
                                        ['alignStart', 'alignCenter', 'alignEnd'],
                                        ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                                        ['table', 'grid', 'gridDelete', 'attachFiles'],
                                        ['undo', 'redo'],
                                    ]),
                                FileUpload::make('hero_image')
                                    ->label('Homepage hero image')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('website/homepage')
                                    ->visibility('public'),
                                FileUpload::make('story_image')
                                    ->label('Restaurant story image')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('website/homepage')
                                    ->visibility('public'),
                                TextInput::make('settings.primary_cta_label')->label('Primary action label'),
                                TextInput::make('settings.primary_cta_url')->label('Primary action URL')->url(),
                                TextInput::make('settings.reservation_label')->label('Reservation action label'),
                                TextInput::make('settings.reservation_url')->label('Reservation URL'),
                                TextInput::make('settings.story_title')->label('Story title'),
                                TextInput::make('settings.reservation_title')->label('Reservation section title'),
                                Textarea::make('settings.reservation_description')->label('Reservation section description'),
                                TextInput::make('settings.opening_hours')->label('Opening hours'),
                                Repeater::make('settings.testimonials')
                                    ->label('Customer testimonials')
                                    ->schema([
                                        TextInput::make('name')->required(),
                                        Textarea::make('quote')->required(),
                                    ])
                                    ->columns(2)
                                    ->defaultItems(0),
                            ]),

                        Section::make(__('website::filament/admin/resources/page.form.sections.seo.title'))
                            ->schema([
                                TextInput::make('meta_title')
                                    ->label(__('website::filament/admin/resources/page.form.sections.seo.fields.meta-title')),
                                TextInput::make('meta_keywords')
                                    ->label(__('website::filament/admin/resources/page.form.sections.seo.fields.meta-keywords')),
                                Textarea::make('meta_description')
                                    ->label(__('website::filament/admin/resources/page.form.sections.seo.fields.meta-description')),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),
                Group::make()
                    ->schema([
                        Section::make(__('website::filament/admin/resources/page.form.sections.settings.title'))
                            ->schema([
                                Toggle::make('is_header_visible')
                                    ->label(__('website::filament/admin/resources/page.form.sections.settings.fields.is-header-visible'))
                                    ->inline(false),
                                Toggle::make('is_footer_visible')
                                    ->label(__('website::filament/admin/resources/page.form.sections.settings.fields.is-footer-visible'))
                                    ->inline(false),
                            ]),
                    ]),
                Section::make()
                    ->schema($customFormFields)
                    ->columnSpanFull()
                    ->columns(2),
            ])
            ->columns(3);
    }
}
