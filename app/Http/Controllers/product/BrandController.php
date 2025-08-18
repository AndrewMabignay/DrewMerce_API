<?php

namespace App\Http\Controllers\product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\BrandIndexRequest;
use App\Http\Requests\Product\BrandStoreRequest;
use App\Models\Product\Brand;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    public function index(BrandIndexRequest $request)
    {
        return $request->handle();
    }

    // BRAND: CREATE & UPDATE
    public function store(BrandStoreRequest $request)
    {
        return $request->handle();
    }

    // BRAND: EDIT FORM
    public function edit($encryptedId)
    {
        try {
            $brand = Brand::findOrFail(decrypt($encryptedId));

            return response()->json([ 'brand' => $brand ]); 
        } catch (\Exception $e) {
            return response()->json([ 'error' => 'Invalid ID' ], 400);
        }
    }

    // BRAND: DELETE
    public function destroy($encryptedId)
    {
        $brand = Brand::findOrFail(decrypt($encryptedId));

        // DELETE LOGO FROM STORAGE
        if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return response()->json([ 'message' => 'Brand deleted successfully.' ], 200);
    }
}
