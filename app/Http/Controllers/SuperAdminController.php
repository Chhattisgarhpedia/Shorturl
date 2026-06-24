<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;

class SuperAdminController extends Controller
{
    public function urls()
    {
        $urls = ShortUrl::latest()->get();

        return view('superadmin.urls', compact('urls'));
    }
}
