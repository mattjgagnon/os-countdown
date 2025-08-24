<?php

namespace Tests\Unit\Controllers;

use App\Controllers\CountdownController;
use App\Models\Countdown;
use App\Models\CountdownValidator;
use App\Models\CountdownSerializer;
use App\Repositories\CountdownRepository;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class CountdownControllerTest extends TestCase
{
    private CountdownController $controller;
    private CountdownRepository $repository;
    private CountdownValidator $validator;
    private CountdownSerializer $serializer;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(CountdownRepository::class);
        $this->validator = new CountdownValidator();
        $this->serializer = new CountdownSerializer();
        $this->controller = new CountdownController($this->repository, $this->validator, $this->serializer);
    }

    public function testIndexReturnsAllCountdowns()
    {
        $countdown1 = new Countdown('id1', 'Title 1', 'Desc 1', '2025-08-25 15:00:00', '2025-08-24 10:00:00', '2025-08-24 10:00:00');
        $countdown2 = new Countdown('id2', 'Title 2', 'Desc 2', '2025-08-26 16:00:00', '2025-08-24 10:00:00', '2025-08-24 10:00:00');

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([$countdown1, $countdown2]);

        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->controller->index($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('application/json', $response->getHeaderLine('Content-Type'));

        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertIsArray($data);
        $this->assertCount(2, $data);
        $this->assertEquals('id1', $data[0]['id']);
        $this->assertEquals('id2', $data[1]['id']);
    }

    public function testIndexReturnsEmptyArrayWhenNoCountdowns()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->controller->index($request);

        $this->assertEquals(200, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertIsArray($data);
        $this->assertCount(0, $data);
    }

    public function testCreateReturnsNewCountdown()
    {
        $countdownData = [
            'title' => 'New Countdown',
            'description' => 'New Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ];

        $countdown = new Countdown(
            'new-id',
            $countdownData['title'],
            $countdownData['description'],
            $countdownData['target_date'],
            '2025-08-24 10:00:00',
            '2025-08-24 10:00:00'
        );

        $this->repository->expects($this->once())
            ->method('save')
            ->willReturn($countdown);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getParsedBody')
            ->willReturn($countdownData);

        $response = $this->controller->create($request);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals('application/json', $response->getHeaderLine('Content-Type'));

        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertEquals('new-id', $data['id']);
        $this->assertEquals('New Countdown', $data['title']);
    }

    public function testCreateThrowsExceptionForInvalidData()
    {
        $countdownData = [
            'title' => '', // Invalid: empty title
            'description' => 'Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ];

        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getParsedBody')
            ->willReturn($countdownData);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Title is required');

        $this->controller->create($request);
    }

    public function testShowReturnsCountdown()
    {
        $countdown = new Countdown('test-id', 'Test Title', 'Test Description', '2025-08-25 15:00:00', '2025-08-24 10:00:00', '2025-08-24 10:00:00');

        $this->repository->expects($this->once())
            ->method('findById')
            ->with('test-id')
            ->willReturn($countdown);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('test-id');

        $response = $this->controller->show($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('application/json', $response->getHeaderLine('Content-Type'));

        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertEquals('test-id', $data['id']);
        $this->assertEquals('Test Title', $data['title']);
    }

    public function testShowReturns404ForNonExistentCountdown()
    {
        $this->repository->expects($this->once())
            ->method('findById')
            ->with('non-existent')
            ->willReturn(null);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('non-existent');

        $response = $this->controller->show($request);

        $this->assertEquals(404, $response->getStatusCode());
        $this->assertEquals('application/json', $response->getHeaderLine('Content-Type'));

        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertEquals('Countdown not found', $data['error']);
    }

    public function testUpdateReturnsUpdatedCountdown()
    {
        $countdown = new Countdown('test-id', 'Original Title', 'Original Description', '2025-08-25 15:00:00', '2025-08-24 10:00:00', '2025-08-24 10:00:00');

        $updateData = [
            'title' => 'Updated Title',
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
            ->willReturn($updateData);

        $response = $this->controller->update($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('application/json', $response->getHeaderLine('Content-Type'));
    }

    public function testUpdateReturns404ForNonExistentCountdown()
    {
        $this->repository->expects($this->once())
            ->method('findById')
            ->with('non-existent')
            ->willReturn(null);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('non-existent');

        $response = $this->controller->update($request);

        $this->assertEquals(404, $response->getStatusCode());
        $this->assertEquals('application/json', $response->getHeaderLine('Content-Type'));

        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertEquals('Countdown not found', $data['error']);
    }

    public function testUpdateThrowsExceptionForInvalidData()
    {
        $countdown = new Countdown('test-id', 'Original Title', 'Original Description', '2025-08-25 15:00:00', '2025-08-24 10:00:00', '2025-08-24 10:00:00');

        $invalidData = [
            'title' => 'Updated Title',
            'description' => 'Updated Description',
            'target_date' => 'invalid-date-format'
        ];

        $this->repository->expects($this->once())
            ->method('findById')
            ->with('test-id')
            ->willReturn($countdown);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('test-id');
        $request->method('getParsedBody')
            ->willReturn($invalidData);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid date format. Expected Y-m-d H:i:s');

        $this->controller->update($request);
    }

    public function testDeleteReturns204ForSuccessfulDeletion()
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

        $this->assertEquals(204, $response->getStatusCode());
    }

    public function testDeleteReturns404ForNonExistentCountdown()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with('non-existent')
            ->willReturn(false);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getAttribute')
            ->with('id')
            ->willReturn('non-existent');

        $response = $this->controller->delete($request);

        $this->assertEquals(404, $response->getStatusCode());
        $this->assertEquals('application/json', $response->getHeaderLine('Content-Type'));

        $body = (string) $response->getBody();
        $data = json_decode($body, true);
        $this->assertEquals('Countdown not found', $data['error']);
    }
}
