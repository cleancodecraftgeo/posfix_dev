<?php

namespace App\Http\Controllers;

use Domain\Entity\Product;
use Illuminate\Http\Request;

class TestController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return response()->json(Product::query()
    
        ->with(['category.translate'])
        ->with('translate',function ($query) {
            $query->where('locale',app()->getLocale());
        })
        ->get());
    }
}
