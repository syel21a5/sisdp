<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\AlbumSuspeito;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

echo "Iniciando download de imagens fictícias...\n";

// Criar pasta se não existir
$path = public_path('storage/album_suspeitos');
if (!file_exists($path)) {
    mkdir($path, 0755, true);
}

$caracteristicas = [
    [
        'nome' => 'Fictício 1 (Branco/Careca)',
        'cor_pele' => 'BRANCO',
        'cabelo' => 'CARECA/CALVO'
    ],
    [
        'nome' => 'Fictício 2 (Pardo/Curto)',
        'cor_pele' => 'PARDO',
        'cabelo' => 'ONDULADO'
    ],
    [
        'nome' => 'Fictício 3 (Negro/Crespo)',
        'cor_pele' => 'NEGRO',
        'cabelo' => 'CRESPO'
    ],
    [
        'nome' => 'Fictício 4 (Indígena/Liso)',
        'cor_pele' => 'INDIGENA',
        'cabelo' => 'LISO'
    ]
];

foreach ($caracteristicas as $i => $carac) {
    echo "Baixando imagem {$i}...\n";
    
    // API de avatares aleatórios
    $url = "https://xsgames.co/randomusers/avatar.php?g=male";
    $imageContent = @file_get_contents($url);
    
    if ($imageContent) {
        $filename = uniqid('suspeito_ficticio_') . '.jpg';
        $fullPath = $path . '/' . $filename;
        file_put_contents($fullPath, $imageContent);
        
        AlbumSuspeito::create([
            'nome' => $carac['nome'],
            'alcunha' => 'Teste ' . ($i + 1),
            'cor_pele' => $carac['cor_pele'],
            'cabelo' => $carac['cabelo'],
            'caminho_foto' => 'album_suspeitos/' . $filename,
            'observacoes' => 'Imagem gerada para testes.'
        ]);
        
        echo "✅ Salvo: {$filename}\n";
    } else {
        echo "❌ Falha ao baixar a imagem {$i}\n";
    }
    
    sleep(1);
}

echo "Finalizado! As imagens já devem aparecer no álbum.\n";
