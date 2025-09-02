<?php

namespace App\Http\Controllers;

use App\Models\orders;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;

class ridercontroller extends Controller
{
    public function pendingorders()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '1') {
                $order = orders::where('approvedRider', Auth::User()->email)->get();
                $order = orders::where('status',  'pending')->get();

                return view('/rider.pendingorders', compact('order'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function declineOrder()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '1') {
                $orders = orders::where('approvedRider', Auth::User()->email)->get();
                $order = orders::where('status', 'decline')->get();
                return view('/rider.declineOrder', compact('order'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function succeedOrder()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '1') {
                $orders = orders::where('approvedRider', Auth::User()->email)->get();
                $order = orders::where('status', 'success')->get();
                return view('/rider.succeedOrder', compact('order'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function processOrder()
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '1') {
                $order = orders::where('approvedRider', Auth::User()->email)->get();
                $order = orders::where('status',  'process')->get();
                return view('/rider.processOrder', compact('order'));
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function app_req($id)
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '1') {
                $order_req = orders::find($id);
                $order_req->status = 'process';
                $order_req->approvedRider = Auth::User()->email;
                $order_req->save();
                return redirect()->back();
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }

    public function dec_req($id)
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '1') {
                $order_req = orders::find($id);
                $order_req->status = 'decline';
                $order_req->approvedRider = Auth::User()->email;
                $order_req->save();
                return redirect()->back();
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }
    public function success($id)
    {
        if (Auth::id()) {
            if (Auth::User()->usertype == '1') {
                $order_req = orders::find($id);
                $order_req->status = 'success';
                $order_req->save();
                return redirect()->back();
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back();
        }
    }
}
