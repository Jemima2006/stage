<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show() {
    return view ('faq');
    }
    public function assistance() {
    return view ('assistance');
    }
    public function privacies() {
    return view ('Privacies');
    }
    public function rgpd() {
    return view ('rgpd');
    }
    public function services() {
    return view ('services');
    }
    
}
