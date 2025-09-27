<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Homecontroller extends Controller
{
    //
       public function homepage()
{

    return view('pages.home');
}

  public function aboutpage()
    {
        return view('pages.about');
    }


    public function portfoliopage()
{
    return view('pages.portfolio');
}


    public function servicepage()
{
    return view('pages.service');
}
    public function contactpage()
    {
        return view('pages.contact');
    }
}
