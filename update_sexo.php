<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\AlbumSuspeito;

AlbumSuspeito::whereNull('sexo')->update(['sexo' => 'MASCULINO']);
echo "Registros atualizados!\n";
