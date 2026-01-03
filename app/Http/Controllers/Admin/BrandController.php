<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function storeAjax(Request $request)
    {
        $brand = new Brand();
        $brand->name = $request->name;
        $brand->save();

        return response()->json([
            'success' => true,
            'data' => $brand
        ]);
    }

}
