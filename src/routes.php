<?php

use App\Controllers\CountdownController;
use App\Repositories\JsonCountdownRepository;
use Slim\App;

return function (App $app) {
            // Create dependencies
        $repository = new JsonCountdownRepository();
        $validator = new \App\Models\CountdownValidator();
        $serializer = new \App\Models\CountdownSerializer();
        
        // Create controller instance
        $controller = new CountdownController($repository, $validator, $serializer);
    
    // API Routes
    $app->group('/api/countdowns', function ($group) use ($controller) {
        // GET /api/countdowns - List all countdowns
        $group->get('', [$controller, 'index']);
        
        // POST /api/countdowns - Create new countdown
        $group->post('', [$controller, 'create']);
        
        // GET /api/countdowns/{id} - Get specific countdown
        $group->get('/{id}', [$controller, 'show']);
        
        // PUT /api/countdowns/{id} - Update countdown
        $group->put('/{id}', [$controller, 'update']);
        
        // DELETE /api/countdowns/{id} - Delete countdown
        $group->delete('/{id}', [$controller, 'delete']);
    });
    
    // Web Routes
    $app->get('/', function ($request, $response) {
        $html = file_get_contents(__DIR__ . '/../public/index.html');
        $response->getBody()->write($html);
        return $response->withHeader('Content-Type', 'text/html');
    });
};
