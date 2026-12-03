<?php

use App\Http\Controllers\AiGenerationController;
use App\Http\Controllers\Api\AboutTeamController;
use App\Http\Controllers\Api\CakeDesignController;
use App\Http\Controllers\Api\HistorialTortaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomizationOptionController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReclamoController;
use Illuminate\Support\Facades\Route;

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

// Lectura pública de productos, opciones de personalización e información institucional
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::get('/customization-options', [CustomizationOptionController::class, 'index']);
Route::get('/about-team', [AboutTeamController::class, 'index']);

// Ruta pública para enviar reclamos (Libro de Reclamaciones)
Route::post('/reclamaciones', [ReclamoController::class, 'store']);

// Ruta pública para generar imágenes con IA
Route::post('/ai-generations/generate', [AiGenerationController::class, 'generateImage']);

// Rutas públicas para cotización, extracción previa de prompt y generación de tortas con IA
Route::post('/cakes/quote', [CakeDesignController::class, 'quote']);
Route::post('/cakes/extract-guide-prompt', [CakeDesignController::class, 'extractGuidePrompt']);
Route::post('/cakes/generate', [CakeDesignController::class, 'generate']);
Route::post('/cakes', [CakeDesignController::class, 'store']);

// Rutas públicas para historial de tortas, comunidad y reutilización
Route::get('/cakes/history', [HistorialTortaController::class, 'history']);
Route::get('/cakes/community', [HistorialTortaController::class, 'community']);
Route::get('/cakes', [HistorialTortaController::class, 'index']);
Route::post('/cakes/{cakeDesign}/reuse', [HistorialTortaController::class, 'registerReuse']);

// ==========================================
// RUTAS PROTEGIDAS (Requieren Token Sanctum)
// ==========================================
Route::middleware('auth:sanctum')->group(function () {
    // Perfil y sesión del usuario conectado
    Route::get('/user/profile', [AuthController::class, 'perfil']);
    Route::put('/user/profile', [AuthController::class, 'actualizarPerfil']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Gestión de Diseños de IA (protegidos para asociarlos al usuario autenticado)
    Route::apiResource('ai-generations', AiGenerationController::class);

    // Pedidos (historial del usuario y creación de órdenes)
    Route::get('/orders/my-orders', [OrderController::class, 'misPedidos']);
    Route::apiResource('orders', OrderController::class);
});