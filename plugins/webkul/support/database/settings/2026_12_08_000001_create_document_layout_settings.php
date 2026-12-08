<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $defaults = [
            'document_layout.template'             => 'light',
            'document_layout.background'           => 'blank',
            'document_layout.background_image'     => null,
            'document_layout.logo'                 => null,
            'document_layout.primary_color'        => '#5a3d7a',
            'document_layout.secondary_color'      => '#111827',
            'document_layout.font'                 => 'DejaVu Sans',
            'document_layout.font_size'            => 13,
            'document_layout.paper_format'         => 'A4',
            'document_layout.show_logo'            => true,
            'document_layout.show_company_details' => true,
            'document_layout.company_tagline'      => null,
            'document_layout.footer_text'          => null,
            'document_layout.show_tax_id'          => true,
            'document_layout.show_bank_account'    => true,
            'document_layout.show_qr_code'         => false,
        ];

        foreach ($defaults as $property => $value) {
            if (! $this->migrator->exists($property)) {
                $this->migrator->add($property, $value);
            }
        }
    }

    public function down(): void
    {
        $properties = [
            'document_layout.template',
            'document_layout.background',
            'document_layout.background_image',
            'document_layout.logo',
            'document_layout.primary_color',
            'document_layout.secondary_color',
            'document_layout.font',
            'document_layout.font_size',
            'document_layout.paper_format',
            'document_layout.show_logo',
            'document_layout.show_company_details',
            'document_layout.company_tagline',
            'document_layout.footer_text',
            'document_layout.show_tax_id',
            'document_layout.show_bank_account',
            'document_layout.show_qr_code',
        ];

        foreach ($properties as $property) {
            $this->migrator->deleteIfExists($property);
        }
    }
};
