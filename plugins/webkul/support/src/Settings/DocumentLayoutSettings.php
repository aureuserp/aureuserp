<?php

namespace Webkul\Support\Settings;

use Spatie\LaravelSettings\Settings;

class DocumentLayoutSettings extends Settings
{
    public string $template;

    public string $background;

    public ?string $background_image;

    public ?string $logo;

    public ?string $primary_color;

    public ?string $secondary_color;

    public string $font;

    public int $font_size;

    public string $paper_format;

    public bool $show_logo;

    public bool $show_company_details;

    public ?string $company_tagline;

    public ?string $footer_text;

    public bool $show_tax_id;

    public bool $show_bank_account;

    public bool $show_qr_code;

    public static function group(): string
    {
        return 'document_layout';
    }
}
