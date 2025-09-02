<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\orders;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class usercontroller extends Controller

{
    public function request_order(Request $request)
    {
        $order = new orders();
        $order->s_name = $request->s_name;
        $order->s_email = Auth::User()->email;
        $order->parcel_weight = $request->parcel_weight;
        $order->current_address = $request->current_address;
        $order->sending_address = $request->sending_address;
        $order->save();
        return redirect()->back();
    }
}
