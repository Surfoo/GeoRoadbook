<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class GeoroadBookControllerTest extends WebTestCase
{
    public function testDistanceSortRequiresValidCoordinates(): void
    {
        $client  = self::createClient();
        $payload = [
            'gpx'     => (string) file_get_contents(__DIR__ . '/../Roadbook/fixtures/sample.gpx'),
            'locale'  => 'en',
            'sort_by' => 'distance',
        ];

        foreach ([
            [['sort_longitude' => 0], 'latitude'],
            [['sort_latitude' => 0], 'longitude'],
            [['sort_latitude' => 'north', 'sort_longitude' => 0], 'latitude'],
            [['sort_latitude' => 0, 'sort_longitude' => ''], 'longitude'],
            [['sort_latitude' => -91, 'sort_longitude' => 0], 'latitude'],
            [['sort_latitude' => 0, 'sort_longitude' => 181], 'longitude'],
        ] as [$coordinates, $field]) {
            $client->jsonRequest('POST', '/upload', $payload + $coordinates);
            $result = $client->getInternalResponse()->toArray();
            $this->assertFalse($result['success']);
            $this->assertStringContainsString($field, $result['message']);
        }
    }
}
