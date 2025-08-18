<?php

namespace App\Http\Requests\Product;

use App\Models\Product\Brand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandStoreRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:250', 'unique:brands,name,' . $id],
            'logo' => [$id ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,jpg,jfif', 'max:2048'],
        ];
    }

    public function handle(): Brand
    {
        $isUpdate = $this->filled('id');
        $brandId = $isUpdate ? decrypt($this->id) : null;

        $brand = $isUpdate ? Brand::findOrFail($brandId) : new Brand();

        $brandProfile = $brand->logo;

        if ($this->hasFile('logo')) {
            if ($brandProfile) {
                Storage::disk('public')->delete($brandProfile);
            }

            $brandProfile = $this->file('logo')->store('brand_logo', 'public'); 
        }

        $brand->name = $this->name;
        $brand->slug = Str::slug($this->name);
        $brand->logo = $brandProfile;
        $brand->save();

        return $brand;
    }
}
