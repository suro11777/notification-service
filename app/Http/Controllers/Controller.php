<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(version: '1.0', title: 'API Documentation')]
#[OA\Server(url: '/api')]
#[OA\SecurityScheme(securityScheme: 'Sanctum', type: 'http', scheme: 'bearer')]
#[OA\Tag(name: 'Brand')]
abstract class Controller
{
    //
}
