<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;

class StudioAssetGenerator
{
    public static function generateAll(): void
    {
        $disk = Storage::disk('public');

        $categories = [
            'apparel' => ['bg' => '#EFEAE2', 'accent' => '#8E4B32', 'shape' => 'coat', 'label' => 'APPAREL'],
            'leather' => ['bg' => '#EBE5DC', 'accent' => '#6D442B', 'shape' => 'bag', 'label' => 'LEATHER'],
            'home' => ['bg' => '#E9ECE8', 'accent' => '#2F5D50', 'shape' => 'lamp', 'label' => 'HOME'],
            'audio' => ['bg' => '#E8EAEE', 'accent' => '#2A3342', 'shape' => 'headphones', 'label' => 'AUDIO'],
            'timepieces' => ['bg' => '#ECE9E4', 'accent' => '#8C6D3F', 'shape' => 'watch', 'label' => 'HOROLOGY'],
            'fragrance' => ['bg' => '#F1EAE6', 'accent' => '#9A4829', 'shape' => 'bottle', 'label' => 'SCENT'],
        ];

        foreach ($categories as $key => $cfg) {
            $disk->put(
                "seed/categories/{$key}.svg",
                self::renderStudioSvg($cfg['bg'], $cfg['accent'], $cfg['shape'], $cfg['label'], 'COLLECTION')
            );
        }

        $banners = [
            'banner-1' => ['#1C1A17', '#B85D3B', 'lamp', 'AUTUMN / WINTER EDIT', 'Crafted for Quiet Luxury'],
            'banner-2' => ['#1F2926', '#D4A373', 'bag', 'HERITAGE SADDLERY', 'Full-Grain Italian Leather'],
            'banner-3' => ['#1D222B', '#C27D52', 'headphones', 'STUDIO ACOUSTICS', 'Precision Sound Architecture'],
        ];

        foreach ($banners as $key => [$bg, $accent, $shape, $tag, $title]) {
            $disk->put(
                "seed/banners/{$key}.svg",
                self::renderBannerSvg($bg, $accent, $shape, $tag, $title)
            );
        }
    }

    public static function generateProductImages(string $slug, string $shape, string $bg, string $accent, string $title): array
    {
        $disk = Storage::disk('public');
        $variants = [
            ['suffix' => 'main', 'bg' => $bg, 'accent' => $accent, 'sub' => 'STUDIO VIEW'],
            ['suffix' => 'detail', 'bg' => self::tintBg($bg, 1), 'accent' => $accent, 'sub' => 'DETAIL & FINISH'],
            ['suffix' => 'editorial', 'bg' => self::tintBg($bg, 2), 'accent' => '#262421', 'sub' => 'EDITION SERIES'],
        ];

        $paths = [];
        foreach ($variants as $v) {
            $path = "seed/products/{$slug}-{$v['suffix']}.svg";
            $disk->put($path, self::renderStudioSvg($v['bg'], $v['accent'], $shape, strtoupper($title), $v['sub']));
            $paths[] = $path;
        }

        return $paths;
    }

    private static function tintBg(string $hex, int $variant): string
    {
        return match ($variant) {
            1 => '#F4EFE8',
            default => '#E6E1D9',
        };
    }

