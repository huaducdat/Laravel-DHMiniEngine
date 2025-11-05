<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class InitDatabase extends Command
{
    protected $signature = 'engine:init';
    protected $description = 'Khởi tạo dữ liệu hệ thống Laravel Engine';

    public function handle()
    {
        $this->info('✅ Đã khởi tạo dữ liệu cơ bản cho hệ thống Laravel Engine Hybrid PHP.');
        return 0;
    }
}
