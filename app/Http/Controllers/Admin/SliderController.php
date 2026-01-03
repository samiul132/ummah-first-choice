<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use File;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class SliderController extends Controller
{
    public function index(Request $request){
        
         if ($request->ajax()) {
                $data = Slider::get();
                
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('image', function($row){
                        $img = $row->image ? asset('uploads/slider/thumbnail/'.$row->image) : asset('uploads/slider/thumbnail/no-image.jpg');
                        return '<img src="'.$img.'" width="50">';
                    })
                    ->addColumn('action', function($row){

                        $btn = '
                        <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupVerticalDrop2" type="button" class="btn btn-primary dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action <i class="mdi mdi-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop2">
                                    <a class="dropdown-item" href="'.url('admin/slider/'.$row->id.'/edit').'">Edit</a>
                                    <a class="dropdown-item delete-row" href="'.url('admin/slider/'.$row->id).'">Delete</a>
                                </div>
                                </div>
                            </div>';
       
                            return $btn;
                    })
                    ->rawColumns(['image', 'action', 'sub_title',])
                    ->addColumn('sub_title', function($row){
                        $fullText = strip_tags($row->sub_title); 
                        $shortText = \Str::words($fullText, 3, '...'); 
                        return '<span title="'.e($fullText).'">'.$shortText.'</span>';
                    })
                    ->make(true);
            }

        return view('admin.slider.index');
    }

    public function create (){

        return view('admin.slider.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        $slider = new Slider;
        $slider->title = $request->title;
        $slider->sub_title = $request->sub_title;
        $slider->button_text = $request->button_text;
        $slider->button_link = $request->button_link;

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $thumbnailPath = public_path('uploads/slider/thumbnail');
            $fullPath = public_path('uploads/slider/full');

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

            $slider->image = $imageName;
        }

        $slider->save();

     
        return redirect('admin/slider')
            ->with('success', 'Successfully Save!');

    }

    public function edit ($id){
        $data['slider'] = Slider::where('id', $id)->first();

         //dd('[' . $data['slider']->status . ']');
        
        return view('admin.slider.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required'
        ]);

        $slider = Slider::where('id', $id)->first();
        $slider->title = $request->title;
        $slider->sub_title = $request->sub_title;
        $slider->button_text = $request->button_text;
        $slider->button_link = $request->button_link;

        if ($request->hasFile('image')) {

            if (!empty($slider->image)) {
                $thumbImagePath = public_path('uploads/slider/thumbnail/' . $slider->image);
                $fullImagePath = public_path('uploads/slider/full/' . $slider->image);
                if (File::exists($thumbImagePath)) {
                    File::delete($thumbImagePath);
                }

                if (File::exists($fullImagePath)) {
                    File::delete($fullImagePath);
                }
            }

            $image = $request->file('image');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $thumbnailPath = public_path('uploads/slider/thumbnail');
            $fullPath = public_path('uploads/slider/full');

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

            $slider->image = $imageName;
        }

        $slider->save();

        return redirect('admin/slider')
        ->with('success','Successfully Updated!');
        
    } 

    public function destroy(Request $request, $id)
    {

        $slider = Slider::where('id', $id)->first();

        $fullImagePath = public_path('uploads/slider/full/' . $slider->image);
        $thumbImagePath = public_path('uploads/slider/thumbnail/' . $slider->image);

        if (File::exists($fullImagePath)) {
        File::delete($fullImagePath);
        }

        if (File::exists($thumbImagePath)) {
            File::delete($thumbImagePath);
        }
            
        $slider->delete();

        $output = array('status' => 'success', 'message' => 'Data successfully deleted');
        return response($output);
    }
}
