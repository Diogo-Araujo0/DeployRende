<?php

return [
    'path' => 'admin', // URL base do painel
    'middleware' => ['web'], // Middleware base (iremos adicionar o do token depois)
    'auth' => [
        'guard' => null, // Sem guard padrão, pois vamos usar token fixo
    ],
    // Outras configs podem ser adicionadas conforme necessário
]; 