<?php

namespace App\Http\Controllers;

use App\Support\Captcha;
use Illuminate\Http\Response;

class CaptchaController extends Controller
{
    public function image(string $purpose): Response
    {
        abort_unless(
            in_array($purpose, ['login', 'inquiry', 'password'], true),
            404
        );

        $code = Captcha::generate($purpose);

        $width = 150;
        $height = 52;

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . $height . '" viewBox="0 0 ' . $width . ' ' . $height . '">';
        $svg .= '<rect width="100%" height="100%" rx="8" fill="#F4F0EE"/>';

        for ($i = 0; $i < 7; $i++) {
            $x1 = random_int(0, $width);
            $y1 = random_int(0, $height);
            $x2 = random_int(0, $width);
            $y2 = random_int(0, $height);

            $svg .= '<line x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '" stroke="#8d6666" stroke-width="1" opacity="0.35"/>';
        }

        for ($i = 0; $i < 30; $i++) {
            $x = random_int(2, $width - 2);
            $y = random_int(2, $height - 2);
            $radius = random_int(1, 2);

            $svg .= '<circle cx="' . $x . '" cy="' . $y . '" r="' . $radius . '" fill="#674040" opacity="0.25"/>';
        }

        $svg .= '<text x="75" y="36" text-anchor="middle" font-family="monospace" font-size="29" font-weight="bold" letter-spacing="7" fill="#362727">';

        foreach (str_split($code) as $index => $digit) {
            $x = 30 + ($index * 23);
            $rotation = random_int(-12, 12);

            $svg .= '<tspan x="' . $x . '" dy="0" transform="rotate(' . $rotation . ' ' . $x . ' 32)">' . $digit . '</tspan>';
        }

        $svg .= '</text>';
        $svg .= '</svg>';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}