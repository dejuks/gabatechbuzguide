<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ownership is checked in the controller
    }

    public function rules(): array
    {
        $required = $this->route('product') ? 'sometimes' : 'required';
        $locales = implode(',', array_keys(config('gabacloud.locales')));
        $uploads = config('gabacloud.uploads');

        return [
            'category_id' => [$required, Rule::exists('categories', 'id')->where('type', 'product')->where('is_active', true)],
            'title' => [$required, "array:{$locales}"],
            'title.en' => ['required_with:title', 'string', 'max:160'],
            'title.*' => ['nullable', 'string', 'max:160'],
            'summary' => ['nullable', "array:{$locales}"],
            'summary.*' => ['nullable', 'string', 'max:300'],
            'description' => [$required, "array:{$locales}"],
            'description.en' => ['required_with:description', 'string', 'max:20000'],
            'description.*' => ['nullable', 'string', 'max:20000'],
            'price' => [$required, 'numeric', 'min:0', 'max:9999999999'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'file' => ['nullable', 'file', "mimes:{$uploads['product_file_types']}", "max:{$uploads['product_file_max_kb']}"],
        ];
    }
}
