<?php

namespace App\Support;

use Illuminate\Support\Str;

class SlugGenerator
{
    public function generate(string $value, callable $existsChecker): string
    {
        $baseSlug = Str::slug($value);

        if ($baseSlug === '') {
            $baseSlug = 'item';
        }

        $slug = $baseSlug;
        $counter = 1;

        while ($existsChecker($slug)) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
