<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Modules\SinhVienModule;
use Illuminate\Support\Facades\Config;

class SinhVienController extends Controller
{
    public function index()
    {
        $module = new SinhVienModule();
        $data = $module->getInfo();
        $appName = Config::get('engine.app_name');

        return view('client.sinhvien', array_merge($data, compact('appName')));
    }
}
