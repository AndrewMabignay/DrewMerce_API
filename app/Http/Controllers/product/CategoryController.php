<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CategoryIndexRequest;
use App\Http\Requests\Product\CategoryStoreRequest;
use App\Models\Product\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // CATEGORY: DISPLAY
    public function index(CategoryIndexRequest $request)
    {
        return $request->handle();
    }

    // CATEGORY: EDIT FORM
    public function edit($encryptedId)
    {   
        try {
            $category = Category::findOrFail(decrypt($encryptedId));

            return response()->json([ 'category' => $category ]); 
        } catch (\Exception $e) {
            return response()->json([ 'error' => 'Invalid ID' ], 400);
        }
    }

    // CATEGORY: CREATE & UPDATE
    public function store(CategoryStoreRequest $request)
    {
        return $request->handle();
    }

    // CATEGORY: DELETE
    public function destroy($encryptedId) 
    {
        $category = Category::findOrFail(decrypt($encryptedId));

        if (in_array($category->status, ['active'])) return response()->json([ 'message' => $category->status . ' category cannot be deleted.' ], 403);

        $category->delete();

        return response()->json([ 'message' => 'Category deleted successfully.' ], 200);
    }
}
