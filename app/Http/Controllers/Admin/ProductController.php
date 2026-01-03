<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Brand;
use File;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request){
        
         if ($request->ajax()) {
                $data = Product::with('variants', 'category', 'brand')->get();
                
                return DataTables::of($data)
                ->addColumn('category_name', function ($row) {
                    return $row->category ? $row->category->category_name : '';
                })
                ->addColumn('brand', function ($row) {
                    return $row->brand ? $row->brand->name : '';
                })
                ->addColumn('total_stock', function ($row) {
                    $totalStock = $row->variants->sum('stock');
                    $badge = $totalStock > 0 
                        ? '<span class="badge badge-success badge-stock">'.$totalStock.'</span>'
                        : '<span class="badge badge-danger badge-stock">Out of Stock</span>';
                    return $badge;
                })
                ->addColumn('variants_info', function ($row) {
                    if ($row->variants->count() == 0) {
                        return '<span class="text-muted">No variants</span>';
                    }
                    
                    $html = '<div style="max-width: 200px;">';
                    foreach ($row->variants as $variant) {
                        $label = [];
                        if ($variant->size) $label[] = 'S:'.$variant->size;
                        if ($variant->color) $label[] = 'C:'.$variant->color;
                        if ($variant->dimensions) $label[] = 'D:'.$variant->dimensions;
                        
                        $labelText = implode(' | ', $label);
                        $html .= '<span class="variant-badge" title="Stock: '.$variant->stock.'">'
                               . $labelText . ' ('.$variant->stock.')'
                               . '</span> ';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->addIndexColumn()
                ->addColumn('main_image', function($row){
                    $img = $row->main_image 
                        ? asset('uploads/product/thumbnail/'.$row->main_image) 
                        : asset('uploads/product/thumbnail/no-image.jpg');
                    return '<img src="'.$img.'" width="50">';
                })
                ->addColumn('gallery_images', function($row){
                if (!$row->gallery_images) {
                    return '<div class="gallery-preview">
                                <img src="'.asset('uploads/product/gallery/no-image.jpg').'" width="50">
                            </div>';
                }

                $images = json_decode($row->gallery_images, true);
                if (!is_array($images)) $images = [$row->gallery_images];

                    $latest = end($images); 
                    $latestPath = asset('uploads/product/gallery/'.$latest);

                    $hoverHtml = '';
                    foreach ($images as $img) {
                        $path = asset('uploads/product/gallery/'.$img);
                        $hoverHtml .= '<img src="'.$path.'" alt="" />';
                    }

                    return '
                        <div class="gallery-preview">
                            <img src="'.$latestPath.'" width="50">
                            <div class="gallery-hover">
                                '.$hoverHtml.'
                            </div>
                        </div>';
                })

                ->addColumn('action', function($row){

                    $btn = '
                    <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupVerticalDrop2" type="button" class="btn btn-primary dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action <i class="mdi mdi-chevron-down"></i>
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop2">
                                <a class="dropdown-item" href="'.url('admin/product/'.$row->id.'/edit').'">Edit</a>
                                <a class="dropdown-item delete-row" href="'.url('admin/product/'.$row->id).'">Delete</a>
                            </div>
                            </div>
                        </div>';
   
                        return $btn;
                })
                ->rawColumns(['main_image','gallery_images', 'action', 'description','short_description', 'total_stock', 'variants_info'])
                ->addColumn('description', function($row){
                    $fullText = strip_tags($row->description); 
                    $shortText = \Str::words($fullText, 5, '...'); 
                    return '<span title="'.e($fullText).'">'.$shortText.'</span>';
                })
                ->addColumn('short_description', function($row){
                    $fullText = strip_tags($row->short_description); 
                    $shortText = \Str::words($fullText, 5, '...'); 
                    return '<span title="'.e($fullText).'">'.$shortText.'</span>';
                })
                ->make(true);
        }

        return view('admin.product.index');
    }

    public function create()
    {
        $data['categories'] = Category::all();
        $data['brands'] = Brand::all();

        return view('admin.product.create', $data);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'variants.*.stock' => 'required|integer|min:0',
        ]);

        $product = new Product();

        $product->name = $request->name;
        $slug = Str::slug($request->slug ?? $request->name);
        $count = Product::where('slug', 'LIKE', "{$slug}%")->count();
        $slug = $count ? "{$slug}-{$count}" : $slug;
        $product->slug = $slug;
        $product->description = $request->description;
        $product->short_description = $request->short_description;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price;
        $product->stock = 0; // Will be calculated from variants
        $product->sku = $request->sku ?? 'sku-' . strtoupper(Str::random(6));
        $product->material = $request->material;
        $product->gender = $request->gender;
        $product->category_id = $request->category_id;
        $product->tags = $request->tags;
        $product->rating = $request->rating;
        $product->weight = $request->weight;
        $product->status = $request->status;
        $product->featured = $request->featured ? 1 : 0;

        // Handle Main Image
        if ($request->hasFile('main_image')) {
            $image = $request->file('main_image');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $thumbnailPath = public_path('uploads/product/thumbnail');
            $fullPath = public_path('uploads/product/full');

            if (!File::exists($thumbnailPath)) {
                File::makeDirectory($thumbnailPath, 0755, true);
            }
            if (!File::exists($fullPath)) {
                File::makeDirectory($fullPath, 0755, true);
            }

            $thumbImage = Image::make($image)
                ->resize(400, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            $thumbImage->save($thumbnailPath . '/' . $imageName);

            $fullImage = Image::make($image)
                ->resize(1360, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            $fullImage->save($fullPath . '/' . $imageName);

            $product->main_image = $imageName;
        }

        // Handle Gallery Images
        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $gallery) {
                $galleryName = uniqid() . '.' . $gallery->getClientOriginalExtension();
                $gallery->move(public_path('uploads/product/gallery'), $galleryName);
                $galleryPaths[] = $galleryName;
            }
            $product->gallery_images = json_encode($galleryPaths);
        }

        // Handle Brand
        if ($request->brand_id) {
            if (is_numeric($request->brand_id)) {
                $product->brand_id = $request->brand_id;
            } else {
                $brand = Brand::firstOrCreate(
                    ['name' => ucfirst(trim($request->brand_id))],
                    ['slug' => Str::slug($request->brand_id)]
                );
                $product->brand_id = $brand->id;
            }
        }

        $product->save();

        // 🎨 Save Product Variants
        if ($request->has('variants')) {
            foreach ($request->variants as $variantData) {
                // Skip empty variants
                if (empty($variantData['size']) && empty($variantData['color']) && empty($variantData['dimensions'])) {
                    continue;
                }

                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $variantData['size'] ?? null,
                    'color' => $variantData['color'] ?? null,
                    'dimensions' => $variantData['dimensions'] ?? null,
                    'stock' => $variantData['stock'] ?? 0,
                    'price' => $variantData['price'] ?? null,
                    'sku' => $variantData['sku'] ?? null,
                ]);
            }
        }

        return redirect('admin/product')->with('success', 'Product with Variants Saved Successfully!');
    }

    public function edit($id)
    {
        $data['product'] = Product::with('variants')->findOrFail($id);
        $data['categories'] = Category::all();
        $data['brands'] = Brand::all();

        return view('admin.product.edit', $data);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'variants.*.stock' => 'required|integer|min:0',
        ]);

        $product = Product::findOrFail($id);

        $product->name = $request->name;
        $product->slug = Str::slug($request->slug ?? $request->name);
        $product->description = $request->description;
        $product->short_description = $request->short_description;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price;
        $product->sku = $request->sku ?? 'sku-' . strtoupper(Str::random(6));
        $product->material = $request->material;
        $product->gender = $request->gender;
        $product->category_id = $request->category_id;
        $product->rating = $request->rating;
        $product->tags = $request->tags;
        $product->weight = $request->weight;
        $product->status = $request->status;
        $product->featured = $request->featured ? 1 : 0;

        // Handle Main Image Update
        if ($request->hasFile('main_image')) {
            $image = $request->file('main_image');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $thumbnailPath = public_path('uploads/product/thumbnail');
            $fullPath = public_path('uploads/product/full');

            if (!File::exists($thumbnailPath)) {
                File::makeDirectory($thumbnailPath, 0755, true);
            }
            if (!File::exists($fullPath)) {
                File::makeDirectory($fullPath, 0755, true);
            }

            if ($product->main_image) {
                $oldThumb = $thumbnailPath . '/' . $product->main_image;
                $oldFull = $fullPath . '/' . $product->main_image;
                if (File::exists($oldThumb)) File::delete($oldThumb);
                if (File::exists($oldFull)) File::delete($oldFull);
            }

            $thumbImage = Image::make($image)
                ->resize(400, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            $thumbImage->save($thumbnailPath . '/' . $imageName);

            $fullImage = Image::make($image)
                ->resize(1360, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            $fullImage->save($fullPath . '/' . $imageName);

            $product->main_image = $imageName;
        }

        // Handle Gallery Images Update
        if ($request->hasFile('gallery_images')) {
            $newGallery = [];

            if ($request->keep_gallery_images) {
                $newGallery = $request->keep_gallery_images;
            }

            foreach ($request->file('gallery_images') as $gallery) {
                $galleryName = uniqid() . '.' . $gallery->getClientOriginalExtension();
                $gallery->move(public_path('uploads/product/gallery'), $galleryName);
                $newGallery[] = $galleryName;
            }

            $product->gallery_images = json_encode($newGallery);
        } else {
            if ($request->keep_gallery_images) {
                $product->gallery_images = json_encode($request->keep_gallery_images);
            } else {
                $product->gallery_images = null;
            }
        }

        // Handle Brand Update
        if ($request->brand_id) {
            if (is_numeric($request->brand_id)) {
                $product->brand_id = $request->brand_id;
            } else {
                $brand = Brand::firstOrCreate(
                    ['name' => ucfirst(trim($request->brand_id))]
                );
                $product->brand_id = $brand->id;
            }
        }

        $product->save();

        // 🎨 Update Product Variants
        // Delete old variants and create new ones
        ProductVariant::where('product_id', $product->id)->delete();

        if ($request->has('variants')) {
            foreach ($request->variants as $variantData) {
                if (empty($variantData['size']) && empty($variantData['color']) && empty($variantData['dimensions'])) {
                    continue;
                }

                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $variantData['size'] ?? null,
                    'color' => $variantData['color'] ?? null,
                    'dimensions' => $variantData['dimensions'] ?? null,
                    'stock' => $variantData['stock'] ?? 0,
                    'price' => $variantData['price'] ?? null,
                    'sku' => $variantData['sku'] ?? null,
                ]);
            }
        }

        return redirect('admin/product')->with('success', 'Product Updated Successfully!');
    }

    public function destroy($id)
    {
       $product = Product::where('id', $id)->first();

        if ($product->main_image) {
            $thumbPath = public_path('uploads/product/thumbnail/' . $product->main_image);
            $fullPath = public_path('uploads/product/full/' . $product->main_image);

            if (File::exists($thumbPath)) {
                File::delete($thumbPath);
            }
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        if ($product->gallery_images) {
            $galleryImages = json_decode($product->gallery_images, true);
            if (is_array($galleryImages)) {
                foreach ($galleryImages as $image) {
                    $galleryPath = public_path('uploads/product/gallery/' . $image);
                    if (File::exists($galleryPath)) {
                        File::delete($galleryPath);
                    }
                }
            }
        }

        // Delete variants (cascade should handle this if set in migration)
        ProductVariant::where('product_id', $product->id)->delete();

        $product->delete();

        $output = array('status' => 'success', 'message' => 'Data successfully deleted');
        return response($output);
    }
}