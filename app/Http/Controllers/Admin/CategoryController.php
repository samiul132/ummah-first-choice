<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use File;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index(Request $request){
        
         if ($request->ajax()) {
                $data = Category::get();
                
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('image', function($row){
                        $img = $row->image ? asset('uploads/category/thumbnail/'.$row->image) : asset('uploads/category/thumbnail/no-image.jpg');
                        return '<img src="'.$img.'" width="50">';
                    })
                    ->addColumn('action', function($row){

                        $btn = '
                        <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupVerticalDrop2" type="button" class="btn btn-primary dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action <i class="mdi mdi-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop2">
                                    <a class="dropdown-item" href="'.url('admin/category/'.$row->id.'/edit').'">Edit</a>
                                    <a class="dropdown-item delete-row" href="'.url('admin/category/'.$row->id).'">Delete</a>
                                </div>
                                </div>
                            </div>';
       
                            return $btn;
                    })
                    ->rawColumns(['image', 'action', 'description',])
                    ->addColumn('description', function($row){
                        $fullText = strip_tags($row->description); 
                        $shortText = \Str::words($fullText, 3, '...'); 
                        return '<span title="'.e($fullText).'">'.$shortText.'</span>';
                    })
                    ->make(true);
            }

        return view('admin.category.index');
    }

    
    public function create (){

        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'category_name' => 'required'
        ]);

        $category = new Category;
        $category->category_name = $request->category_name;
        $category->description = $request->description;
        $category->slug = $request->slug;

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $thumbnailPath = public_path('uploads/category/thumbnail');
            $fullPath = public_path('uploads/category/full');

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

            $category->image = $imageName;
        }

        $category->save();

        return redirect('admin/category')
            ->with('success', 'Successfully Save!');

    }

    public function edit ($id){
        $data['category'] = Category::where('id', $id)->first();

        //dd('[' . $data['category']->status . ']');
        
        return view('admin.category.edit', $data);
    }

    public function update(Request $request, $id)
    {
        //dd($request->all());
        $request->validate([
            'category_name' => 'required'
        ]);

        $category = Category::where('id', $id)->first();
        $category->category_name = $request->category_name;
        $category->description = $request->description;
        $category->slug = $request->slug;

        if ($request->hasFile('image')) {

            if (!empty($category->image)) {
                $thumbImagePath = public_path('uploads/category/thumbnail/' . $category->image);
                $fullImagePath = public_path('uploads/category/full/' . $category->image);
                if (File::exists($thumbImagePath)) {
                    File::delete($thumbImagePath);
                }

                if (File::exists($fullImagePath)) {
                    File::delete($fullImagePath);
                }
            }

            $image = $request->file('image');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $thumbnailPath = public_path('uploads/category/thumbnail');
            $fullPath = public_path('uploads/category/full');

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

            $category->image = $imageName;
        }

        $category->save();

        return redirect('admin/category')
        ->with('success','Successfully Updated!');
        
    }
    public function destroy(Request $request, $id)
    {

        $category = Category::where('id', $id)->first();

        $fullImagePath = public_path('uploads/category/full/' . $category->image);
        $thumbImagePath = public_path('uploads/category/thumbnail/' . $category->image);

        if (File::exists($fullImagePath)) {
        File::delete($fullImagePath);
        }

        if (File::exists($thumbImagePath)) {
            File::delete($thumbImagePath);
        }

        $category->delete();

        $output = array('status' => 'success', 'message' => 'Data successfully deleted');
        return response($output);
    }
}
