<?php

namespace Aternos\SpigotApi\Tests\Integration\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\Category;
use Aternos\SpigotApi\Client\Resource;
use Aternos\SpigotApi\Tests\TestCase;

class ResourceTest extends TestCase
{
    protected ?Resource $resource = null;

    /**
     * @throws ApiException
     */
    public function setUp(): void
    {
        parent::setUp();
        // Spark by Luck
        $this->resource = $this->apiClient->getResource(57242);
    }

    public function testGetCategoryType(): void
    {
        $resourceCategory = $this->resource->getCategory();
        $this->assertEquals(15, $resourceCategory->getId());
        $this->assertEquals("Tools and Utilities", $resourceCategory->getTitle());
        $this->assertEquals("", $resourceCategory->getDescription());

        $category = $this->resource->getCategoryType();
        $this->assertEquals(Category::SPIGOT_TOOLS_AND_UTILITIES, $category);
    }

    /**
     * @throws ApiException
     */
    public function testFetchAuthor(): void
    {
        // Luck
        $author = $this->resource->fetchAuthor();
        $this->assertNotNull($author);
        $this->assertValidAuthor($author);

        $this->assertEquals(100356, $author->getId());
        $this->assertEquals("Luck", $author->getUsername());
        $this->assertGreaterThan(1, $author->getResourceCount());
        $this->assertStringStartsWith("https://www.spigotmc.org/data/avatars", $author->getAvatar());
        // 1759349337 -> Wed Oct 01 2025
        $this->assertGreaterThanOrEqual(1759349337, $author->getLastActivity());
    }

    /**
     * @throws ApiException
     */
    public function testFetchResourceUpdates(): void
    {
        $resourceUpdates = $this->resource->fetchResourceUpdates();
        $this->assertNotNull($resourceUpdates);
        $this->assertNotEmpty($resourceUpdates);

        foreach ($resourceUpdates as $resourceUpdate) {
            $this->assertValidResourceUpdate($resourceUpdate);
            $this->assertEquals($this->resource->getId(), $resourceUpdate->getResourceId());
        }
    }

}
