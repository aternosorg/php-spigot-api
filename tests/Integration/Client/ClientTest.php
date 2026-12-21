<?php

namespace Aternos\SpigotApi\Tests\Integration\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\Category;
use Aternos\SpigotApi\Client\List\PaginatedAuthorResourceList;
use Aternos\SpigotApi\Client\List\PaginatedCategoryResourceList;
use Aternos\SpigotApi\Client\List\PaginatedResourceList;
use Aternos\SpigotApi\Client\List\PaginatedResourceUpdateList;
use Aternos\SpigotApi\Client\Resource;
use Aternos\SpigotApi\Client\ResourceOrder;
use Aternos\SpigotApi\Client\ResourceUpdate;
use Aternos\SpigotApi\Client\ResourceUpdateOrder;
use Aternos\SpigotApi\Client\SortDirection;
use Aternos\SpigotApi\Tests\TestCase;
use PHPUnit\Framework\Attributes\TestWith;

class ClientTest extends TestCase
{
    public function testListResourcesOrderedByDownloadCount(): void
    {
        $firstPage = $this->apiClient->listResources(1, order: ResourceOrder::DOWNLOAD_COUNT, direction: SortDirection::DESC);
        $secondPage = $firstPage->getNextPage();

        // collect the download counts of all resources from both pages
        $downloadCounts = [];
        foreach ($firstPage as $resource) {
            $downloadCounts[] = $resource->getStats()->getDownloads();
        }
        foreach ($secondPage as $resource) {
            $downloadCounts[] = $resource->getStats()->getDownloads();
        }
        $this->assertNotEmpty($downloadCounts);

        // each resource must have at least as many downloads as the next one
        for ($i = 0; $i < count($downloadCounts) - 1; $i++) {
            $this->assertGreaterThanOrEqual($downloadCounts[$i + 1], $downloadCounts[$i]);
        }
    }

    public function testGetResourceUpdatesOrderedByPostDate(): void
    {
        $firstPage = $this->apiClient->getResourceUpdates(2, 1, order: ResourceUpdateOrder::POST_DATE, direction: SortDirection::DESC);
        $secondPage = $firstPage->getNextPage();

        // collect the post dates of all resource updates from both pages
        $postDates = [];
        foreach ($firstPage as $resourceUpdate) {
            $postDates[] = $resourceUpdate->getPostDate();
        }
        foreach ($secondPage as $resourceUpdate) {
            $postDates[] = $resourceUpdate->getPostDate();
        }
        $this->assertNotEmpty($postDates);

        // each resource update must have been posted at the same time or after the next one
        for ($i = 0; $i < count($postDates) - 1; $i++) {
            $this->assertGreaterThanOrEqual($postDates[$i + 1], $postDates[$i]);
        }
    }

    public function testListResources(): void
    {
        $paginatedResourceList = $this->apiClient->listResources();
        $this->assertFalse($paginatedResourceList->hasPreviousPage());

        $firstResourceOfPages = [];
        for ($i = 0; $i < 3; $i++) {
            $this->assertInstanceOf(PaginatedResourceList::class, $paginatedResourceList);
            $this->assertNotEmpty($paginatedResourceList->getResults());
            $this->assertGreaterThan(1, $paginatedResourceList->getHits());

            $firstResourceOfPages[$i] = $paginatedResourceList[0];

            foreach ($paginatedResourceList as $resource) {
                $this->assertNotNull($resource);
                $this->assertInstanceOf(Resource::class, $resource);
            }

            $paginatedResourceList = $paginatedResourceList->getNextPage();
        }

        for ($i = 2; $i >= 0; $i--) {
            $this->assertTrue($paginatedResourceList->hasPreviousPage());
            $paginatedResourceList = $paginatedResourceList->getPreviousPage();

            $this->assertInstanceOf(PaginatedResourceList::class, $paginatedResourceList);
            $this->assertNotEmpty($paginatedResourceList->getResults());
            $this->assertGreaterThan(1, $paginatedResourceList->getHits());

            $this->assertEquals($firstResourceOfPages[$i]->getId(), $paginatedResourceList[0]->getId());

            foreach ($paginatedResourceList as $resource) {
                $this->assertNotNull($resource);
                $this->assertInstanceOf(Resource::class, $resource);
            }
        }
        $this->assertFalse($paginatedResourceList->hasPreviousPage());
    }

