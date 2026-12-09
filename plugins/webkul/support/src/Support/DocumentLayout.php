<?php

namespace Webkul\Support\Support;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Webkul\Support\Models\Company;
use Webkul\Support\Settings\BrandSettings;
use Webkul\Support\Settings\CompanyAwareSettingsRepository;
use Webkul\Support\Settings\DocumentLayoutSettings;

class DocumentLayout
{
    public const DEFAULTS = [
        'template'             => 'light',
        'background'           => 'blank',
        'background_image'     => null,
        'logo'                 => null,
        'primary_color'        => '#5a3d7a',
        'secondary_color'      => '#111827',
        'font'                 => 'DejaVu Sans',
        'paper_format'         => 'A4',
        'show_logo'            => true,
        'show_company_details' => true,
        'company_tagline'      => null,
        'footer_text'          => null,
        'show_tax_id'          => true,
        'show_bank_account'    => true,
        'show_qr_code'         => false,
    ];

    public const IDENTITY_KEYS = ['logo', 'background_image', 'company_tagline', 'footer_text'];

    public const LOGO_MAX_HEIGHT = 160;

    public const MAX_IMAGE_PIXELS = 25000000;

    public const BACKGROUND_MAX_HEIGHT = 900;

    public static function tokens(): array
    {
        return app(DocumentLayoutSettings::class)->toArray();
    }

    public static function for(?Company $company = null): array
    {
        $design = static::settingsFor($company?->id);

        $design['logo_src'] = $design['show_logo'] ? static::logo($company) : null;

        return $design;
    }

    public static function settingsFor(?int $companyId = null): array
    {
        $repository = new CompanyAwareSettingsRepository(config('settings.repositories.database'));

        $design = array_merge(
            static::DEFAULTS,
            $repository->getPropertiesInGroupForCompany(DocumentLayoutSettings::group(), $companyId)
        );

        if ($companyId && $own = $repository->getOwnPropertiesForCompany(DocumentLayoutSettings::group(), $companyId)) {
            foreach (static::IDENTITY_KEYS as $key) {
                $design[$key] = $own[$key] ?? static::DEFAULTS[$key];
            }
        }

        return $design;
    }

    public static function logo(?Company $company = null): ?string
    {
        $candidates = array_filter([
            static::settingsFor($company?->id)['logo'],
            $company?->logo,
            $company?->partner?->avatar,
            app(BrandSettings::class)->light_logo,
        ]);

        foreach ($candidates as $path) {
            $resolved = static::resolvePath($path);

            if ($resolved) {
                return static::toDataUri($resolved, static::LOGO_MAX_HEIGHT);
            }
        }

        return null;
    }

    public static function logoFromPath(?string $path, int $maxHeight = self::LOGO_MAX_HEIGHT): ?string
    {
        $resolved = static::resolvePath($path);

        return $resolved ? static::toDataUri($resolved, $maxHeight) : null;
    }

    public static function tint(string $hex, float $pct): string
    {
        $hex = ltrim($hex, '#');

        if (strlen($hex) === 4) {
            $hex = substr($hex, 0, 3);
        }

        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        $r = (int) round(hexdec(substr($hex, 0, 2)) + (255 - hexdec(substr($hex, 0, 2))) * $pct);
        $g = (int) round(hexdec(substr($hex, 2, 2)) + (255 - hexdec(substr($hex, 2, 2))) * $pct);
        $b = (int) round(hexdec(substr($hex, 4, 2)) + (255 - hexdec(substr($hex, 4, 2))) * $pct);

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    public static function rgba(string $hex, float $alpha): string
    {
        $hex = ltrim($hex, '#');

        if (strlen($hex) === 4) {
            $hex = substr($hex, 0, 3);
        }

        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        return sprintf('rgba(%d, %d, %d, %s)', $r, $g, $b, rtrim(rtrim(number_format($alpha, 2), '0'), '.'));
    }

    public static function paperPixels(string $format): array
    {
        return match (strtolower($format)) {
            'letter' => [816, 1056],
            'a5'     => [559, 794],
            default  => [794, 1123],
        };
    }

    public static function qr(?string $data): ?string
    {
        if (blank($data)) {
            return null;
        }

        try {
            return (new QRCode(new QROptions([
                'outputType'   => QROutputInterface::GDIMAGE_PNG,
                'eccLevel'     => EccLevel::M,
                'scale'        => 4,
                'outputBase64' => true,
            ])))->render($data);
        } catch (\Throwable) {
            return null;
        }
    }

    protected static function resolvePath(?string $path): ?string
    {
        if (blank($path) || str_contains($path, '..') || str_contains($path, "\0")) {
            return null;
        }

        $candidates = [$path];

        if (Storage::disk('public')->exists($path)) {
            $candidates[] = Storage::disk('public')->path($path);
        }

        $candidates[] = public_path($path);
        $candidates[] = public_path('storage/'.$path);

        $roots = array_filter([realpath(storage_path('app')), realpath(public_path()), realpath(Storage::disk('public')->path(''))]);

        foreach ($candidates as $candidate) {
            $real = is_file($candidate) ? realpath($candidate) : false;

            if ($real && collect($roots)->contains(fn ($root) => str_starts_with($real, $root.DIRECTORY_SEPARATOR))) {
                return $real;
            }
        }

        return null;
    }

    protected static function toDataUri(string $absolutePath, int $maxHeight): ?string
    {
        $key = 'document-layout.image.'.md5($absolutePath.'|'.@filemtime($absolutePath).'|'.$maxHeight);

        return Cache::remember($key, now()->addDay(), fn () => static::encodeImage($absolutePath, $maxHeight));
    }

    protected static function encodeImage(string $absolutePath, int $maxHeight): ?string
    {
        $data = @file_get_contents($absolutePath);

        if ($data === false) {
            return null;
        }

        if (strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION)) === 'svg') {
            if (! str_contains($data, '<svg')) {
                return null;
            }

            return 'data:image/svg+xml;base64,'.base64_encode($data);
        }

        $info = @getimagesizefromstring($data);

        if ($info === false) {
            return null;
        }

        if (static::MAX_IMAGE_PIXELS < $info[0] * $info[1]) {
            return null;
        }

        if ($info[1] > $maxHeight && function_exists('imagescale')) {
            $image = @imagecreatefromstring($data);
            $scaled = $image ? imagescale($image, (int) round($info[0] * $maxHeight / $info[1]), $maxHeight) : false;

            if ($scaled) {
                $isJpeg = $info['mime'] === 'image/jpeg';

                imagealphablending($scaled, false);
                imagesavealpha($scaled, true);

                ob_start();
                $isJpeg ? imagejpeg($scaled, null, 80) : imagepng($scaled);
                $data = ob_get_clean();

                return 'data:'.($isJpeg ? 'image/jpeg' : 'image/png').';base64,'.base64_encode($data);
            }
        }

        return 'data:'.$info['mime'].';base64,'.base64_encode($data);
    }
}
