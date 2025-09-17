<?php

namespace App\Support;

class Locales
{
    /**
     * Standardized locale options (keys include common variants to avoid blanks in existing data).
     * Labels are in English for consistency across all admin pages.
     */
    public static function options(): array
    {
        return [
            // English
            'en' => 'English',

            // Portuguese
            'pt' => 'Portuguese (Portugal)',

            // Danish
            'da' => 'Danish',

            // Turkish
            'tr' => 'Turkish',
        ];
    }
}
