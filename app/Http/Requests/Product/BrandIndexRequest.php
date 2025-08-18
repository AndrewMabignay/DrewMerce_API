<?php

namespace App\Http\Requests\Product;

use App\Models\Product\Brand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Pagination\LengthAwarePaginator;

class BrandIndexRequest extends FormRequest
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
        return [
            //
        ];
    }

    public function handle(): LengthAwarePaginator
    {
        $perPage = $this->get('per_page', 5); // DEFAULT 5 PAGE
        $search  = $this->get('search', null);
        $status  = $this->get('status', null); 

        $query = Brand::query();

        // SEARCH FILTER
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")
                ->orWhere('logo', 'like', "%{$search}%");
            });
        }

        $brands = $query->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->through(function ($brand) {
                $brand->encrypted_id = encrypt($brand->id);
                $brand->created_date = $brand->created_at->format('Y-m-d');
                return $brand;
            });

        return $brands;
    }
}
