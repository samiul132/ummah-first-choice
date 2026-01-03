<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function index(Request $request){
        
         if ($request->ajax()) {
                $data = User::latest();
                
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){

                        $btn = '
                        <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupVerticalDrop2" type="button" class="btn btn-primary dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action <i class="mdi mdi-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop2">
                                    <a class="dropdown-item" href="'.url('admin/user/'.$row->id.'/edit').'">Edit</a>
                                    <a class="dropdown-item delete-row" href="'.url('admin/user/'.$row->id).'">Delete</a>
                                </div>
                                </div>
                            </div>';
       
                            return $btn;
                    })
                    ->rawColumns(['action',])
                    ->make(true);
            }

        return view('admin.user.index');
    }

    public function create (){

        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        $user->save();

        return redirect('admin/user')
            ->with('success', 'Successfully Save!');

    }

    public function edit ($id){
        $data['user'] = User::where('id', $id)->first();

        //dd('[' . $data['user']->status . ']');
        
        return view('admin.user.edit', $data);
    }

    public function update(Request $request, $id)
    {
        //dd($request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);
        
        $user = User::where('id', $id)->first();
        $user->name = $request->name;
        $user->email = $request->email;

        // If trying to change password
        if ($request->filled('old_password') || $request->filled('password') || $request->filled('password_confirmation')) {

            // Check if all fields are filled
            if (!$request->filled('old_password') || !$request->filled('password') || !$request->filled('password_confirmation')) {
                return back()->with('warning', 'All password fields are required to change password.');
            }

            // Check current password
            if (!Hash::check($request->old_password, $user->password)) {
                return back()->with('warning', 'Current password is incorrect.');
            }

            // Check new password ≠ old password
            if ($request->old_password === $request->password) {
                return back()->with('warning', 'New password must be different from current password.');
            }

            // Check new password = confirm password
            if ($request->password !== $request->password_confirmation) {
                return back()->with('warning', 'New password and confirm password do not match.');
            }

            // All checks passed ➜ update password
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('admin/user')->with('success', 'User updated successfully.');
    }


    public function destroy(Request $request, $id)
    {

        $user = User::where('id', $id)->first();

        $user->delete();

        $output = array('status' => 'success', 'message' => 'Data successfully deleted');
        return response($output);
    }
}
