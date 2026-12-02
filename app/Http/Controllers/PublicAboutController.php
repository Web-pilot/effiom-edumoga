<?php

namespace App\Http\Controllers;

class PublicAboutController extends Controller
{
    public function index()
    {
        return view('public.about');
    }
}