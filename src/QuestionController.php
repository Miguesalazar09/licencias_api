<?php

class QuestionController {
    private $categoriesFile = __DIR__ . '/../data/categories.json';
    private $categoryFiles = [
        1 => __DIR__ . '/../data/questions_a.json',
        2 => __DIR__ . '/../data/questions_b.json',
        3 => __DIR__ . '/../data/questions_c.json',
        // Solo agregas aquí nuevas categorías
    ];
    
    /**
     * getQuestions
     *
     * @param  mixed $request
     * @param  mixed $response
     * @param  mixed $args
     * @return void
     */
    public function getQuestions($request, $response, $args)
    {
        try {
            $queryParams = $request->getQueryParams();
            $categoryId = $queryParams['categoryId'];
            $userToken = $request->getHeaderLine('Authorization');

            // if (!$userToken) {
            //     throw new Exception('Token de usuario requerido');
            // }
            if (!isset($categoryId) || empty($categoryId)) {
                throw new Exception('La categoría es requerida');
            }

            if (!$this->ValidateCategoryIdExists($categoryId)) {
                throw new Exception('Categoría inválida');
            }

            if (!$this->validateFileExists($categoryId)) {
                throw new Exception('El archivo de preguntas no existe');
            }

            $selectedQuestions = $this->getRandomQuestions($categoryId, $userToken);

            $response->getBody()->write(json_encode([
                'status' => 'success',
                'data' => $selectedQuestions
            ]));

            return $response->withHeader('Content-Type', 'application/json');
        } catch (Exception $e) {
            $response->getBody()->write(json_encode([
                'status' => 404,
                'error' => $e->getMessage()
            ]));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }
    }

    /**
     * Validates the category ID exists.
     *
     * @param int $categoryId
     * @return boolean
     */
    private function ValidateCategoryIdExists($categoryId)
    {
        $json = file_get_contents($this->categoriesFile);
        $allCategories = json_decode($json, true);
        $ids = array_column($allCategories, 'id');

        return in_array($categoryId, $ids);
    }

    /**
     * Validates if a file exists.
     *
     * @return boolean
     */
    private function validateFileExists($categoryId)
    {
        return isset($this->categoryFiles[$categoryId]) && file_exists($this->categoryFiles[$categoryId]);
    }
    
    /**
     * getRandomQuestions
     *
     * @return array
     */
    private function getRandomQuestions($categoryId, $userToken)
    {
        $selectedQuestions = [];
        $dataFile = $this->getDataFilePath($categoryId);
        $json = file_get_contents($dataFile);
        $allQuestions = json_decode($json, true);

        $redis = $this->redisConnect();
        if (!$redis) {
            throw new Exception('No se pudo conectar a Redis');
        }

        // $redisKey = "shown_questions:{$userToken}:{$categoryId}";
        // $shownIds = $redis->sMembers($redisKey);

        // Filtrar preguntas ya mostradas
        // $availableQuestions = array_filter($allQuestions, function($q) use ($shownIds) {
        //     return !in_array($q['id'], $shownIds);
        // });

        // Si no quedan preguntas, reiniciar el set en Redis
        // if (count($availableQuestions) === 0) {
        //     $redis->del($redisKey);
        //     $availableQuestions = $allQuestions;
        // }

        $total = count($allQuestions);
        $num = min(40, $total);

        if ($num === 0) {
            return [];
        }

        $randomQuestions = array_rand($allQuestions, $num);
        if (!is_array($randomQuestions)) {
            $randomQuestions = [$randomQuestions];
        }
        
        foreach ($randomQuestions as $index) {
            $selectedQuestions[] = $allQuestions[$index];
        }

        return $selectedQuestions;
    }

    /**
     * getDataFilePath
     *
     * @param int $categoryId
     * @return string|null
     */
    private function getDataFilePath($categoryId)
    {
        return $this->categoryFiles[$categoryId] ?? null;
    }

    /**
     * redisConnect
     *
     * @return object|false
     */
    private function redisConnect()
    {
        $redis = new Redis();
        $connected = $redis->connect('redis', 6379);
        if (!$connected) {
            return false;
        }
        return $redis;
    }
}
