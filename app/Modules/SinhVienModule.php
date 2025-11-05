<?php 
namespace App\Modules;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

class SinhVienModule{
    public function getInfo(){
        return Cache::remember('sinhvien_info', Config::get('engine.cache_ttl'), function(){
            return [
                'hoten'=>'Nguyen Van B',
                'masv' =>"SV12345",
                'lop' => 'CNTT1',
                'nganh' => 'Cong nghe thong tin',
                'namhoc' => 2025,
            ];
        });
    }
}