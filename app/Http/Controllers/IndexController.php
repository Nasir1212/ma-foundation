<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Newsletter;
use App\Models\DonationPurpose;
class IndexController extends Controller
{
   public function index(){
       $purposes = DonationPurpose::latest()->get();
       return view('pages.index',compact('purposes'));
   }
   
}
