<?php

namespace App\Http\Requests\Api\V1\Order;

use App\Enums\OrderStatus;
use App\Http\Requests\Api\V1\Concerns\ResolvesPagination;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexOrderRequest extends FormRequest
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
            'status' => ['sometimes', 'string', Rule::enum(OrderStatus::class)],
        ];
    }

    public function filters(): array
    {
        return array_filter([
            'status' => $this->input('status'),
        ], fn ($value) => $value !== null && $value !== '');
    }
}
