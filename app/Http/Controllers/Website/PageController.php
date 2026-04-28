<?php
namespace App\Http\Controllers\Website;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class PageController extends Controller
{
    public function Mounjaro()
    {
        return view('frontend.pages.Mounjaro-20');
    }
       public function Wegovy()
    {
        return view('frontend.pages.Wegovy');
    }
    public function WhatToChoose()
    {
        return view('frontend.pages.What to Choose');
    }
     public function review()
    {
        return view('frontend.pages.review');
    }
}