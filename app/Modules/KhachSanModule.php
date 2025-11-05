<?php

namespace App\Modules;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

class KhachSanModule
{
    public function getInfo()
    {
        return Cache::remember('khachsan_info', Config::get('engine.cache_ttl'), function () {
            return [
                'ten' => 'Khách sạn Ánh Dương',
                'diachi' => '123 Trần Phú, TP. Đà Nẵng',
                'sosao' => 4,
                'gia' => '1.200.000 VNĐ / đêm',
                'mota' => 'Khách sạn nằm gần biển, có hồ bơi và nhà hàng sang trọng.',
            ];
        });
    }
}
