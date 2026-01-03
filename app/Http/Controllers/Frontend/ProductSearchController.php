<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;  
use App\Models\Category; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');
        
        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a search term',
                'results' => []
            ]);
        }

        $results = $this->searchProductsWithRelevance($query);

        return response()->json([
            'success' => true,
            'query' => $query,
            'total' => count($results),
            'results' => $results
        ]);
    }

    private function searchProductsWithRelevance($searchTerm)
    {
        $searchTerm = strtolower(trim($searchTerm));
        $keywords = explode(' ', $searchTerm);

        $products = Product::where('status', 'active')
            ->with(['category', 'brand'])
            ->get();

        $scoredProducts = [];

        foreach ($products as $product) {
            $score = $this->calculateRelevanceScore($product, $searchTerm, $keywords);
            
            if ($score > 0) {
                $scoredProducts[] = [
                    'product' => $product,
                    'score' => $score,
                    'percentage' => round($score, 2)
                ];
            }
        }

        usort($scoredProducts, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return array_map(function($item) {
            return [
                'id' => $item['product']->id,
                'name' => $item['product']->name,
                'slug' => $item['product']->slug,
                'price' => $item['product']->price,
                'discount_price' => $item['product']->discount_price,
                'main_image' => $item['product']->main_image,
                'category' => $item['product']->category->category_name ?? null,
                'brand' => $item['product']->brand->brand_name ?? null,
                'rating' => $item['product']->rating,
                'match_percentage' => $item['percentage'] . '%',
                'relevance_score' => $item['score'],
                'url' => url('product/' . $item['product']->slug)
            ];
        }, $scoredProducts);
    }

    private function calculateRelevanceScore($product, $fullSearchTerm, $keywords)
    {
        $score = 0;
        $maxScore = 0;

        $fields = [
            'name' => 50,           
            'tags' => 30,
            'description' => 20,
            'short_description' => 20,
            'category' => 15,
            'brand' => 15,
            'sku' => 10,
            'color' => 8,
            'material' => 8,
            'size' => 5
        ];

        foreach ($fields as $field => $weight) {
            $maxScore += $weight;
            $fieldValue = '';

            switch ($field) {
                case 'category':
                    $fieldValue = $product->category->category_name ?? '';
                    break;
                case 'brand':
                    $fieldValue = $product->brand->brand_name ?? '';
                    break;
                default:
                    $fieldValue = $product->$field ?? '';
            }

            $fieldValue = strtolower(strip_tags($fieldValue));

            if (strpos($fieldValue, $fullSearchTerm) !== false) {
                if ($fieldValue === $fullSearchTerm) {
                    $score += $weight; 
                } else if (strpos($fieldValue, ' ' . $fullSearchTerm . ' ') !== false || 
                          strpos($fieldValue, $fullSearchTerm . ' ') === 0 ||
                          strpos($fieldValue, ' ' . $fullSearchTerm) === strlen($fieldValue) - strlen($fullSearchTerm) - 1) {
                    $score += $weight * 0.9; 
                } else {
                    $score += $weight * 0.7; 
                }
            } else {
                $keywordMatches = 0;
                foreach ($keywords as $keyword) {
                    if (strlen($keyword) > 2 && strpos($fieldValue, $keyword) !== false) {
                        $keywordMatches++;
                    }
                }
                
                if ($keywordMatches > 0) {
                    $keywordScore = ($keywordMatches / count($keywords)) * $weight * 0.5;
                    $score += $keywordScore;
                }
            }
        }

        return ($score / $maxScore) * 100;
    }

    public function searchPage(Request $request)
    {
        $query = $request->input('query');
        $results = [];
        
        if (!empty($query)) {
            $searchResults = $this->searchProductsWithRelevance($query);
            $results = collect($searchResults)->map(function($item) {
                return (object) $item;
            });
        }

        $categories = Category::all();

        return view('frontend.search', [
            'query' => $query,
            'results' => $results,
            'total' => count($results),
            'categories' => $categories  
        ]);
    }
}