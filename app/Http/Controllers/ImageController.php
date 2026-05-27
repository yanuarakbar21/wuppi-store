<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ImageController extends Controller
{
    public function placeholder(Request $request)
    {
        $width = $request->integer('w', 600);
        $height = $request->integer('h', 800);
        $text = $request->input('text', 'WUPPI');
        $bg = $request->input('bg', '0a1628');
        $fg = $request->input('fg', 'ffffff');

        $pattern = match(true) {
            $height > $width * 1.2 => 'portrait',
            $width > $height * 1.2 => 'landscape',
            default => 'square',
        };

        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="{$width}" height="{$height}" viewBox="0 0 {$width} {$height}">
            <defs>
                <linearGradient id="bg-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#{$bg}"/>
                    <stop offset="50%" style="stop-color:#{$bg};stop-opacity:0.85"/>
                    <stop offset="100%" style="stop-color:#{$bg};stop-opacity:0.7"/>
                </linearGradient>
                <radialGradient id="glow" cx="30%" cy="30%" r="60%">
                    <stop offset="0%" style="stop-color:#{$fg};stop-opacity:0.06"/>
                    <stop offset="100%" style="stop-color:#{$fg};stop-opacity:0"/>
                </radialGradient>
                <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="#{$fg}" stroke-width="0.5" opacity="0.04"/>
                </pattern>
                <clipPath id="suit-clip">
                    <rect width="{$width}" height="{$height}"/>
                </clipPath>
            </defs>
            <rect width="{$width}" height="{$height}" fill="url(#bg-grad)"/>
            <rect width="{$width}" height="{$height}" fill="url(#glow)"/>
            <rect width="{$width}" height="{$height}" fill="url(#grid)"/>
            <g clip-path="url(#suit-clip)" opacity="0.08">
                <svg x="{$width}/2-60" y="{$height}/2-100" width="120" height="200" viewBox="0 0 24 40" fill="none" stroke="#{$fg}" stroke-width="0.5">
                    <path d="M4 8l8-4 8 4M4 8v24l8 4M4 8l-4 6M20 8l4 6M12 4v32M8 16h8M8 22h8"/>
                </svg>
            </g>
            <text x="{$width}/2" y="{$height}/2-8" font-family="system-ui,-apple-system,sans-serif" font-size="22" font-weight="700" fill="#{$fg}" opacity="0.5" text-anchor="middle" letter-spacing="3">{$text}</text>
            <text x="{$width}/2" y="{$height}/2+22" font-family="system-ui,-apple-system,sans-serif" font-size="10" font-weight="400" fill="#{$fg}" opacity="0.2" text-anchor="middle" letter-spacing="2">WUPPI</text>
        </svg>
        SVG;

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
}
