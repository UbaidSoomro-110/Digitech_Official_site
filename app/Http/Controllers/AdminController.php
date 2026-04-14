<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function Dashboard()
    {
       $gallerys = Gallery::paginate(10); 
    return view('admin.dashboard', compact('gallerys'));
    }
    public function Login()
    {
        if(Auth::user())
        {
            $route = $this->redirectDash();
            return redirect($route);
        }
        return view('login');
    }

    Public function LoginForm(Request $request)
    {
        $credentials = $request->only('email','password');

        $validator = Validator::make($credentials,
        [
            'email' => 'required|email',
            'password' => 'min:8'
        ]);

        if ($validator->fails())
        {
           return redirect()->back()->withErrors($validator)->withInput();
        }

       $user = User::where('email',$credentials['email'])->first();

       if(!$user)
       {
        return redirect()->back()->with('error','Email Not Found')->withInput();
       }
       if(!Hash::check($credentials['password'],$user->password))
       {
        return redirect()->back()->with('Incorrect password')->withInput();
       };
       Auth::login($user);

       $route = $this->redirectDash();
       return redirect($route)->with('success', 'Successfully Logged in');
    }
    public function redirectDash()
    {
        $redirect = '';
        if(Auth::user() && Auth::user()->role == 1)
        {
            $redirect = '/admin/dashboard';
        }
        else
        {
            $redirect = 'welcome';
        }
        return $redirect;
    }

    public function Logout(Request $request)
    {
        $request->session()->flush();
        Auth::logout();
        return redirect('/');
    }
}