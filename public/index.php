<?php

use DI\Container;
use Slim\Factory\AppFactory;
use Slim\Views\PhpRenderer;

require __DIR__ . '/../vendor/autoload.php';

// Create Container
$container = new Container();

// Set container to create App with on AppFactory
AppFactory::setContainer($container);

// Create App
$app = AppFactory::create();

// Add error middleware
$app->addErrorMiddleware(true, true, true);

// Add routes
$app->get('/', function ($request, $response) {
    $response->getBody()->write('<h1>OS Countdown App</h1>');
    $response->getBody()->write('<p>Slim framework is working! 🚀</p>');
    $response->getBody()->write('<p>PHP Version: ' . phpversion() . '</p>');
    $response->getBody()->write('<p>Ready for TDD development! 🧪</p>');
    return $response;
});

$app->run();
?>