    private static function shapeMarkup(string $shape, string $accent): string
    {
        return match ($shape) {
            'watch' => <<<SVG
                <rect x="355" y="170" width="90" height="145" rx="14" fill="#2A2825"/>
                <rect x="355" y="545" width="90" height="145" rx="14" fill="#2A2825"/>
                <circle cx="400" cy="430" r="138" fill="#D5CEC4" stroke="{$accent}" stroke-width="10"/>
                <circle cx="400" cy="430" r="114" fill="#FAF8F5"/>
                <line x1="400" y1="430" x2="400" y2="355" stroke="#1A1917" stroke-width="6" stroke-linecap="round"/>
                <line x1="400" y1="430" x2="458" y2="455" stroke="{$accent}" stroke-width="4" stroke-linecap="round"/>
                <circle cx="400" cy="430" r="8" fill="{$accent}"/>
            SVG,
            'bag' => <<<SVG
                <path d="M310 340 C310 245, 490 245, 490 340" stroke="{$accent}" stroke-width="18" fill="none" stroke-linecap="round"/>
                <rect x="240" y="340" width="320" height="295" rx="28" fill="{$accent}"/>
                <path d="M240 420 L400 475 L560 420" stroke="#F6F2EC" stroke-opacity="0.35" stroke-width="4" fill="none"/>
                <rect x="372" y="455" width="56" height="32" rx="8" fill="#E6C89F"/>
            SVG,
            'headphones' => <<<SVG
                <path d="M245 450 C245 250, 555 250, 555 450" stroke="#23252A" stroke-width="24" fill="none" stroke-linecap="round"/>
                <rect x="215" y="420" width="68" height="150" rx="34" fill="{$accent}"/>
                <rect x="517" y="420" width="68" height="150" rx="34" fill="{$accent}"/>
                <rect x="273" y="445" width="22" height="100" rx="11" fill="#18191D"/>
                <rect x="505" y="445" width="22" height="100" rx="11" fill="#18191D"/>
            SVG,
            'lamp' => <<<SVG
                <path d="M255 390 L315 235 H485 L545 390 Z" fill="{$accent}"/>
                <rect x="386" y="390" width="28" height="205" fill="#C9A87C"/>
                <ellipse cx="400" cy="605" rx="115" ry="22" fill="#2A2825"/>
                <ellipse cx="400" cy="390" rx="145" ry="12" fill="#FAF8F5" fill-opacity="0.25"/>
            SVG,
            'bottle' => <<<SVG
                <rect x="355" y="210" width="90" height="65" rx="8" fill="#242220"/>
                <rect x="375" y="275" width="50" height="35" fill="#D5C7B4"/>
                <rect x="295" y="310" width="210" height="310" rx="28" fill="{$accent}" fill-opacity="0.9"/>
                <rect x="330" y="395" width="140" height="135" rx="8" fill="#FAF8F5"/>
                <line x1="355" y1="445" x2="445" y2="445" stroke="#242220" stroke-width="4"/>
                <line x1="370" y1="472" x2="430" y2="472" stroke="#8C857B" stroke-width="3"/>
            SVG,
            default => <<<SVG
                <path d="M320 230 L400 205 L480 230 L565 315 L520 375 L485 350 V635 H315 V350 L280 375 L235 315 Z" fill="{$accent}"/>
                <path d="M360 220 L400 315 L440 220" stroke="#FAF8F5" stroke-opacity="0.45" stroke-width="5" fill="none"/>
                <circle cx="400" cy="405" r="7" fill="#FAF8F5"/>
                <circle cx="400" cy="460" r="7" fill="#FAF8F5"/>
            SVG,
        };
    }

    private static function renderStudioSvg(string $bg, string $accent, string $shape, string $title, string $subtitle): string
    {
        $safeTitle = htmlspecialchars(mb_substr($title, 0, 28), ENT_XML1);
        $safeSub = htmlspecialchars($subtitle, ENT_XML1);
        $shapeSvg = self::shapeMarkup($shape, $accent);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 960" fill="none">
  <defs>
    <radialGradient id="glow" cx="50%" cy="42%" r="52%">
      <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.85"/>
      <stop offset="100%" stop-color="{$bg}" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <rect width="800" height="960" fill="{$bg}"/>
  <circle cx="400" cy="420" r="320" fill="url(#glow)"/>
  <ellipse cx="400" cy="675" rx="185" ry="26" fill="#000000" fill-opacity="0.08"/>
  {$shapeSvg}
  <text x="400" y="810" text-anchor="middle" font-family="Georgia, serif" font-size="24" fill="#1F1D1A" letter-spacing="3">{$safeTitle}</text>
  <text x="400" y="846" text-anchor="middle" font-family="Arial, sans-serif" font-size="14" fill="#736D65" letter-spacing="4">{$safeSub}</text>
</svg>
SVG;
    }

    private static function renderBannerSvg(string $bg, string $accent, string $shape, string $tag, string $title): string
    {
        $shapeSvg = self::shapeMarkup($shape, $accent);
        $safeTag = htmlspecialchars($tag, ENT_XML1);
        $safeTitle = htmlspecialchars($title, ENT_XML1);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 720" fill="none">
  <defs>
    <radialGradient id="spotlight" cx="72%" cy="48%" r="48%">
      <stop offset="0%" stop-color="{$accent}" stop-opacity="0.32"/>
      <stop offset="100%" stop-color="{$bg}" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <rect width="1440" height="720" fill="{$bg}"/>
  <rect width="1440" height="720" fill="url(#spotlight)"/>
  <circle cx="1040" cy="360" r="270" stroke="#FFFFFF" stroke-opacity="0.08" stroke-width="1.5"/>
  <circle cx="1040" cy="360" r="205" stroke="{$accent}" stroke-opacity="0.25" stroke-width="1.5"/>
  <g transform="translate(640, -65) scale(0.95)">
    {$shapeSvg}
  </g>
  <text x="90" y="650" font-family="Arial, sans-serif" font-size="13" fill="#FFFFFF" fill-opacity="0.45" letter-spacing="5">{$safeTag} · {$safeTitle}</text>
</svg>
SVG;
    }
}
