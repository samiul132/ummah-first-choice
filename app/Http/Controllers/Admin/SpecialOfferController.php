<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SpecialOffer;
use File;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class SpecialOfferController extends Controller
{
    public function index(Request $request){
        
         if ($request->ajax()) {
                $data = SpecialOffer::get();
                
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('image', function($row){
                        $img = $row->image ? asset('uploads/special-offer/thumbnail/'.$row->image) : asset('uploads/special-offer/thumbnail/no-image.jpg');
                        return '<img src="'.$img.'" width="50">';
                    })
                    ->addColumn('action', function($row){

                        $btn = '
                        <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupVerticalDrop2" type="button" class="btn btn-primary dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action <i class="mdi mdi-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop2">
                                    <a class="dropdown-item" href="'.url('admin/special-offer/'.$row->id.'/edit').'">Edit</a>
                                    <a class="dropdown-item delete-row" href="'.url('admin/special-offer/'.$row->id).'">Delete</a>
                                </div>
                                </div>
                            </div>';
       
                            return $btn;
                    })
                    ->rawColumns(['image', 'action', 'title',])
                    ->addColumn('title', function($row){
                        $fullText = strip_tags($row->title); 
                        $shortText = \Str::words($fullText, 3, '...'); 
                        return '<span title="'.e($fullText).'">'.$shortText.'</span>';
                    })
                    ->make(true);
            }

        return view('admin.special-offer.index');
    }

    public function create (){

        return view('admin.special-offer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'offer_text' => 'required'
        ]);

        $offer = new SpecialOffer;
        $offer->offer_text = $request->offer_text;
        $offer->sub_title = $request->sub_title;
        $offer->sub_title = $request->sub_title;
        $offer->button_text = $request->button_text;
        $offer->button_link = $request->button_link;
        $offer->status = $request->status;

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $thumbnailPath = public_path('uploads/special-offer/thumbnail');
            $fullPath = public_path('uploads/special-offer/full');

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

            $offer->image = $imageName;
        }

        $offer->save();

     
        return redirect('admin/special-offer')
            ->with('success', 'Successfully Save!');

    }

    public function edit ($id){
        $data['special_offer'] = SpecialOffer::where('id', $id)->first();

         //dd('[' . $data['special_offer']->status . ']');
        
        return view('admin.special-offer.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'offer_text' => 'required'
        ]);

        $special_offer = SpecialOffer::where('id', $id)->first();
        $special_offer->offer_text = $request->offer_text;
        $special_offer->sub_title = $request->sub_title;
        $special_offer->button_text = $request->button_text;
        $special_offer->button_link = $request->button_link;
        $special_offer->status = $request->status;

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

        $special_offer->save();

        return redirect('admin/special-offer')
        ->with('success','Successfully Updated!');
        
    } 

    public function destroy(Request $request, $id)
    {

        $special_offer = SpecialOffer::where('id', $id)->first();

        $fullImagePath = public_path('uploads/special-offer/full/' . $special_offer->image);
        $thumbImagePath = public_path('uploads/special-offer/thumbnail/' . $special_offer->image);

        if (File::exists($fullImagePath)) {
        File::delete($fullImagePath);
        }

        if (File::exists($thumbImagePath)) {
            File::delete($thumbImagePath);
        }
            
        $special_offer->delete();

        $output = array('status' => 'success', 'message' => 'Data successfully deleted');
        return response($output);
    }
}
