<?php

namespace Tests\Unit\Models;

use App\Models\Countdown;
use App\Models\CountdownSerializer;
use PHPUnit\Framework\TestCase;

class CountdownSerializerTest extends TestCase
{
    private CountdownSerializer $serializer;

    protected function setUp(): void
    {
        $this->serializer = new CountdownSerializer();
    }

    public function testSerializeCountdownToJson()
    {
        $countdown = new Countdown(
            'test-id',
            'Test Countdown',
            'Test Description',
            date('Y-m-d H:i:s', strtotime('+1 day')),
            '2025-08-24 10:00:00',
            '2025-08-24 10:00:00'
        );

        $json = $this->serializer->serialize($countdown);
        $data = json_decode($json, true);

        $this->assertIsString($json);
        $this->assertIsArray($data);
        $this->assertEquals('test-id', $data['id']);
        $this->assertEquals('Test Countdown', $data['title']);
        $this->assertEquals('Test Description', $data['description']);
        $this->assertArrayHasKey('target_date', $data);
        $this->assertArrayHasKey('created_at', $data);
        $this->assertArrayHasKey('updated_at', $data);
    }

    public function testSerializeCountdownWithEmptyDescription()
    {
        $countdown = new Countdown(
            'test-id',
            'Test Countdown',
            '',
            date('Y-m-d H:i:s', strtotime('+1 day')),
            '2025-08-24 10:00:00',
            '2025-08-24 10:00:00'
        );

        $json = $this->serializer->serialize($countdown);
        $data = json_decode($json, true);

        $this->assertEquals('', $data['description']);
    }

    public function testDeserializeJsonToCountdown()
    {
        $json = json_encode([
            'id' => 'test-id',
            'title' => 'Test Countdown',
            'description' => 'Test Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
            'created_at' => '2025-08-24 10:00:00',
            'updated_at' => '2025-08-24 10:00:00'
        ]);

        $countdown = $this->serializer->deserialize($json);

        $this->assertInstanceOf(Countdown::class, $countdown);
        $this->assertEquals('test-id', $countdown->getId());
        $this->assertEquals('Test Countdown', $countdown->getTitle());
        $this->assertEquals('Test Description', $countdown->getDescription());
    }

    public function testDeserializeJsonWithEmptyDescription()
    {
        $json = json_encode([
            'id' => 'test-id',
            'title' => 'Test Countdown',
            'description' => '',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
            'created_at' => '2025-08-24 10:00:00',
            'updated_at' => '2025-08-24 10:00:00'
        ]);

        $countdown = $this->serializer->deserialize($json);

        $this->assertEquals('', $countdown->getDescription());
    }

    public function testDeserializeJsonWithMissingDescription()
    {
        $json = json_encode([
            'id' => 'test-id',
            'title' => 'Test Countdown',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
            'created_at' => '2025-08-24 10:00:00',
            'updated_at' => '2025-08-24 10:00:00'
        ]);

        $countdown = $this->serializer->deserialize($json);

        $this->assertEquals('', $countdown->getDescription());
    }

    public function testThrowsExceptionForInvalidJson()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid JSON format');

