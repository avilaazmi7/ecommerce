<?php
// app/Helpers/StringHelper.php

namespace App\Helpers;

class StringHelper
{
    /**
     * Potong string agar tidak melebihi panjang maksimal
     * 
     * @param string $text
     * @param int $maxLength
     * @param string $suffix
     * @return string
     */
    public static function truncate($text, $maxLength = 50, $suffix = '...')
    {
        if (strlen($text) <= $maxLength) {
            return $text;
        }
        
        return substr($text, 0, $maxLength - strlen($suffix)) . $suffix;
    }
}