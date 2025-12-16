<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function adminLogin(Request $request){
        $this->validate($request, [
            'email'   => 'required',
            'password' => 'required|min:6'
        ]);

        // Attempt to log the user in
        if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password,'status'=>1], $request->remember)) {
            // if successful, then redirect to their intended location
            return redirect()->intended(route('admin.dashboard'));

        } else {
            // if unsuccessful, then redirect back to the login with the form data
            return redirect()->back()->withInput($request->only('email', 'remember'))->with('message','Password Mismatch Or In Active');
        }
    }

    public function adminLogout(){
        Auth::guard('admin')->logout();
        Auth::guard('web')->logout();
        session()->flush();
        session()->regenerate();
        return redirect()->route('admin')->with('message','Admin Logout Successfully');
    }
}
