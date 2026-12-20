<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use Auth;

class HomeController extends Controller
{
    public function home()
    {
        // DB::table('users')->insert([
        //     'name' => 'Admin',
        //     'email' => 'admin@gmail.com',
        //     'email_verified_at' => now(),
        //     'password' => bcrypt('Admin@123'),
        //     'profile_image' => '',
        //     'remember_token' => '',
        //     'created_at' => now(),
        //     'updated_at' => now(),
        // ]);
        $products = [];
        return view('home', compact('products'));
    }
    public function login()
    {
        return view('login');
    }
    public function loginpost(Request $req)
    {
        $email = $req['email'];
        $password = $req['password'];

        //DB::table('users')->where('email', $email)->where('password', $password)->get();

        $status = Auth::attempt([
            'email' => $email,
            'password' => $password
        ]);

        if($status)
        {
            return redirect()->to('/dashboard');
        }
        else
        {
            return 'Not authenticated';
        }
    }
    public function logout(Request $req)
    {
        Auth::logout();
        $req->session()->invalidate();        
        $req->session()->regenerateToken();
        return redirect('/'); 
    }

    public function dashboard()
    {
        return view('dashboard');
    }
    public function homePage()
    {
        return view('homePage');
    }
    public function Layout()
    {
        return view('shared._Layout');
    }
    
   
}