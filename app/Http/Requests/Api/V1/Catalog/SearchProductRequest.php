<?php

namespace App\Http\Requests\Api\V1\Catalog;

use App\Http\Requests\Api\V1\Concerns\ResolvesPagination;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SearchProductRequest extends FormRequest
{
    use ResolvesPagination;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['required', 'string', 'min:2', 'max:255'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'category_id' => ['sometimes', 'integer', Rule::exists('categories', 'id')],
            'brand_id' => ['sometimes', 'integer', Rule::exists('brands', 'id')],
            'is_featured' => ['sometimes', 'boolean'],
            'show_on_homepage' => ['sometimes', 'boolean'],
        ];
    }

    public function queryString(): string
    {
        return $this->input('q');
    }

    public function filters(): array
    {
        $filters = array_filter([
            'category_id' => $this->input('category_id'),
            'brand_id' => $this->input('brand_id'),
            'is_featured' => $this->has('is_featured') ? $this->boolean('is_featured') : null,
            'show_on_homepage' => $this->has('show_on_homepage') ? $this->boolean('show_on_homepage') : null,
        ], fn ($value) => $value !== null && $value !== '');

        $filters['per_page'] = $this->perPage();

        return $filters;
    }
}
