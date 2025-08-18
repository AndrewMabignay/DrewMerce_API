<?php

namespace App\Http\Requests\Product;

use App\Models\Product\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class CategoryStoreRequest extends FormRequest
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
        $id = $this->id ? decrypt($this->id) : null;

        return [
            'name' => ['required', 'string', 'max:250', 'unique:categories,name,' . $id],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    public function handle(): Category
    {
        $isUpdate = $this->filled('id');
        $categoryId = $isUpdate ? decrypt($this->id) : null;

        $category = $isUpdate ? Category::findOrFail($categoryId) : new Category();

        $category->name = $this->name;
        $category->slug = Str::slug($this->name);
        $category->status = $this->status;
        $category->save();

        return $category;
    }
}