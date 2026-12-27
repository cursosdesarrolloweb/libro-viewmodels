<?php

namespace App\Http\Requests;

use App\DataTransferObjects\Products\ProductFiltersData;
use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'category_id' => ['nullable', 'integer'],
            'status' => [
                'nullable', Rule::enum(ProductStatus::class),
            ],
        ];
    }

    public function toDto(): ProductFiltersData
    {
        $data = $this->safe();

        return new ProductFiltersData(
            categoryId: $data->filled('category_id')
                ? $data->integer('category_id')
                : null,
            status: $data->enum('status', ProductStatus::class),
        );
    }
}
