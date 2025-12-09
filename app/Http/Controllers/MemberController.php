<?php

namespace App\Http\Controllers;

use App\Models\member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function store(Request $request ){
        $data=$request->validate([
            'nom'=>'required|string|max:255',
            'prenom'=>'required|string|max:255',
            'email'=>'required|email|unique:members,email|max:30',
            'password'=>'required',
            'isAdmin'=>'boolean',
        ]);
        $data['password']=bcrypt($data['password']);
        $member=member::create($data);
       return  redirect('/dashboard');
    }

    public function verify(Request $request){
        
    }
}
