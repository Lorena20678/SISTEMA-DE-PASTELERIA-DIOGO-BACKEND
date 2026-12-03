<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomizationOptionController;
use App\Http\Controllers\AiGenerationController;
use App\Http\Controllers\Api\CakeDesignController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReclamoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// RUTAS PÚBLICAS
// ==========================================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Lectura pública de productos y opciones de personalización
Route::get('products', [ProductController::class, 'index']);
Route::get('products/{product}', [ProductController::class, 'show']);
Route::get('customization-options', [CustomizationOptionController::class, 'index']);

// Ruta pública para enviar reclamos (Libro de Reclamaciones)
Route::post('/reclamaciones', [ReclamoController::class, 'store']);

// RUTA PÚBLICA PARA GENERAR IMÁGENES CON LA IA DE GEMINI
Route::post('/ai-generations/generate', [AiGenerationController::class, 'generateImage']);

// RUTAS PÚBLICAS PARA BUSCADOR DE GUÍA, EXTRACCIÓN PREVIA DE PROMPT, HISTORIAL Y GENERACIÓN DE TORTAS CON IA
Route::get('/cakes/search-images', [CakeDesignController::class, 'searchImages']);
Route::post('/cakes/extract-guide-prompt', [CakeDesignController::class, 'extractGuidePrompt']);
Route::post('/cakes/generate', [CakeDesignController::class, 'generate']);
Route::get('/cakes/history', [CakeDesignController::class, 'history']);
Route::get('/cakes/community', [CakeDesignController::class, 'community']);
Route::get('/cakes', [CakeDesignController::class, 'index']);
Route::post('/cakes', [CakeDesignController::class, 'store']);
Route::post('/cakes/{cakeDesign}/reuse', [CakeDesignController::class, 'registerReuse']);

// ==========================================
// RUTAS PROTEGIDAS (Requieren Token Sanctum)
// ==========================================
Route::middleware('auth:sanctum')->group(function () {
    // Perfil del usuario conectado
    Route::get('/user/profile', [AuthController::class, 'perfil']);
    Route::put('/user/profile', [AuthController::class, 'actualizarPerfil']);

    // Gestión de Diseños de IA (Protegidos para asociarlos al usuario autenticado)
    Route::apiResource('ai-generations', AiGenerationController::class);

    // Pedidos (Historial del usuario y creación de órdenes)
    Route::get('/orders/my-orders', [OrderController::class, 'misPedidos']);
    Route::apiResource('orders', OrderController::class);
});