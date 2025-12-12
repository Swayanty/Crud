<?php

namespace App\Http\Controllers\Middleware;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function school(){
        return view('school');
    }
        public function addschool(){
        return view('addschool');
    }
}
