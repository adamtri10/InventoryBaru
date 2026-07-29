<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inventory:service', function () {
    $this->info(config('app.service_name'));
})->purpose('Menampilkan nama service inventory yang sedang berjalan');
