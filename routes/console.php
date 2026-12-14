<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('nicolysofia:info', function () {
    $this->info('Distribuidora Nicol y Sofia: backend de pedidos e inventario listo.');
})->purpose('Muestra información del proyecto');
