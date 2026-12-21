<?php

namespace Aternos\SpigotApi\Tests\Integration\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\ResourceUpdate;
use Aternos\SpigotApi\Tests\TestCase;

class ResourceUpdateTest extends TestCase
{
    protected ?ResourceUpdate $resourceUpdate = null;

    /**
     * @throws ApiException
     */
    public function setUp(): void
    {
        parent::setUp();
        // 2.10.9 of PlaceholderAPI
        $this->resourceUpdate = $this->apiClient->getResourceUpdate(352711);
    }

    public function testGetResourceId(): void
    {
        // 6245 -> PlaceholderAPI
        $this->assertEquals(6245, $this->resourceUpdate->getResourceId());
    }

    /**
     * @throws ApiException
     */
    public function testFetchResource(): void
    {
        $resource = $this->apiClient->getResource(6245);
        $this->assertEquals($resource, $this->resourceUpdate->fetchResource());
    }

}