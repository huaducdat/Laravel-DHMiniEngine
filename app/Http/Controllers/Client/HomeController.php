<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Config;

class HomeController extends Controller
{
    public function index()
    {
        $appName = Config::get('engine.app_name');
        $version = Config::get('engine.version');
        return view('client.home', compact('appName', 'version'));
    }
}
