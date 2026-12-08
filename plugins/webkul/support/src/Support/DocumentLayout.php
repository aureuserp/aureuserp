<?php

namespace Webkul\Support\Support;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Storage;
use Webkul\Support\Models\Company;
use Webkul\Support\Settings\BrandSettings;
use Webkul\Support\Settings\DocumentLayoutSettings;

class DocumentLayout
{
    public static function tokens(): array
    {
        return app(DocumentLayoutSettings::class)->toArray();
    }

    public static function logo(?Company $company = null): ?string
    {
        $candidates = array_filter([
            app(DocumentLayoutSettings::class)->logo,
            $company?->logo,
            $company?->partner?->avatar,
            app(BrandSettings::class)->light_logo,
        ]);

        foreach ($candidates as $path) {
            $resolved = static::resolvePath($path);

            if ($resolved) {
                return static::toDataUri($resolved);
            }
        }

        return null;
    }

    public static function logoFromPath(?string $path): ?string
    {
        $resolved = static::resolvePath($path);

        return $resolved ? static::toDataUri($resolved) : null;
    }

    public static function tint(string $hex, float $pct): string
    {
        $hex = ltrim($hex, '#');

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
        if (blank($path)) {
            return null;
        }

        if (is_file($path)) {
            return $path;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->path($path);
        }

        foreach ([public_path($path), public_path('storage/'.$path)] as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    protected static function toDataUri(string $absolutePath): ?string
    {
        $data = @file_get_contents($absolutePath);

        if ($data === false) {
            return null;
        }

        $mime = match (strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'gif'         => 'image/gif',
            'webp'        => 'image/webp',
            'svg'         => 'image/svg+xml',
            default       => 'image/png',
        };

        return 'data:'.$mime.';base64,'.base64_encode($data);
    }
}