    public function testGetResourceUpdates(): void
    {
        $paginatedVersionList = $this->apiClient->getResourceUpdates(2);
        $this->assertFalse($paginatedVersionList->hasPreviousPage());

        $firstVersionOfPages = [];
        for ($i = 0; $i < 3; $i++) {
            $this->assertInstanceOf(PaginatedResourceUpdateList::class, $paginatedVersionList);
            $this->assertNotEmpty($paginatedVersionList->getResults());
            $this->assertGreaterThan(1, $paginatedVersionList->getHits());

            $firstVersionOfPages[$i] = $paginatedVersionList[0];

            foreach ($paginatedVersionList as $resourceUpdate) {
                $this->assertNotNull($resourceUpdate);
                $this->assertInstanceOf(ResourceUpdate::class, $resourceUpdate);
            }

            $paginatedVersionList = $paginatedVersionList->getNextPage();
        }

        for ($i = 2; $i >= 0; $i--) {
            $this->assertTrue($paginatedVersionList->hasPreviousPage());
            $paginatedVersionList = $paginatedVersionList->getPreviousPage();

            $this->assertInstanceOf(PaginatedResourceUpdateList::class, $paginatedVersionList);
            $this->assertNotEmpty($paginatedVersionList->getResults());
            $this->assertGreaterThan(1, $paginatedVersionList->getHits());

            $this->assertEquals($firstVersionOfPages[$i]->getId(), $paginatedVersionList[0]->getId());

            foreach ($paginatedVersionList as $resourceUpdate) {
                $this->assertNotNull($resourceUpdate);
                $this->assertInstanceOf(ResourceUpdate::class, $resourceUpdate);
            }
        }
        $this->assertFalse($paginatedVersionList->hasPreviousPage());
    }

    public function testGetResourcesByAuthor(): void
    {
        $paginatedResourceList = $this->apiClient->getResourcesByAuthor(6643);
        $this->assertFalse($paginatedResourceList->hasPreviousPage());

        $firstResourceOfPages = [];
        for ($i = 0; $i < 3; $i++) {
            $this->assertInstanceOf(PaginatedAuthorResourceList::class, $paginatedResourceList);
            $this->assertNotEmpty($paginatedResourceList->getResults());
            $this->assertGreaterThan(1, $paginatedResourceList->getHits());

            $firstResourceOfPages[$i] = $paginatedResourceList[0];

            foreach ($paginatedResourceList as $resource) {
                $this->assertNotNull($resource);
                $this->assertInstanceOf(Resource::class, $resource);
            }

            $paginatedResourceList = $paginatedResourceList->getNextPage();
        }

        for ($i = 2; $i >= 0; $i--) {
            $this->assertTrue($paginatedResourceList->hasPreviousPage());
            $paginatedResourceList = $paginatedResourceList->getPreviousPage();

            $this->assertInstanceOf(PaginatedAuthorResourceList::class, $paginatedResourceList);
            $this->assertNotEmpty($paginatedResourceList->getResults());
            $this->assertGreaterThan(1, $paginatedResourceList->getHits());

            $this->assertEquals($firstResourceOfPages[$i]->getId(), $paginatedResourceList[0]->getId());

            foreach ($paginatedResourceList as $resource) {
                $this->assertNotNull($resource);
                $this->assertInstanceOf(Resource::class, $resource);
            }
        }
        $this->assertFalse($paginatedResourceList->hasPreviousPage());
    }

