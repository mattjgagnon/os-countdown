<?php

namespace Tests\Unit\Repositories;

use App\Models\Countdown;
use App\Repositories\JsonCountdownRepository;
use PHPUnit\Framework\TestCase;

class JsonCountdownRepositoryTest extends TestCase
{
    private string $testDataFile;
    private JsonCountdownRepository $repository;

    protected function setUp(): void
    {
        $this->testDataFile = sys_get_temp_dir() . '/test_countdowns.json';
        $this->repository = new JsonCountdownRepository($this->testDataFile);
    }

    protected function tearDown(): void
    {
        if (file_exists($this->testDataFile)) {
            unlink($this->testDataFile);
        }
    }

    public function testCanCreateRepository()
    {
        $this->assertInstanceOf(JsonCountdownRepository::class, $this->repository);
    }

    public function testFindAllReturnsEmptyArrayWhenNoData()
    {
        $countdowns = $this->repository->findAll();
        
        $this->assertIsArray($countdowns);
        $this->assertCount(0, $countdowns);
    }

    public function testCanSaveAndFindAllCountdowns()
    {
        $countdown1 = new Countdown('id1', 'Vacation', 'Trip to Hawaii', date('Y-m-d H:i:s', strtotime('+1 day')), '2025-08-24 10:00:00', '2025-08-24 10:00:00');
        $countdown2 = new Countdown('id2', 'Meeting', 'Team standup', date('Y-m-d H:i:s', strtotime('+2 days')), '2025-08-24 10:00:00', '2025-08-24 10:00:00');
        
        $this->repository->save($countdown1);
        $this->repository->save($countdown2);
        
        $countdowns = $this->repository->findAll();
        
        $this->assertCount(2, $countdowns);
        $this->assertEquals($countdown1->getId(), $countdowns[0]->getId());
        $this->assertEquals($countdown2->getId(), $countdowns[1]->getId());
    }

    public function testCanFindById()
    {
        $countdown = new Countdown('id1', 'Vacation', 'Trip to Hawaii', date('Y-m-d H:i:s', strtotime('+1 day')), '2025-08-24 10:00:00', '2025-08-24 10:00:00');
        $this->repository->save($countdown);
        
        $found = $this->repository->findById($countdown->getId());
        
        $this->assertInstanceOf(Countdown::class, $found);
        $this->assertEquals($countdown->getId(), $found->getId());
        $this->assertEquals($countdown->getTitle(), $found->getTitle());
    }

    public function testFindByIdReturnsNullWhenNotFound()
    {
        $found = $this->repository->findById('non-existent-id');
        
        $this->assertNull($found);
    }

    public function testCanDeleteCountdown()
    {
        $countdown = new Countdown('id1', 'Vacation', 'Trip to Hawaii', date('Y-m-d H:i:s', strtotime('+1 day')), '2025-08-24 10:00:00', '2025-08-24 10:00:00');
        $this->repository->save($countdown);
        
        $success = $this->repository->delete($countdown->getId());
        
        $this->assertTrue($success);
        
        $found = $this->repository->findById($countdown->getId());
        $this->assertNull($found);
        
        $allCountdowns = $this->repository->findAll();
        $this->assertCount(0, $allCountdowns);
    }

    public function testDeleteReturnsFalseWhenCountdownNotFound()
    {
        $success = $this->repository->delete('non-existent-id');
        
        $this->assertFalse($success);
    }

    public function testCanUpdateExistingCountdown()
    {
        $countdown = new Countdown('id1', 'Original', 'Original Description', date('Y-m-d H:i:s', strtotime('+1 day')), '2025-08-24 10:00:00', '2025-08-24 10:00:00');
        $this->repository->save($countdown);
        
        $countdown->update('Updated', 'Updated Description', date('Y-m-d H:i:s', strtotime('+2 days')));
        $saved = $this->repository->save($countdown);
        
        $this->assertInstanceOf(Countdown::class, $saved);
        $this->assertEquals('Updated', $saved->getTitle());
        $this->assertEquals('Updated Description', $saved->getDescription());
        
        $found = $this->repository->findById($countdown->getId());
        $this->assertEquals('Updated', $found->getTitle());
    }

    public function testLoadsDataFromExistingFile()
    {
        // Create test data file
        $testData = [
            'countdowns' => [
                [
                    'id' => 'test-id-1',
                    'title' => 'Test Countdown 1',
                    'description' => 'Test Description 1',
                    'target_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id' => 'test-id-2',
                    'title' => 'Test Countdown 2',
                    'description' => 'Test Description 2',
                    'target_date' => date('Y-m-d H:i:s', strtotime('+2 days')),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            ]
        ];
        
        file_put_contents($this->testDataFile, json_encode($testData, JSON_PRETTY_PRINT));
        
        // Create new repository instance to load the data
        $newRepository = new JsonCountdownRepository($this->testDataFile);
        
        $countdowns = $newRepository->findAll();
        $this->assertCount(2, $countdowns);
        $this->assertEquals('Test Countdown 1', $countdowns[0]->getTitle());
        $this->assertEquals('Test Countdown 2', $countdowns[1]->getTitle());
    }

    public function testHandlesEmptyDataFile()
    {
        file_put_contents($this->testDataFile, '{"countdowns": []}');
        
        $newRepository = new JsonCountdownRepository($this->testDataFile);
        $countdowns = $newRepository->findAll();
        
        $this->assertCount(0, $countdowns);
    }

    public function testHandlesInvalidJsonFile()
    {
        file_put_contents($this->testDataFile, 'invalid json');
        
        $newRepository = new JsonCountdownRepository($this->testDataFile);
        $countdowns = $newRepository->findAll();
        
        $this->assertCount(0, $countdowns);
    }

    public function testCreatesDataDirectoryIfNotExists()
    {
        $testDir = sys_get_temp_dir() . '/test_countdowns';
        $testFile = $testDir . '/countdowns.json';
        
        $repository = new JsonCountdownRepository($testFile);
        $countdown = new Countdown('id1', 'Test', 'Test Description', date('Y-m-d H:i:s', strtotime('+1 day')), '2025-08-24 10:00:00', '2025-08-24 10:00:00');
        $repository->save($countdown);
        
        $this->assertDirectoryExists($testDir);
        $this->assertFileExists($testFile);
        
        // Cleanup
        unlink($testFile);
        rmdir($testDir);
    }

    public function testPreservesCountdownIds()
    {
        $countdown = new Countdown('id1', 'Vacation', 'Trip to Hawaii', date('Y-m-d H:i:s', strtotime('+1 day')), '2025-08-24 10:00:00', '2025-08-24 10:00:00');
        $originalId = $countdown->getId();
        
        $this->repository->save($countdown);
        
        $found = $this->repository->findById($originalId);
        $this->assertEquals($originalId, $found->getId());
    }
}
