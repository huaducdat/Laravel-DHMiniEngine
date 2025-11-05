<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Modules\KhachSanModule;
use Illuminate\Support\Facades\Config;

class KhachSanController extends Controller
{
    public function index()
    {
        $module = new KhachSanModule();
        $data = $module->getInfo();
        $appName = Config::get('engine.app_name');

        return view('client.khachsan', array_merge($data, compact('appName')));
    }
}