    #[TestWith([Category::BUNGEE_SPIGOT], Category::BUNGEE_SPIGOT->name)]
    #[TestWith([Category::BUNGEE_SPIGOT_TRANSPORTATION], Category::BUNGEE_SPIGOT_TRANSPORTATION->name)]
    #[TestWith([Category::BUNGEE_SPIGOT_CHAT], Category::BUNGEE_SPIGOT_CHAT->name)]
    #[TestWith([Category::BUNGEE_SPIGOT_TOOLS_AND_UTILITIES], Category::BUNGEE_SPIGOT_TOOLS_AND_UTILITIES->name)]
    #[TestWith([Category::BUNGEE_SPIGOT_MISC], Category::BUNGEE_SPIGOT_MISC->name)]
    #[TestWith([Category::BUNGEE_PROXY], Category::BUNGEE_PROXY->name)]
    #[TestWith([Category::BUNGEE_PROXY_LIBRARIES_AND_APIS], Category::BUNGEE_PROXY_LIBRARIES_AND_APIS->name)]
    #[TestWith([Category::BUNGEE_PROXY_TRANSPORTATION], Category::BUNGEE_PROXY_TRANSPORTATION->name)]
    #[TestWith([Category::BUNGEE_PROXY_CHAT], Category::BUNGEE_PROXY_CHAT->name)]
    #[TestWith([Category::BUNGEE_PROXY_TOOLS_AND_UTILITIES], Category::BUNGEE_PROXY_TOOLS_AND_UTILITIES->name)]
    #[TestWith([Category::BUNGEE_PROXY_MISC], Category::BUNGEE_PROXY_MISC->name)]
    #[TestWith([Category::SPIGOT], Category::SPIGOT->name)]
    #[TestWith([Category::SPIGOT_CHAT], Category::SPIGOT_CHAT->name)]
    #[TestWith([Category::SPIGOT_TOOLS_AND_UTILITIES], Category::SPIGOT_TOOLS_AND_UTILITIES->name)]
    #[TestWith([Category::SPIGOT_MISC], Category::SPIGOT_MISC->name)]
    #[TestWith([Category::SPIGOT_FUN], Category::SPIGOT_FUN->name)]
    #[TestWith([Category::SPIGOT_WORLD_MANAGEMENT], Category::SPIGOT_WORLD_MANAGEMENT->name)]
    #[TestWith([Category::SPIGOT_MECHANICS], Category::SPIGOT_MECHANICS->name)]
    #[TestWith([Category::SPIGOT_ECONOMY], Category::SPIGOT_ECONOMY->name)]
    #[TestWith([Category::SPIGOT_GAME_MODE], Category::SPIGOT_GAME_MODE->name)]
    #[TestWith([Category::SPIGOT_SKRIPT], Category::SPIGOT_SKRIPT->name)]
    #[TestWith([Category::SPIGOT_LIBRARIES_AND_APIS], Category::SPIGOT_LIBRARIES_AND_APIS->name)]
    //#[TestWith([Category::SPIGOT_NO_RATING], Category::SPIGOT_NO_RATING->name)] -> no data in this category
    #[TestWith([Category::STANDALONE], Category::STANDALONE->name)]
    #[TestWith([Category::PREMIUM], Category::PREMIUM->name)]
    #[TestWith([Category::UNIVERSAL], Category::UNIVERSAL->name)]
    #[TestWith([Category::WEB], Category::WEB->name)]
    #[TestWith([Category::TRIAL_DATA_PACK], Category::TRIAL_DATA_PACK->name)]
    public function testListResourcesForCategory(Category $category): void
    {
        // only the first page is requested for each category to keep the number of requests low,
        // pagination is tested in testListResourcesForCategoryPagination
        $paginatedResourceList = $this->apiClient->listResourcesForCategory($category);
        $this->assertInstanceOf(PaginatedCategoryResourceList::class, $paginatedResourceList);
        $this->assertFalse($paginatedResourceList->hasPreviousPage());
        $this->assertNotEmpty($paginatedResourceList->getResults());
        $this->assertGreaterThan(1, $paginatedResourceList->getHits());

        foreach ($paginatedResourceList as $resource) {
            $this->assertNotNull($resource);
            $this->assertInstanceOf(Resource::class, $resource);
        }
    }

