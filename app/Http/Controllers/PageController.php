<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function faq() {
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

    public function notionSql() {
    return view ('notionsql');
    }

    
    public function notionEloquent() {
    return view ('notionseloquent');
    }

    public function forms() {
    return view ('formulaire');
    }
}