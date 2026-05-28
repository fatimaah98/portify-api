<?php

namespace App\Traits;

trait SlugTrait
{
    protected function slug($name, $replace_char = '-'): string
    {
        $name = str_replace(['&', '+', '-', '@', '*'], ["-", "-", "-", "-", "-"] /*['and', 'plus', 'minus', 'at', 'star']*/, $name);
        $name = preg_replace('~[^\pL\d.]+~u', $replace_char, $name);
        $name = iconv('utf-8', 'utf-8//TRANSLIT', $name);
        $name = trim($name, $replace_char);
        $name = preg_replace('~-+~', $replace_char, $name);
        $name = strtolower($name);
        if (empty($name)) {
            return 'N-A';
        }

        return substr($name, 0, 200);
    }
}
