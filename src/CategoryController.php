<?php

class CategoryController {
    private $dataFile = __DIR__ . '/../data/categories.json';

    public function getAll($request, $response, $args) {
        if (!file_exists($this->dataFile)) {
            $response->getBody()->write(json_encode([
                'error' => 'No se pudieron cargar las categorías',
                'status' => 500
            ]));
            return $response->withStatus(500)->withHeader('Content-Type', 'application/json');
        }
        $json = file_get_contents($this->dataFile);
        $categorias = json_decode($json, true);
        $response->getBody()->write(json_encode([
            'status' => 'success',
            'data' => $categorias,
            'total' => count($categorias)
        ]));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
