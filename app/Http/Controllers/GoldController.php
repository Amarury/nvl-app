<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Data;
use Illuminate\Support\Facades\Hash;

class GoldController extends Controller
{

  

    public function login(Request $request){
         $request->validate([
            'email' => 'required|string|max:100',
            'password' => 'required|string|min:8'
        ]);

        $User = Data::where('email', $request->email)->first();

        if ($User && Hash::check($request->password,$User->password)){
            session(['id' => $User->id, 'username'=> $User->username]);
            return redirect('/pj')->with('succes','Login berhasil');
        }
        return back()->with('error','Email atau password salah');
    }
}
