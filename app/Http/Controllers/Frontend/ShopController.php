<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function shop(Request $request)
    {
        $query = Product::with('variants') // ✅ Load variants
                        ->where('status', 'active');
        
        // Filter by price
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $min = $request->input('min_price', 0);
            $max = $request->input('max_price', 999999);
            $query->whereBetween('discount_price', [$min, $max]);
        }

       // ✅ Combined filter for color and size
        if (($request->has('colors') && !empty($request->colors)) ||
            ($request->has('sizes') && !empty($request->sizes))) {

            $query->whereHas('variants', function($q) use ($request) {
                $q->where(function($sub) use ($request) {
                    if ($request->has('colors') && !empty($request->colors)) {
                        $sub->where(function($c) use ($request) {
                            foreach ($request->colors as $color) {
                                $c->orWhere('color', 'LIKE', "%{$color}%");
                            }
                        });
                    }

                    if ($request->has('sizes') && !empty($request->sizes)) {
                        $sub->where(function($s) use ($request) {
                            foreach ($request->sizes as $size) {
                                $s->orWhere('size', 'LIKE', "%{$size}%");
                            }
                        });
                    }
                });
            });
        }

        
        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        // Sorting
        $sortBy = $request->get('sort', 'latest');
        switch($sortBy) {
            case 'latest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'popularity':
                $query->orderBy('rating', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'price_low':
                $query->orderBy('discount_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('discount_price', 'desc');
                break;
        }
        
        // Pagination
        $perPage = $request->get('show', 9);
        $products = $query->paginate($perPage);
        
        // Get categories for filter
        $categories = Category::all();
        
        // Get filter counts
        $allProductsCount = Product::where('status', 'active')->count();
        
        // Get dynamic price ranges based on actual products
        $priceRanges = $this->getPriceRanges();
        
        // Get all unique colors from variants
        $colors = $this->getUniqueColors();
        
        // Get all unique sizes from variants
        $sizes = $this->getUniqueSizes();
        
        return view('frontend.shop', compact(
            'products', 
            'categories', 
            'allProductsCount',
            'priceRanges',
            'colors',
            'sizes'
        ));
    }
    
    /**
     * Get price ranges with counts
     */
    private function getPriceRanges()
    {
        return [
            [
                'label' => '$0 - $100',
                'value' => '0-100',
                'count' => Product::where('status', 'active')->whereBetween('price', [0, 100])->count()
            ],
            [
                'label' => '$100 - $200',
                'value' => '100-200',
                'count' => Product::where('status', 'active')->whereBetween('price', [100, 200])->count()
            ],
            [
                'label' => '$200 - $300',
                'value' => '200-300',
                'count' => Product::where('status', 'active')->whereBetween('price', [200, 300])->count()
            ],
            [
                'label' => '$300 - $400',
                'value' => '300-400',
                'count' => Product::where('status', 'active')->whereBetween('price', [300, 400])->count()
            ],
            [
                'label' => '$400 - $500',
                'value' => '400-500',
                'count' => Product::where('status', 'active')->whereBetween('price', [400, 500])->count()
            ],
            [
                'label' => '$500+',
                'value' => '500-plus',
                'count' => Product::where('status', 'active')->where('price', '>', 500)->count()
            ]
        ];
    }
    
    /**
     * Get unique colors from all products
     */
    private function getUniqueColors()
    {
        $variants = \App\Models\ProductVariant::whereHas('product', function($q) {
            $q->where('status', 'active');
        })->whereNotNull('color')->pluck('color');
        
        $colors = [];
        foreach ($variants as $colorString) {
            $colorArray = explode(',', $colorString);
            foreach ($colorArray as $color) {
                $color = trim($color);
                if (!empty($color) && !isset($colors[$color])) {
                    $colors[$color] = [
                        'name' => ucfirst($color),
                        'count' => \App\Models\ProductVariant::whereHas('product', function($q) {
                            $q->where('status', 'active');
                        })->where('color', 'LIKE', "%{$color}%")->count()
                    ];
                }
            }
        }
        
        return $colors;
    }
    
    /**
     * Get unique sizes from all products
     */
    private function getUniqueSizes()
    {
        $variants = \App\Models\ProductVariant::whereHas('product', function($q) {
            $q->where('status', 'active');
        })->whereNotNull('size')->pluck('size');
        
        $sizes = [];
        foreach ($variants as $sizeString) {
            $sizeArray = explode(',', $sizeString);
            foreach ($sizeArray as $size) {
                $size = trim($size);
                if (!empty($size) && !isset($sizes[$size])) {
                    $sizes[$size] = [
                        'name' => strtoupper($size),
                        'count' => \App\Models\ProductVariant::whereHas('product', function($q) {
                            $q->where('status', 'active');
                        })->where('size', 'LIKE', "%{$size}%")->count()
                    ];
                }
            }
        }
        
        return $sizes;
    }
}