<?php

namespace App\Controllers;

use App\Models\Countdown;
use App\Repositories\CountdownRepository;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Psr7\Response;

class CountdownController
{
    private CountdownRepository $repository;

    public function __construct(CountdownRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $countdowns = $this->repository->findAll();
        $data = array_map(fn($countdown) => json_decode($countdown->toJson(), true), $countdowns);
        
        $response = new Response();
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }

    public function create(ServerRequestInterface $request): ResponseInterface
    {
        $data = $request->getParsedBody();
        
        $countdown = new Countdown(
            $data['title'],
            $data['description'],
            $data['target_date']
        );
        
        $savedCountdown = $this->repository->save($countdown);
        
        $response = new Response();
        $response->getBody()->write($savedCountdown->toJson());
        return $response
            ->withStatus(201)
            ->withHeader('Content-Type', 'application/json');
    }

    public function show(ServerRequestInterface $request): ResponseInterface
    {
        $id = $request->getAttribute('id');
        $countdown = $this->repository->findById($id);
        
        if (!$countdown) {
            $response = new Response();
            $response->getBody()->write(json_encode(['error' => 'Countdown not found']));
            return $response
                ->withStatus(404)
                ->withHeader('Content-Type', 'application/json');
        }
        
        $response = new Response();
        $response->getBody()->write($countdown->toJson());
        return $response->withHeader('Content-Type', 'application/json');
    }

    public function update(ServerRequestInterface $request): ResponseInterface
    {
        $id = $request->getAttribute('id');
        $data = $request->getParsedBody();
        
        $countdown = $this->repository->findById($id);
        if (!$countdown) {
            $response = new Response();
            $response->getBody()->write(json_encode(['error' => 'Countdown not found']));
            return $response
                ->withStatus(404)
                ->withHeader('Content-Type', 'application/json');
        }
        
        $countdown->update($data['title'], $data['description'], $data['target_date']);
        $savedCountdown = $this->repository->save($countdown);
        
        $response = new Response();
        $response->getBody()->write($savedCountdown->toJson());
        return $response->withHeader('Content-Type', 'application/json');
    }

    public function delete(ServerRequestInterface $request): ResponseInterface
    {
        $id = $request->getAttribute('id');
        $success = $this->repository->delete($id);
        
        if (!$success) {
            $response = new Response();
            $response->getBody()->write(json_encode(['error' => 'Countdown not found']));
            return $response
                ->withStatus(404)
                ->withHeader('Content-Type', 'application/json');
        }
        
        return new Response(204);
    }
}
