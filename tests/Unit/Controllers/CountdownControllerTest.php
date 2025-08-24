<?php

namespace Tests\Unit\Controllers;

use App\Controllers\CountdownController;
use App\Models\Countdown;
use App\Repositories\CountdownRepository;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class CountdownControllerTest extends TestCase
{
    private CountdownController $controller;
    private CountdownRepository $repository;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(CountdownRepository::class);
        $this->controller = new CountdownController($this->repository);
    }

    public function testCanCreateController()
    {
        $this->assertInstanceOf(CountdownController::class, $this->controller);
    }

    public function testIndexReturnsAllCountdowns()
    {
        $countdowns = [
            new Countdown('Vacation', 'Trip to Hawaii', date('Y-m-d H:i:s', strtotime('+1 day'))),
            new Countdown('Meeting', 'Team standup', date('Y-m-d H:i:s', strtotime('+2 days')))
        ];
        
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($countdowns);
        
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->controller->index($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertIsArray($data);
        $this->assertCount(2, $data);
    }

    public function testCreateReturnsNewCountdown()
    {
        $countdownData = [
            'title' => 'Test Countdown',
            'description' => 'Test Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ];
        
        $countdown = new Countdown($countdownData['title'], $countdownData['description'], $countdownData['target_date']);
        
        $this->repository->expects($this->once())
            ->method('save')
            ->willReturn($countdown);
        
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getParsedBody')
            ->willReturn($countdownData);
        
        $response = $this->controller->create($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertIsArray($data);
        $this->assertEquals($countdownData['title'], $data['title']);
    }

    public function testShowReturnsSpecificCountdown()
    {
        $countdown = new Countdown('Vacation', 'Trip to Hawaii', date('Y-m-d H:i:s', strtotime('+1 day')));
        
        $this->repository->expects($this->once())
            ->method('findById')
            ->with('test-id')
            ->willReturn($countdown);
        
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('test-id');
        
        $response = $this->controller->show($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertIsArray($data);
        $this->assertEquals('Vacation', $data['title']);
    }

    public function testUpdateReturnsUpdatedCountdown()
    {
        $countdown = new Countdown('Original', 'Original Description', date('Y-m-d H:i:s', strtotime('+1 day')));
        $updatedData = [
            'title' => 'Updated Countdown',
            'description' => 'Updated Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+2 days'))
        ];
        
        $this->repository->expects($this->once())
            ->method('findById')
            ->with('test-id')
            ->willReturn($countdown);
        
        $this->repository->expects($this->once())
            ->method('save')
            ->willReturn($countdown);
        
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('test-id');
        $request->method('getParsedBody')
            ->willReturn($updatedData);
        
        $response = $this->controller->update($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteReturnsSuccessResponse()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with('test-id')
            ->willReturn(true);
        
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('test-id');
        
        $response = $this->controller->delete($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }

    public function testShowReturns404WhenCountdownNotFound()
    {
        $this->repository->expects($this->once())
            ->method('findById')
            ->with('non-existent-id')
            ->willReturn(null);
        
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('non-existent-id');
        
        $response = $this->controller->show($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(404, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertEquals('Countdown not found', $data['error']);
    }

    public function testUpdateReturns404WhenCountdownNotFound()
    {
        $this->repository->expects($this->once())
            ->method('findById')
            ->with('non-existent-id')
            ->willReturn(null);
        
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('non-existent-id');
        $request->method('getParsedBody')
            ->willReturn([
                'title' => 'Updated Title',
                'description' => 'Updated Description',
                'target_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
            ]);
        
        $response = $this->controller->update($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(404, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertEquals('Countdown not found', $data['error']);
    }

    public function testDeleteReturns404WhenCountdownNotFound()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with('non-existent-id')
            ->willReturn(false);
        
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('non-existent-id');
        
        $response = $this->controller->delete($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(404, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertEquals('Countdown not found', $data['error']);
    }

    public function testIndexReturnsEmptyArrayWhenNoCountdowns()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->controller->index($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertIsArray($data);
        $this->assertCount(0, $data);
    }

    public function testUpdateCallsRepositorySaveAfterUpdate()
    {
        $countdown = new Countdown('Original', 'Original Description', date('Y-m-d H:i:s', strtotime('+1 day')));
        $updatedData = [
            'title' => 'Updated Countdown',
            'description' => 'Updated Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+2 days'))
        ];
        
        $this->repository->expects($this->once())
            ->method('findById')
            ->with('test-id')
            ->willReturn($countdown);
        
        $this->repository->expects($this->once())
            ->method('save')
            ->with($this->callback(function ($savedCountdown) use ($countdown) {
                return $savedCountdown === $countdown;
            }))
            ->willReturn($countdown);
        
        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('test-id');
        $request->method('getParsedBody')
            ->willReturn($updatedData);
        
        $response = $this->controller->update($request);
        
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }
}
