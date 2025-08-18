<?php

namespace App\Http\Requests\Product;

use App\Models\Product\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryIndexRequest extends FormRequest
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
        
        $query = Category::query();

        // SEARCH FILTER
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%");
            });
        }

        // STATUS FILTER
        if ($status && in_array($status, ['active', 'inactive'])) {
            $query->where('status', $status);
        }

        $categories = $query->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->through(function ($category) {
                $category->encrypted_id = encrypt($category->id);
                $category->created_date = $category->created_at->format('Y-m-d');
                return $category;
            });

        return $categories;
    }
}
