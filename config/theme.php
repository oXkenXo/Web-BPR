<?php

/*
|--------------------------------------------------------------------------
| Theme
|--------------------------------------------------------------------------
|
| Brand tokens shared between Blade and non-Tailwind contexts (e.g. emails,
| PDF exports). The Tailwind palette in tailwind.config.js is the source of
| truth for CSS utility classes — keep these two in sync manually if the
| brand color changes.
|
*/

return [

    'colors' => [
        'primary' => '#003366',
        'secondary' => '#FFCC00',
    ],

    'logo' => [
        'mark' => env('THEME_LOGO_MARK', 'BPR'),
        'path' => env('THEME_LOGO_PATH'),
    ],

    'font' => 'Inter',
];
