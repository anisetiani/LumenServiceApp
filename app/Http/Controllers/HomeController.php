<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        return response()->json([
            'service_name' => 'PHP Service App',
            'status'       => 'Running'
        ]);
    }
}