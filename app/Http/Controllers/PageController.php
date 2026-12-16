<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function howItWorks(): View
    {
        return view('pages.how-it-works');
    }

    public function solution(): View
    {
        return view('pages.solution');
    }

    public function caseStudy(): View
    {
        return view('pages.case-study');
    }

    public function benefits(): View
    {
        return view('pages.benefits');
    }

    public function pricing(): View
    {
        return view('pages.pricing');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
