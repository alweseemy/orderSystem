<?php

declare(strict_types=1);

return [
    'mode' => 'utf-8',
    'format' => 'A4',
    'author' => 'Laravel PDF',
    'subject' => 'Laravel PDF',
    'keywords' => 'Laravel PDF',
    'creator' => 'Laravel PDF',
    'display_mode' => 'fullpage',
    'tempDir' => base_path('/temp/'),
    'pdf_a' => false,
    'pdf_a_auto' => false,
    'icc_profile_path' => '',
    'defaultCssFile' => false,
    'margin_top' => 0,
    'margin_right' => 0,
    'margin_bottom' => 0,
    'margin_left' => 0,
    'pdfWrapper' => 'misterspelik\LaravelPdf\Wrapper\PdfWrapper',
    'font_path' => base_path('public/fonts/'),
    'font_data' => [
        'rbregular' => [
            'R' => 'rbregular.ttf',
            'B' => 'rbregular.ttf',
            'BI' => 'rbregular.ttf',
            'useOTL' => 0xFF,
            'useKashida' => 75,
        ],
    ],
];
