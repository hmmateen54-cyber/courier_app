<?php

namespace App\Http\Controllers;

use App\Models\User;

use App\Models\orders;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function add_riders()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                return view('admin.add_riders');
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }
    public function all_riders()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $riders = User::where('usertype', '1')->get();
                return view('admin.all_riders', compact('riders'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }
    public function all_users()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $users = User::all();
                return view('admin.all_users', compact('users'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }
    public function edit_rider($id)
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $edit = User::find($id);
                return view('admin.edit_rider', compact('edit'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function delete_rider($id)
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $rider = User::find($id)->delete();
                return redirect()->back();
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function upload_rider(Request $request)
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $rider = new User();
                $image = $request->image;
                $imagename = time() . '.' . $image->getClientOriginalExtension();
                $request->image->move('riderimage', $imagename);
                $rider->image = $imagename;
                $rider->name = $request->name;
                $rider->email = $request->email;
                $rider->phone = $request->phone;
                $rider->address = $request->address;
                $rider->password = bcrypt('welcom3');
                $rider->usertype = '1';
                $rider->save();
                return redirect()->back();
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function update_rider(Request $request, $id)
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $e_rider = User::find($id);
                $image = $request->image;
                $imagename = time() . '.' . $image->getClientOriginalExtension();
                $request->image->move('riderimage', $imagename);
                $e_rider->image = $imagename;

                $e_rider->name = $request->name;
                $e_rider->phone = $request->phone;
                $e_rider->address = $request->address;
                $e_rider->save();
                return redirect('all_users');
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }
    public function pending_order()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $pending = orders::where('status', 'pending')->get();
                return view('admin.pending_order', compact('pending'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }
    public function process_order()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $process = orders::where('status', 'process')->get();
                return view('admin.proccess_order', compact('process'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }
    public function decline_order()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $decline = orders::where('status', 'decline')->get();
                return view('admin.decline_order', compact('decline'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }
    public function success_order()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '2') {
                $success = orders::where('status', 'success')->get();
                return view('admin.success_order', compact('success'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }
}
