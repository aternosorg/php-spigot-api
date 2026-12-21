<?php

namespace Aternos\SpigotApi\Tests\Unit\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\Category;
use Aternos\SpigotApi\Client\ResourceOrder;
use Aternos\SpigotApi\Client\ResourceUpdateOrder;
use Aternos\SpigotApi\Client\ResourceVersionOrder;
use Aternos\SpigotApi\Client\SortDirection;
use Aternos\SpigotApi\Tests\TestCase;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Query;
use GuzzleHttp\Psr7\Response;

class ClientTest extends TestCase
{
    /**
     * @throws ApiException
     */
    public function testListResources(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/listResources.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));

        $resourceList = $this->apiClient->listResources(1);
        $this->assertValidPaginatedList($resourceList);

        foreach ($resourceList as $resource) {
            $this->assertValidResource($resource);
        }
    }

    /**
     * @throws ApiException
     */
    public function testListResourcesForCategory(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/listResourcesInSpigotCategory.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));

        $resourceList = $this->apiClient->listResourcesForCategory(Category::SPIGOT, 1);
        $this->assertValidPaginatedList($resourceList);

        foreach ($resourceList as $resource) {
            $this->assertValidResource($resource);
            $this->assertEquals(Category::SPIGOT->value, $resource->getCategory()->getId());
        }
    }

    /**
     * @throws ApiException
     */
    public function testGetResource(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/getResource.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));

        $resource = $this->apiClient->getResource(2);
        $this->assertNotNull($resource);
        $this->assertValidResource($resource);
        $this->assertEquals("spark", $resource->getTitle());
    }

    /**
     * @throws ApiException
     */
    public function testGetResourceUpdate(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/getResourceUpdate.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));

        $resourceUpdate = $this->apiClient->getResourceUpdate(352711);
        $this->assertNotNull($resourceUpdate);
        $this->assertValidResourceUpdate($resourceUpdate);
        $this->assertEquals("spark", $resourceUpdate->getTitle());
        $this->assertEquals(227294, $resourceUpdate->getId());
        $this->assertEquals(57242, $resourceUpdate->getResourceId());
    }

    /**
     * @throws ApiException
     */
    public function testGetResourceUpdates(): void
    {
        $resourceUpdates = $this->apiClient->getResourceUpdates(2);
        $this->assertNotNull($resourceUpdates);
        $this->assertNotEmpty($resourceUpdates);
        $this->assertValidPaginatedList($resourceUpdates);

        foreach ($resourceUpdates as $resourceUpdate) {
            $this->assertValidResourceUpdate($resourceUpdate);
            $this->assertEquals(2, $resourceUpdate->getResourceId());
        }
    }

    /**
     * @throws ApiException
     */
    public function testGetAuthor(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/getAuthor.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));

        $user = $this->apiClient->getAuthor(1);
        $this->assertNotNull($user);
        $this->assertEquals("Luck", $user->getUsername());
    }

    /**
     * @throws ApiException
     */
    public function testFindAuthor(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/findAuthor.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));

        $user = $this->apiClient->findAuthor("Luck");
        $this->assertNotNull($user);
        $this->assertEquals("Luck", $user->getUsername());
        $this->assertEquals(100356, $user->getId());
    }

    /**
     * @throws ApiException
     */
    public function testGetResourcesByAuthor(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/getResourcesByAuthor.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));

        $resourceList = $this->apiClient->getResourcesByAuthor(100356);
        $this->assertNotNull($resourceList);
        $this->assertNotEmpty($resourceList);
        $this->assertValidPaginatedList($resourceList);

        foreach ($resourceList as $resource) {
            $this->assertValidResource($resource);
            $this->assertEquals(100356, $resource->getAuthor()->getId());
        }
    }

    /**
     * @throws ApiException
     */
    public function testListResourcesWithoutOrderDoesNotSendOrderParameters(): void
    {
        $history = [];
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/listResources.json")),
        ]);
        $handlerStack = HandlerStack::create($handler);
        $handlerStack->push(Middleware::history($history));
        $this->apiClient->setHttpClient(new Client(['handler' => $handlerStack]));

        $this->apiClient->listResources();

        $request = $history[0]['request'];
        $queryParameters = Query::parse($request->getUri()->getQuery());
        $this->assertArrayNotHasKey("order", $queryParameters);
        $this->assertArrayNotHasKey("direction", $queryParameters);
    }

    /**
     * @throws ApiException
     */
    public function testListResourcesWithOrder(): void
    {
        $history = [];
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/listResources.json")),
        ]);
        $handlerStack = HandlerStack::create($handler);
        $handlerStack->push(Middleware::history($history));
        $this->apiClient->setHttpClient(new Client(['handler' => $handlerStack]));

        $resourceList = $this->apiClient->listResources(2, order: ResourceOrder::DOWNLOAD_COUNT, direction: SortDirection::DESC);
        $this->assertValidPaginatedList($resourceList);

        $request = $history[0]['request'];
        $queryParameters = Query::parse($request->getUri()->getQuery());
        $this->assertEquals("2", $queryParameters["page"]);
        $this->assertEquals("download_count", $queryParameters["order"]);
        $this->assertEquals("desc", $queryParameters["direction"]);
    }

    /**
     * @throws ApiException
     */
    public function testListResourcesForCategoryWithOrder(): void
    {
        $history = [];
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/listResourcesInSpigotCategory.json")),
        ]);
        $handlerStack = HandlerStack::create($handler);
        $handlerStack->push(Middleware::history($history));
        $this->apiClient->setHttpClient(new Client(['handler' => $handlerStack]));

        $resourceList = $this->apiClient->listResourcesForCategory(Category::SPIGOT, 1, order: ResourceOrder::LAST_UPDATE, direction: SortDirection::ASC);
        $this->assertValidPaginatedList($resourceList);

        $request = $history[0]['request'];
        $queryParameters = Query::parse($request->getUri()->getQuery());
        $this->assertEquals(Category::SPIGOT->value, $queryParameters["category"]);
        $this->assertEquals("last_update", $queryParameters["order"]);
        $this->assertEquals("asc", $queryParameters["direction"]);
    }

    /**
     * @throws ApiException
     */
    public function testGetResourceUpdatesWithOrder(): void
    {
        $history = [];
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/getResourceUpdates.json")),
        ]);
        $handlerStack = HandlerStack::create($handler);
        $handlerStack->push(Middleware::history($history));
        $this->apiClient->setHttpClient(new Client(['handler' => $handlerStack]));

        $resourceUpdates = $this->apiClient->getResourceUpdates(2, 1, order: ResourceUpdateOrder::POST_DATE, direction: SortDirection::DESC);
        $this->assertValidPaginatedList($resourceUpdates);

        $request = $history[0]['request'];
        $queryParameters = Query::parse($request->getUri()->getQuery());
        $this->assertEquals("2", $queryParameters["id"]);
        $this->assertEquals("post_date", $queryParameters["order"]);
        $this->assertEquals("desc", $queryParameters["direction"]);
    }

    /**
     * @throws ApiException
     */
    public function testGetResourceVersion(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/getResourceVersion.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));

        $resourceVersion = $this->apiClient->getResourceVersion(348709);
        $this->assertSame(348709, $resourceVersion->getId());
        $this->assertSame(6245, $resourceVersion->getResourceId());
        $this->assertSame(352711, $resourceVersion->getUpdateId());
        $this->assertSame("2.10.9", $resourceVersion->getVersion());
        $this->assertSame(282429, $resourceVersion->getDownloadCount());
        $this->assertSame(1596535200, $resourceVersion->getReleaseDate());
        $this->assertSame("", $resourceVersion->getExternalDownloadUrl());
    }

    /**
     * @throws ApiException
     */
    public function testGetResourceVersions(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/getResourceVersions.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));

        $resourceVersions = $this->apiClient->getResourceVersions(57242);
        $this->assertValidPaginatedList($resourceVersions);
        $this->assertCount(2, $resourceVersions);
        $this->assertTrue($resourceVersions[0]->hasUpdate());
        $this->assertNull($resourceVersions[1]->getUpdateId());

        foreach ($resourceVersions as $resourceVersion) {
            $this->assertSame(57242, $resourceVersion->getResourceId());
        }
    }

    /**
     * @throws ApiException
     */
    public function testGetResourceVersionsWithOrder(): void
    {
        $history = [];
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/getResourceVersions.json")),
        ]);
        $handlerStack = HandlerStack::create($handler);
        $handlerStack->push(Middleware::history($history));
        $this->apiClient->setHttpClient(new Client(['handler' => $handlerStack]));

        $this->apiClient->getResourceVersions(57242, 2, order: ResourceVersionOrder::RELEASE_DATE, direction: SortDirection::DESC);

        $request = $history[0]['request'];
        $queryParameters = Query::parse($request->getUri()->getQuery());
        $this->assertEquals("getResourceVersions", $queryParameters["action"]);
        $this->assertEquals("57242", $queryParameters["id"]);
        $this->assertEquals("2", $queryParameters["page"]);
        $this->assertEquals("release_date", $queryParameters["order"]);
        $this->assertEquals("desc", $queryParameters["direction"]);
    }
}
