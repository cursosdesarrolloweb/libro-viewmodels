<?php

namespace App\Http\Requests;

use App\DataTransferObjects\Products\ProductData;
use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'price' => [
                'required', 'numeric', 'decimal:0,2',
                'between:0.01,100000',
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::enum(ProductStatus::class)],
            'available_from' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'is_available' => ['boolean'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ];
    }

    public function toDto(): ProductData
    {
        $data = $this->safe();

        return new ProductData(
            name: $data->input('name'),
            price: (int) round($data->float('price') * 100),
            description: $data->input('description'),
            status: ProductStatus::from($data->input('status')),
            availableFrom: $data->date(
                'available_from', 'Y-m-d\TH:i', 'Europe/Madrid',
            )?->setTimezone(config('app.timezone'))->toImmutable(),
            isAvailable: $data->boolean('is_available'),
            categoryId: $data->filled('category_id')
                ? $data->integer('category_id')
                : null,
        );
    }
}
