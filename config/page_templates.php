<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Page templates (WordPress-style)
    |--------------------------------------------------------------------------
    |
    | Each template can define custom fields shown in admin when selected.
    | Values are stored in page_metas (like wp_postmeta).
    |
    */

    'default' => [
        'label' => 'Default',
        'fields' => [
            [
                'key' => 'subtitle',
                'label' => 'Subtitle',
                'type' => 'text',
                'placeholder' => 'Optional page subtitle',
            ],
            [
                'key' => 'intro',
                'label' => 'Intro text',
                'type' => 'textarea',
                'placeholder' => 'Short intro above the main content',
            ],
        ],
    ],

    'full-width' => [
        'label' => 'Full Width',
        'fields' => [
            [
                'key' => 'banner_text',
                'label' => 'Banner text',
                'type' => 'text',
                'placeholder' => 'Text shown on the banner',
            ],
            [
                'key' => 'section_heading',
                'label' => 'Section heading',
                'type' => 'text',
            ],
        ],
    ],

];
