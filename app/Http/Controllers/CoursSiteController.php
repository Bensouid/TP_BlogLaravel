<?php

namespace App\Http\Controllers;

use App\Models\cours;
use Illuminate\Http\Request;

class CoursSiteController extends Controller
{
    public function index(){
        return view("home");
    }
    public function cours(){

        
        $crs = cours::all();
        return view("cours",compact(
           "crs", 
        ));
    }
public function contact(){
    return view("contact");
}

}
