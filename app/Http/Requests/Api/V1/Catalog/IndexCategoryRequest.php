<?php

namespace App\Http\Requests\Api\V1\Catalog;

use App\Http\Requests\Api\V1\Concerns\ResolvesPagination;
use Illuminate\Foundation\Http\FormRequest;

class IndexCategoryRequest extends FormRequest
{
    use ResolvesPagination;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'search' => ['sometimes', 'string', 'max:255'],
        ];
    }

    public function filters(): array
    {
        return array_filter([
            'search' => $this->input('search'),
        ], fn ($value) => $value !== null && $value !== '');
    }
}
