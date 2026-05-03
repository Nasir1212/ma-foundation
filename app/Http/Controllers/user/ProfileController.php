<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        // লগইন করা ইউজারের ডাটা সংগ্রহ করা
        $user = Auth::user(); 
        
        return view('pages.user.profile', compact('user'));
    }
}
