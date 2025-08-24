<?php

use App\Controllers\CountdownController;
use App\Repositories\JsonCountdownRepository;
use Slim\App;

return function (App $app) {
    // Create repository instance
    $repository = new JsonCountdownRepository();
    
    // Create controller instance
    $controller = new CountdownController($repository);
    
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
    
    // Web Routes (for future HTML interface)
    $app->get('/', function ($request, $response) {
        $response->getBody()->write('<h1>OS Countdown App</h1>');
        $response->getBody()->write('<p>API is running! 🚀</p>');
        $response->getBody()->write('<p>Try <a href="/api/countdowns">/api/countdowns</a> to see all countdowns.</p>');
        return $response;
    });
};
