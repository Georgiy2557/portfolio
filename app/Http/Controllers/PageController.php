<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        $page_title = 'Домашня';
        return view('pages.home', ['page_title' => $page_title]);
    }

    public function about() {
        $page_title = 'Про мене';
        return view('pages.about', ['page_title' => $page_title]);
    }

    public function portfolio() {
        $page_title = 'Портфоліо';
        return view('pages.portfolio', ['page_title' => $page_title]);
    }

    public function contact() {
        $page_title = 'Контакти';
        return view('pages.contact', ['page_title' => $page_title]);
    }

    public function services() {
        $page_title = 'Послуги';
        return view('pages.services', ['page_title' => $page_title]);
    }
}