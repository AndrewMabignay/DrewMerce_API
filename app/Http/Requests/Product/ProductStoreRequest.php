<?php

namespace App\Http\Requests\Product;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class ProductStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isUpdate = $this->filled('id');
        $productId = $isUpdate ? decrypt($this->id) : null;

        return [
            'category_id' => ['required', 'exists:categories,id'], 
            'brand_id' => ['nullable', 'exists:brands,id'], 
            'user_id' => ['required', 'exists:users,id'], 
            'name' => ['required', 'string', 'max:255'],
            // 'slug' => ['required', 'string', 'max:255', $isUpdate ? "unique:products,slug,{$productId}" : 'unique:products,slug'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    public function handle(): Product
    {
        $isUpdate = $this->filled('id');
        $productId = $isUpdate ? decrypt($this->id) : null;

        $product = $isUpdate ? Product::findOrFail($productId) : new Product();

        $product->category_id = $this->category_id;
        $product->brand_id = $this->brand_id;
        $product->user_id = $this->user_id;
        $product->name = $this->name;
        $product->slug = Str::slug($this->name);
        $product->description = $this->description;
        $product->price = $this->price;
        $product->stock_quantity = $this->stock_quantity;
        $product->status = $this->status;
        $product->save();

        return $product;
    }
}
