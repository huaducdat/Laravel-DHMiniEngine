<?php

namespace App\Modules;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

class HocModule
{
    public function getName()
    {
        return Cache::remember('hoc_name', Config::get('engine.cache_ttl'), function () {
            return "Nguyễn Văn A";
        });
    }
}
