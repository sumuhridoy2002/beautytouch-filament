<?php

namespace App\Http\Requests\Api\V1\Concerns;

trait ResolvesPagination
{
    public function perPage(int $default = 15, int $max = 50): int
    {
        $perPage = (int) $this->input('per_page', $default);

        return min(max($perPage, 1), $max);
    }
}
