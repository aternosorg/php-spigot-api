<?php

namespace Aternos\SpigotApi\Tests\Integration\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\Author;
use Aternos\SpigotApi\Tests\TestCase;

class AuthorTest extends TestCase
{
    protected ?Author $author = null;

    /**
     * @throws ApiException
     */
    public function setUp(): void
    {
        parent::setUp();
        // Luck
        $this->author = $this->apiClient->getAuthor(100356);
    }

    /**
     * @throws ApiException
     */
    public function testFetchResources(): void
    {
        $resources = $this->author->fetchResources();
        $this->assertNotNull($resources);
        $this->assertNotEmpty($resources);

        foreach ($resources as $resource) {
            $this->assertValidResource($resource);
            $this->assertEquals($this->author->getId(), $resource->getAuthor()->getId());
        }
    }

}