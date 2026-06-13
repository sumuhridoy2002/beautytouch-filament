<?php

namespace App\Filament\Concerns;

trait ResolvesUploads
{
    protected function resolveUpload(mixed $value): ?string
    {
        if (is_array($value)) {
            return filled($value) ? (string) (array_values($value)[0] ?? null) : null;
        }

        return filled($value) ? (string) $value : null;
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<string>  $keys
     * @return array<string, mixed>
     */
    protected function normalizeUploads(array $data, array $keys): array
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $data)) {
                $data[$key] = $this->resolveUpload($data[$key]);
            }
        }

        return $data;
    }
}
