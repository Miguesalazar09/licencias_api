<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/CategoryController.php';
require_once __DIR__ . '/../src/QuestionController.php';

use Slim\Factory\AppFactory;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

// Crear la aplicación Slim
$app = AppFactory::create();

// Configurar middleware de error
$errorMiddleware = $app->addErrorMiddleware(true, true, true);

// Configurar CORS
$app->add(function ($request, $handler) {
    $response = $handler->handle($request);
    return $response
            ->withHeader('Access-Control-Allow-Origin', '*')
            ->withHeader('Access-Control-Allow-Headers', 'X-Requested-With, Content-Type, Accept, Origin, Authorization')
            ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, PATCH, OPTIONS');
});

// Función para cargar datos JSON
function loadJsonData($filename) {
    $path = __DIR__ . '/../data/' . $filename;
    if (!file_exists($path)) {
        return null;
    }
    $json = file_get_contents($path);
    return json_decode($json, true);
}

// Endpoint: Obtener categorías de licencias de conducir
$categoryController = new CategoryController();
$app->get('/api/categories', [$categoryController, 'getAll']);

// Endpoint: Obtener 40 preguntas aleatorias
$questionController = new QuestionController();
$app->get('/api/questions', [$questionController, 'getQuestions']);

// Endpoint: Información de la API
$app->get('/api/info', function (Request $request, Response $response, $args) {
    $response->getBody()->write(json_encode([
        'api' => 'Licencias API',
        'version' => '1.0.0',
        'endpoints' => [
            'GET /api/info' => 'Información de la API',
            'GET /api/categories' => 'Obtener todas las categorías de licencias',
            'GET /api/questions' => 'Obtener 40 preguntas aleatorias'
        ]
    ]));
    
    return $response->withHeader('Content-Type', 'application/json');
});

// Manejar solicitudes OPTIONS para CORS
$app->options('/{routes:.+}', function ($request, $response, $args) {
    return $response;
});

// Ejecutar la aplicación
$app->run();
