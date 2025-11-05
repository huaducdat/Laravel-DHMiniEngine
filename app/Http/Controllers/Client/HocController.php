<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Modules\HocModule;
use Illuminate\Support\Facades\Config;

class HocController extends Controller
{
    public function index()
    {
        $module = new HocModule();
        $name = $module->getName();
        $appName = Config::get('engine.app_name');
        return view('client.hoc', compact('name', 'appName'));
    }
}
