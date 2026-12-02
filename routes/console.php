<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inventaris:info', function () {
    $this->info('Aplikasi Inventaris SPNF/SKB Tondano aktif.');
})->purpose('Menampilkan informasi aplikasi inventaris');
