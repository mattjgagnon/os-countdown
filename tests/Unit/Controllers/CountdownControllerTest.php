<?php

namespace Tests\Unit\Controllers;

use App\Controllers\CountdownController;
use App\Models\Countdown;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class CountdownControllerTest extends TestCase
{
    private CountdownController $controller;

    protected function setUp(): void
    {
        $this->controller = new CountdownController();
    }

    public function testCanCreateController()
    {
        $this->assertInstanceOf(CountdownController::class, $this->controller);
    }

    public function testIndexReturnsResponse()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        
        $response = $this->controller->index($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testCreateReturnsResponse()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getParsedBody')
            ->willReturn([
                'title' => 'Test Countdown',
                'description' => 'Test Description',
                'target_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
            ]);
        
        $response = $this->controller->create($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testShowReturnsResponse()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('test-id');
        
        $response = $this->controller->show($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testUpdateReturnsResponse()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('test-id');
        $request->method('getParsedBody')
            ->willReturn([
                'title' => 'Updated Countdown',
                'description' => 'Updated Description',
                'target_date' => date('Y-m-d H:i:s', strtotime('+2 days'))
            ]);
        
        $response = $this->controller->update($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
    }

    public function testDeleteReturnsResponse()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('test-id');
        
        $response = $this->controller->delete($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
    }
}
