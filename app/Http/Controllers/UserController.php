<?php

namespace App\Http\Controllers;

use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        if(!Gate::allows('isAdmin')){
            abort(401);
        }
        $users = User::withCount(['leave', 'leave as approve_leave_count' => function($query){
            $query->where('is_approved',true);
        }])->paginate(15);

        return view('admin.user.index',compact('users'));
    }

    public function create()
    {
        if(!Gate::allows('isAdmin')){
            abort(401);
        }
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        if(!Gate::allows('isAdmin')){
            abort(401);
        }

        $request->validate([
            'username'  => 'required|string|max:255',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'fname'     => 'required|string|max:255',
            'lname'     => 'required|string|max:255',
            'email'     => 'required|email|max:100|unique:users,email',
            'role'      => 'required|in:admin,employee',
            'password'  => 'required|string|min:8',
            'status'    => 'nullable|in:0,1',
            'phone'     => 'required|digits_between:8,15',
            'address'   => 'required|string|max:255',
            'gender'    => 'required|in:male,female,other',
            'dob'       => 'required|date|before:today',
            'join_date' => 'required|date',
            'job_type'  => 'required|string|max:255',
            'city'      => 'required|string|max:255',
            'age'       => 'required|integer|min:1|max:120',
        ]);

        $user = new User();
        $user->username   = $request->username;
        $user->image      = $this->saveImage($request, '');
        $user->first_name = $request->fname;
        $user->last_name  = $request->lname;
        $user->role       = $request->role;
        $user->email      = $request->email;
        $user->password   = Hash::make($request->password);
        $user->status     = $request->status === null ? 1 : (int) $request->status;
        $user->phone      = $request->phone;
        $user->address    = $request->address;
        $user->gender     = $request->gender;
        $user->dob        = $request->dob;
        $user->join_date  = $request->join_date;
        $user->job_type   = $request->job_type;
        $user->city       = $request->city;
        $user->age        = $request->age;
        $user->save();

        Toastr::success('Employee successfully added!','Success');
        return redirect()->route('user');
    }

    public function edit($id)
    {
        if(!Gate::allows('isAdmin')){
            abort(401);
        }
        $user = User::findOrFail($id);
        return view('admin.user.edit',compact('user'));
    }

    public function update(Request $request, $id)
    {
        if(!Gate::allows('isAdmin')){
            abort(401);
        }

        $request->validate([
            'username'  => 'required|string|max:255',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'fname'     => 'required|string|max:255',
            'lname'     => 'required|string|max:255',
            'email'     => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($id)],
            'role'      => 'required|in:admin,employee',
            'salary'    => 'nullable|integer|min:0',
            'phone'     => 'required|digits_between:8,15',
            'address'   => 'required|string|max:255',
            'gender'    => 'required|in:male,female,other',
            'dob'       => 'required|date|before:today',
            'join_date' => 'required|date',
            'job_type'  => 'required|string|max:255',
            'city'      => 'required|string|max:255',
            'age'       => 'required|integer|min:1|max:120',
        ]);

        $user = User::findOrFail($id);
        $user->username   = $request->username;
        $user->image      = $this->saveImage($request, $user->image);
        $user->first_name = $request->fname;
        $user->last_name  = $request->lname;
        $user->role       = $request->role;
        $user->salary     = $request->salary;
        $user->email      = $request->email;
        $user->phone      = $request->phone;
        $user->address    = $request->address;
        $user->gender     = $request->gender;
        $user->dob        = $request->dob;
        $user->join_date  = $request->join_date;
        $user->job_type   = $request->job_type;
        $user->city       = $request->city;
        $user->age        = $request->age;
        $user->save();

        Toastr::success('Employee successfully updated!','Success');
        return redirect()->route('user');
    }

    public function delete($id)
    {
        if(!Gate::allows('isAdmin')){
            abort(401);
        }
        $user = User::findOrFail($id);
        $user->delete();
        Toastr::error('Employee successfully deleted!','Deleted');
        return redirect()->route('user');
    }

    public function search(Request $request){
        if(!Gate::allows('isAdmin')){
            abort(403);
        }
        $users = User::where('username', 'LIKE', "%{$request->search}%")->paginate();
        return view('admin.user.index', compact('users'));
    }

    /**
     * Save an uploaded image and return its file name,
     * or return $current when no new file was uploaded.
     */
    private function saveImage(Request $request, $current)
    {
        if (!$request->hasFile('image')) {
            return $current;
        }

        $file     = $request->file('image');
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/gallery'), $filename);

        return $filename;
    }
}