        $this->serializer->deserialize('invalid-json');
    }

    public function testThrowsExceptionForMissingRequiredFields()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Missing required fields: id, target_date, created_at, updated_at');

        $json = json_encode([
            'title' => 'Test Countdown',
            'description' => 'Test Description'
        ]);

        $this->serializer->deserialize($json);
    }

    public function testThrowsExceptionForMissingId()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Missing required fields: id');

        $json = json_encode([
            'title' => 'Test Countdown',
            'description' => 'Test Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
            'created_at' => '2025-08-24 10:00:00',
            'updated_at' => '2025-08-24 10:00:00'
        ]);

        $this->serializer->deserialize($json);
    }

    public function testThrowsExceptionForMissingTitle()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Missing required fields: title');

        $json = json_encode([
            'id' => 'test-id',
            'description' => 'Test Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
            'created_at' => '2025-08-24 10:00:00',
            'updated_at' => '2025-08-24 10:00:00'
        ]);

        $this->serializer->deserialize($json);
    }

    public function testThrowsExceptionForMissingTargetDate()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Missing required fields: target_date');

        $json = json_encode([
            'id' => 'test-id',
            'title' => 'Test Countdown',
            'description' => 'Test Description',
            'created_at' => '2025-08-24 10:00:00',
            'updated_at' => '2025-08-24 10:00:00'
        ]);

        $this->serializer->deserialize($json);
    }

    public function testSerializeArrayOfCountdowns()
    {
        $countdown1 = new Countdown(
            'id-1',
            'Countdown 1',
            'Description 1',
            date('Y-m-d H:i:s', strtotime('+1 day')),
            '2025-08-24 10:00:00',
            '2025-08-24 10:00:00'
        );

        $countdown2 = new Countdown(
            'id-2',
            'Countdown 2',
            'Description 2',
            date('Y-m-d H:i:s', strtotime('+2 days')),
            '2025-08-24 10:00:00',
            '2025-08-24 10:00:00'
        );

        $countdowns = [$countdown1, $countdown2];
        $json = $this->serializer->serializeArray($countdowns);
        $data = json_decode($json, true);

        $this->assertIsString($json);
        $this->assertIsArray($data);
        $this->assertCount(2, $data);
        $this->assertEquals('id-1', $data[0]['id']);
        $this->assertEquals('id-2', $data[1]['id']);
    }

    public function testSerializeEmptyArray()
    {
        $json = $this->serializer->serializeArray([]);
        $data = json_decode($json, true);

        $this->assertEquals('[]', $json);
        $this->assertIsArray($data);
        $this->assertCount(0, $data);
    }

    public function testDeserializeArrayOfCountdowns()
    {
        $json = json_encode([
            [
                'id' => 'id-1',
                'title' => 'Countdown 1',
                'description' => 'Description 1',
                'target_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
                'created_at' => '2025-08-24 10:00:00',
                'updated_at' => '2025-08-24 10:00:00'
            ],
            [
                'id' => 'id-2',
                'title' => 'Countdown 2',
                'description' => 'Description 2',
                'target_date' => date('Y-m-d H:i:s', strtotime('+2 days')),
                'created_at' => '2025-08-24 10:00:00',
                'updated_at' => '2025-08-24 10:00:00'
            ]
        ]);

        $countdowns = $this->serializer->deserializeArray($json);

        $this->assertIsArray($countdowns);
        $this->assertCount(2, $countdowns);
        $this->assertInstanceOf(Countdown::class, $countdowns[0]);
        $this->assertInstanceOf(Countdown::class, $countdowns[1]);
        $this->assertEquals('id-1', $countdowns[0]->getId());
        $this->assertEquals('id-2', $countdowns[1]->getId());
    }

    public function testDeserializeEmptyArray()
    {
        $json = '[]';
        $countdowns = $this->serializer->deserializeArray($json);

        $this->assertIsArray($countdowns);
        $this->assertCount(0, $countdowns);
    }

    public function testDeserializeArrayThrowsExceptionForInvalidJson()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid JSON format');

        $this->serializer->deserializeArray('invalid-json');
    }

    public function testDeserializeArrayThrowsExceptionForNonArrayData()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected array of countdowns');

        $json = json_encode('not-an-array');
        $this->serializer->deserializeArray($json);
    }

    public function testDeserializeArrayThrowsExceptionForInvalidCountdownData()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Missing required fields: id');

        $json = json_encode([
            [
                'title' => 'Invalid Countdown',
                'description' => 'Missing ID',
                'target_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
                'created_at' => '2025-08-24 10:00:00',
                'updated_at' => '2025-08-24 10:00:00'
            ]
        ]);

        $this->serializer->deserializeArray($json);
    }

    public function testDeserializeUsesSeparateMethodsForDecodingAndValidation()
    {
        $json = json_encode([
            'id' => 'test-id',
            'title' => 'Test Countdown',
            'description' => 'Test Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
            'created_at' => '2025-08-24 10:00:00',
            'updated_at' => '2025-08-24 10:00:00'
        ]);

        $countdown = $this->serializer->deserialize($json);

        $this->assertInstanceOf(Countdown::class, $countdown);
        $this->assertEquals('test-id', $countdown->getId());
        $this->assertEquals('Test Countdown', $countdown->getTitle());
    }
}
