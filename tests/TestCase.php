<?php

namespace Aternos\SpigotApi\Tests;

use Aternos\SpigotApi\Client\List\PaginatedList;
use Aternos\SpigotApi\Client\Resource;
use Aternos\SpigotApi\Client\ResourceUpdate;
use Aternos\SpigotApi\Client\SpigotAPIClient;
use Aternos\SpigotApi\Model\Author;
use Aternos\SpigotApi\Model\ResourceAuthor;
use Aternos\SpigotApi\Model\ResourceCategory;
use Aternos\SpigotApi\Model\ResourceStats;
use PHPUnit\Framework\TestCase as PHPUnitTestCase;

class TestCase extends PHPUnitTestCase
{

    protected ?SpigotAPIClient $apiClient = null;

    /**
     * Setup before running each test case
     */
    public function setUp(): void
    {
        $this->apiClient = new SpigotAPIClient();
        $this->apiClient->setUserAgent(SpigotAPIClient::getDefaultUserAgent() . " (contact@aternos.org)");
    }

    protected function assertValidStats(ResourceStats $stats): void
    {
        $this->assertNotNull($stats->getDownloads());
        $this->assertNotNull($stats->getUpdates());
        $this->assertNotNull($stats->getReviews());
        $this->assertNotNull($stats->getRating());
    }

    protected function assertValidAuthor(Author $author): void
    {
        $this->assertNotNull($author->getId());
        $this->assertNotNull($author->getUsername());
        $this->assertNotNull($author->getResourceCount());
        $this->assertNotNull($author->getIdentities());
        $this->assertNotNull($author->getAvatar());
        $this->assertNotNull($author->getLastActivity());
    }

    protected function assertValidResourceAuthor(ResourceAuthor $author): void
    {
        $this->assertNotNull($author->getId());
        $this->assertNotNull($author->getUsername());
    }

    protected function assertValidCategory(ResourceCategory $category): void
    {
        $this->assertNotNull($category->getId());
        $this->assertNotNull($category->getTitle());
        $this->assertNotNull($category->getDescription());
    }

    protected function assertValidResource(Resource $resource): void
    {
        $this->assertNotNull($resource->getStats());
        $this->assertValidStats($resource->getStats());

        $this->assertNotNull($resource->getAuthor());
        $this->assertValidResourceAuthor($resource->getAuthor());

        $this->assertNotNull($resource->getId());
        $this->assertNotNull($resource->getTitle());
        $this->assertNotNull($resource->getTag());
        $this->assertNotNull($resource->getCurrentVersion());
        // $resource->getNativeMinecraftVersion() can be null
        // $this->assertNotNull($resource->getSupportedMinecraftVersions()) can be null or empty
        $this->assertNotNull($resource->getIconLink());
        $this->assertNotNull($resource->getExternalDownloadUrl());
        $this->assertNotNull($resource->getDescription());
        $this->assertNotNull($resource->getFirstRelease());
        $this->assertNotNull($resource->getLastUpdate());
        $this->assertNotNull($resource->getSourceCodeUrl());
        $this->assertNotNull($resource->getDonateUrl());
    }

    protected function assertValidResourceUpdate(ResourceUpdate $resourceUpdate): void
    {
        $this->assertNotNull($resourceUpdate->getId());
        $this->assertNotNull($resourceUpdate->getResourceId());
        $this->assertNotNull($resourceUpdate->getId());
        $this->assertNotNull($resourceUpdate->getResourceId());
        $this->assertNotNull($resourceUpdate->getDownloadCount());
        $this->assertNotNull($resourceUpdate->getTitle());
        $this->assertNotNull($resourceUpdate->getMessage());
        $this->assertNotNull($resourceUpdate->getPostDate());
    }

    protected function assertValidPaginatedList(PaginatedList $list): void
    {
        $this->assertNotEmpty($list);
        $this->assertNotNull($list->getResults());
        $this->assertNotEmpty($list->getResults());
    }

}
