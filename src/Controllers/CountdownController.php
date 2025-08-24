<?php

namespace App\Controllers;

use App\Models\Countdown;
use App\Models\CountdownValidator;
use App\Models\CountdownSerializer;
use App\Repositories\CountdownRepository;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Psr7\Response;

class CountdownController
{
    private CountdownRepository $repository;
    private CountdownValidator $validator;
    private CountdownSerializer $serializer;

    public function __construct(
        CountdownRepository $repository,
        CountdownValidator $validator,
        CountdownSerializer $serializer
    ) {
        $this->repository = $repository;
        $this->validator = $validator;
        $this->serializer = $serializer;
    }

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $countdowns = $this->repository->findAll();
        $json = $this->serializer->serializeArray($countdowns);
        
        $response = new Response();
        $response->getBody()->write($json);
        return $response->withHeader('Content-Type', 'application/json');
    }

    public function create(ServerRequestInterface $request): ResponseInterface
    {
        $data = $request->getParsedBody();
        
        // Validate the data
        $validationResult = $this->validator->validate($data);
        if (!$validationResult->isValid()) {
            throw new \InvalidArgumentException($validationResult->getFirstError());
        }
        
        // Create the countdown
        $countdown = new Countdown(
            uniqid(),
            $data['title'],
            $data['description'] ?? '',
            $data['target_date'],
            date('Y-m-d H:i:s'),
            date('Y-m-d H:i:s')
        );
        
        $savedCountdown = $this->repository->save($countdown);
        $json = $this->serializer->serialize($savedCountdown);
        
        $response = new Response();
        $response->getBody()->write($json);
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
        
        $json = $this->serializer->serialize($countdown);
        $response = new Response();
        $response->getBody()->write($json);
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
        
        // Validate the data
        $validationResult = $this->validator->validate($data);
        if (!$validationResult->isValid()) {
            throw new \InvalidArgumentException($validationResult->getFirstError());
        }
        
        $countdown->update($data['title'], $data['description'] ?? '', $data['target_date']);
        $savedCountdown = $this->repository->save($countdown);
        
        $json = $this->serializer->serialize($savedCountdown);
        $response = new Response();
        $response->getBody()->write($json);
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
