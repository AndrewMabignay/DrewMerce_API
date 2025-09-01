<?php

namespace App\Http\Controllers\product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductStoreRequest;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {

    }

    public function store(ProductStoreRequest $request)
    {
        return $request->handle();
    }

    public function edit()
    {

    }

    public function destroy()
    {

    }
}
