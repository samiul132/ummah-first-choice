<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;

class CartController extends Controller
{
    /**
     * Display cart page
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('frontend.cart', compact('cart', 'total'));
    }

    /**
     * Add product to cart with variant support
     */
    public function addToCart(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'variant_id' => 'nullable|exists:product_variants,id',
        'color' => 'nullable|string',
        'size' => 'nullable|string',
        'quantity' => 'nullable|integer|min:1'
    ]);

    $product = Product::findOrFail($request->product_id);
    $quantity = $request->quantity ?? 1;
    
    // ✅ User এর selected color এবং size নিন (form থেকে আসা)
    $selectedColor = $request->color;
    $selectedSize = $request->size;
    
    // Get variant if provided
    $variant = null;
    if ($request->variant_id) {
        $variant = ProductVariant::findOrFail($request->variant_id);
        
        // Check variant stock
        if ($variant->stock < $quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock. Only ' . $variant->stock . ' items available.'
            ]);
        }
    }

    $cart = session()->get('cart', []);

    // ✅ Unique key তৈরি করুন: product + selected color + selected size
    if ($variant) {
        $uniqueKey = $product->id . '-' . strtolower(trim($selectedColor)) . '-' . strtolower(trim($selectedSize));
    } else {
        $uniqueKey = $product->id . '-' . ($selectedColor ?? 'default') . '-' . ($selectedSize ?? 'default');
    }

    // Check if item already exists in cart
    if (isset($cart[$uniqueKey])) {
        $newQuantity = $cart[$uniqueKey]['quantity'] + $quantity;
        
        // Check stock again for updated quantity
        if ($variant && $newQuantity > $variant->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot add more. Maximum available stock: ' . $variant->stock
            ]);
        }
        
        $cart[$uniqueKey]['quantity'] = $newQuantity;
    } else {
        // ✅ Add new item to cart (শুধু selected color/size save করুন)
        $cart[$uniqueKey] = [
            'product_id' => $product->id,
            'variant_id' => $variant ? $variant->id : null,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->discount_price ?? $product->price,
            'quantity' => $quantity,
            'color' => $selectedColor,  // ✅ শুধু selected color
            'size' => $selectedSize,    // ✅ শুধু selected size
            'dimensions' => $variant ? $variant->dimensions : null,
            'image' => $product->main_image,
            'max_stock' => $variant ? $variant->stock : 999,
        ];
    }

    session()->put('cart', $cart);

    // Calculate totals
    $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    $count = count($cart);

    return response()->json([
        'success' => true,
        'message' => 'Product added to cart successfully!',
        'total' => number_format($total, 2),
        'count' => $count,
    ]);
}

    /**
     * Get cart data for AJAX requests
     */
    public function getCartData()
    {
        $cart = session()->get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $id => $item) {
            $total += $item['price'] * $item['quantity'];
            $items[] = [
                'id' => $id,
                'product_id' => $item['product_id'],
                'variant_id' => $item['variant_id'] ?? null,
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'size' => $item['size'] ?? null,
                'color' => $item['color'] ?? null,
                'dimensions' => $item['dimensions'] ?? null,
                'max_stock' => $item['max_stock'] ?? 999,
                'image' => asset('uploads/product/full/' . $item['image']),
            ];
        }

        return response()->json([
            'items' => $items,
            'total' => number_format($total, 2),
            'count' => count($cart),
        ]);
    }

    /**
     * Increase quantity by 1
     */
    public function addOne(Request $request)
    {
        $cart = session()->get('cart', []);
        $id = $request->product_id;

        if (isset($cart[$id])) {
            $maxStock = $cart[$id]['max_stock'] ?? 999;
            
            if ($cart[$id]['quantity'] < $maxStock) {
                $cart[$id]['quantity']++;
                session()->put('cart', $cart);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Quantity increased'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Maximum stock reached! Only ' . $maxStock . ' items available.'
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ]);
    }

    /**
     * Decrease quantity by 1
     */
    public function removeOne($id)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            $cart[$id]['quantity']--;
            
            if ($cart[$id]['quantity'] <= 0) {
                unset($cart[$id]);
            }
            
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Quantity updated.');
    }

    /**
     * Remove item from cart
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Product removed from cart.');
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Cart cleared successfully.');
    }

    /**
     * Checkout page
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        // Validate stock before checkout
        foreach ($cart as $key => $item) {
            if (isset($item['variant_id'])) {
                $variant = ProductVariant::find($item['variant_id']);
                
                if (!$variant || $variant->stock < $item['quantity']) {
                    return redirect()->route('cart')->with('error', 
                        'Product "' . $item['name'] . '" is out of stock or has insufficient quantity.'
                    );
                }
            }
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('frontend.checkout', compact('cart', 'total'));
    }

    /**
     * Update cart item quantity via AJAX
     */
    public function updateQuantity(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);
        $cartKey = $request->cart_key;
        
        if (!isset($cart[$cartKey])) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found in cart'
            ]);
        }

        $maxStock = $cart[$cartKey]['max_stock'] ?? 999;
        
        if ($request->quantity > $maxStock) {
            return response()->json([
                'success' => false,
                'message' => 'Maximum available stock: ' . $maxStock
            ]);
        }

        $cart[$cartKey]['quantity'] = $request->quantity;
        session()->put('cart', $cart);

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully',
            'total' => number_format($total, 2),
            'item_total' => number_format($cart[$cartKey]['price'] * $cart[$cartKey]['quantity'], 2)
        ]);
    }
}