    public function testListResourcesForCategoryPagination(): void
    {
        $paginatedResourceList = $this->apiClient->listResourcesForCategory(Category::SPIGOT);
        $this->assertFalse($paginatedResourceList->hasPreviousPage());

        $firstResourceOfPages = [];
        for ($i = 0; $i < 3; $i++) {
            $this->assertInstanceOf(PaginatedCategoryResourceList::class, $paginatedResourceList);
            $this->assertNotEmpty($paginatedResourceList->getResults());
            $this->assertGreaterThan(1, $paginatedResourceList->getHits());

            $firstResourceOfPages[$i] = $paginatedResourceList[0];

            foreach ($paginatedResourceList as $resource) {
                $this->assertNotNull($resource);
                $this->assertInstanceOf(Resource::class, $resource);
            }

            $paginatedResourceList = $paginatedResourceList->getNextPage();
        }

        for ($i = 2; $i >= 0; $i--) {
            $this->assertTrue($paginatedResourceList->hasPreviousPage());
            $paginatedResourceList = $paginatedResourceList->getPreviousPage();

            $this->assertInstanceOf(PaginatedCategoryResourceList::class, $paginatedResourceList);
            $this->assertNotEmpty($paginatedResourceList->getResults());
            $this->assertGreaterThan(1, $paginatedResourceList->getHits());

            $this->assertEquals($firstResourceOfPages[$i]->getId(), $paginatedResourceList[0]->getId());

            foreach ($paginatedResourceList as $resource) {
                $this->assertNotNull($resource);
                $this->assertInstanceOf(Resource::class, $resource);
            }
        }
        $this->assertFalse($paginatedResourceList->hasPreviousPage());
    }

    /**
     * @throws ApiException
     */
    public function testGetResource(): void
    {
        $resource = $this->apiClient->getResource(2);
        $this->assertNotNull($resource);
        $this->assertEquals("HubKick", $resource->getTitle());
        $this->assertEquals("Send players to lobby on kick. /lobby / hub", $resource->getTag());
        $this->assertEquals(1364368470, $resource->getFirstRelease());
    }

    /**
     * @throws ApiException
     */
    public function testGetResourceUpdatesFromResource(): void
    {
        $resource = $this->apiClient->getResource(2);

        $resourceUpdates = $resource->fetchResourceUpdates();
        $this->assertNotNull($resourceUpdates);
        $this->assertNotEmpty($resourceUpdates);
        foreach ($resourceUpdates as $resourceUpdate) {
            $this->assertNotNull($resourceUpdate);
            $this->assertInstanceOf(ResourceUpdate::class, $resourceUpdate);
            $this->assertEquals($resource, $resourceUpdate->fetchResource());
        }
    }

    /**
     * @throws ApiException
     */
    public function testGetResourceUpdate(): void
    {
        // PlaceholderAPI by HelpChat
        $resourceUpdate = $this->apiClient->getResourceUpdate(352711);
        $this->assertNotNull($resourceUpdate);
        $this->assertEquals("2.10.9 back to normal", $resourceUpdate->getTitle());
        $this->assertEquals(352711, $resourceUpdate->getId());
        $this->assertEquals(6245, $resourceUpdate->getResourceId());
    }

    /**
     * @throws ApiException
     */
    public function testGetAuthor(): void
    {
        $author = $this->apiClient->getAuthor(100356);
        $this->assertNotNull($author);
        $this->assertEquals("Luck", $author->getUsername());
    }

    /**
     * @throws ApiException
     */
    public function testFindAuthor(): void
    {
        $author = $this->apiClient->findAuthor("Luck");
        $this->assertNotNull($author);
        $this->assertEquals("Luck", $author->getUsername());
        $this->assertEquals(100356, $author->getId());
    }

}