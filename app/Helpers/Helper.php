<?php

namespace App\Helpers;
use Illuminate\Support\Str;

class Helper
{
    public static function shout(string $string)
    {
        return strtoupper($string);
    }
    public static function generateUniqueCode($length = 8)
    {
        $letters = strtoupper(Str::random(4));
        $numbers = random_int(1000, 9999);
        return $letters . $numbers;
    }


}
