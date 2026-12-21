<?php

namespace Aternos\SpigotApi\Tests\Unit\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\Author;
use Aternos\SpigotApi\Client\Category;
use Aternos\SpigotApi\Client\ResourceOrder;
use Aternos\SpigotApi\Client\ResourceUpdateOrder;
use Aternos\SpigotApi\Client\SortDirection;
use Aternos\SpigotApi\Model\Author as AuthorModel;
use Aternos\SpigotApi\Tests\TestCase;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Query;
use GuzzleHttp\Psr7\Response;

class LimitParameterTest extends TestCase
{
    /**
     * @var array{request: \Psr\Http\Message\RequestInterface}[] requests sent by the client
     */
    protected array $history = [];

    /**
     * Answer every request with the given fixture and record the requests in {@see $history}.
     *
     * @param string $fixture name of the fixture file without extension
     * @param int $responseCount number of requests that will be answered
     * @return void
     */
    protected function respondWith(string $fixture, int $responseCount = 1): void
    {
        $responses = [];
        for ($i = 0; $i < $responseCount; $i++) {
            $responses[] = new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/" . $fixture . ".json"));
        }

        $this->history = [];
        $handlerStack = HandlerStack::create(new MockHandler($responses));
        $handlerStack->push(Middleware::history($this->history));
        $this->apiClient->setHttpClient(new Client(['handler' => $handlerStack]));
    }

    /**
     * @param int $requestIndex
     * @return array<string, string> query parameters of the request
     */
    protected function getQueryParameters(int $requestIndex = 0): array
    {
        return Query::parse($this->history[$requestIndex]['request']->getUri()->getQuery());
    }

    /**
     * @throws ApiException
     */
    public function testListResourcesWithoutLimitDoesNotSendLimit(): void
    {
        $this->respondWith("listResources");

        $this->apiClient->listResources();

        $this->assertArrayNotHasKey("limit", $this->getQueryParameters());
    }

    /**
     * Page and limit come first, order and direction after them.
     *
     * @throws ApiException
     */
    public function testListResourcesTakesLimitBeforeOrderAndDirection(): void
    {
        $this->respondWith("listResources", 2);

        $this->apiClient->listResources(1, 5, ResourceOrder::DOWNLOAD_COUNT, SortDirection::DESC)->getNextPage();

        foreach ([0, 1] as $requestIndex) {
            $queryParameters = $this->getQueryParameters($requestIndex);
            $this->assertEquals("5", $queryParameters["limit"]);
            $this->assertEquals("download_count", $queryParameters["order"]);
            $this->assertEquals("desc", $queryParameters["direction"]);
        }
    }

    /**
     * @throws ApiException
     */
    public function testGetResourceUpdatesTakesLimitBeforeOrderAndDirection(): void
    {
        $this->respondWith("getResourceUpdates", 2);

        $this->apiClient->getResourceUpdates(2, 1, 3, ResourceUpdateOrder::POST_DATE, SortDirection::DESC)->getNextPage();

        foreach ([0, 1] as $requestIndex) {
            $queryParameters = $this->getQueryParameters($requestIndex);
            $this->assertEquals("3", $queryParameters["limit"]);
            $this->assertEquals("post_date", $queryParameters["order"]);
            $this->assertEquals("desc", $queryParameters["direction"]);
        }
    }

    /**
     * @throws ApiException
     */
    public function testListResourcesSendsLimitAndKeepsItForTheNextPage(): void
    {
        $this->respondWith("listResources", 2);

        $this->apiClient->listResources(1, limit: 5)->getNextPage();

        $this->assertEquals("5", $this->getQueryParameters(0)["limit"]);
        $this->assertEquals("2", $this->getQueryParameters(1)["page"]);
        $this->assertEquals("5", $this->getQueryParameters(1)["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testListResourcesForCategorySendsLimitAndKeepsItForTheNextPage(): void
    {
        $this->respondWith("listResourcesInSpigotCategory", 2);

        $this->apiClient->listResourcesForCategory(Category::SPIGOT, 1, limit: 20)->getNextPage();

        $this->assertEquals("20", $this->getQueryParameters(0)["limit"]);
        $this->assertEquals("20", $this->getQueryParameters(1)["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testGetResourceUpdatesSendsLimitAndKeepsItForTheNextPage(): void
    {
        $this->respondWith("getResourceUpdates", 2);

        $this->apiClient->getResourceUpdates(2, 1, limit: 3)->getNextPage();

        $this->assertEquals("3", $this->getQueryParameters(0)["limit"]);
        $this->assertEquals("3", $this->getQueryParameters(1)["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testGetResourcesByAuthorSendsLimitAndKeepsItForTheNextPage(): void
    {
        $this->respondWith("getResourcesByAuthor", 2);

        $this->apiClient->getResourcesByAuthor(100356, 1, 15)->getNextPage();

        $this->assertEquals("15", $this->getQueryParameters(0)["limit"]);
        $this->assertEquals("15", $this->getQueryParameters(1)["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testGetResourceVersionsSendsLimitAndKeepsItForTheNextPage(): void
    {
        $this->respondWith("getResourceVersions", 2);

        $this->apiClient->getResourceVersions(57242, 1, limit: 12)->getNextPage();

        $this->assertEquals("12", $this->getQueryParameters(0)["limit"]);
        $this->assertEquals("12", $this->getQueryParameters(1)["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testResourceFetchResourceVersionsSendsLimit(): void
    {
        $this->respondWith("getResource");
        $resource = $this->apiClient->getResource(2);
        $this->respondWith("getResourceVersions");

        $resource->fetchResourceVersions(limit: 8);

        $this->assertEquals("8", $this->getQueryParameters()["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testResourceFetchResourceUpdatesSendsLimit(): void
    {
        $this->respondWith("getResource");
        $resource = $this->apiClient->getResource(2);
        $this->respondWith("getResourceUpdates");

        $resource->fetchResourceUpdates(limit: 7);

        $this->assertEquals("7", $this->getQueryParameters()["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testAuthorFetchResourcesSendsPageAndLimit(): void
    {
        $this->respondWith("getResourcesByAuthor");
        $author = new Author($this->apiClient, new AuthorModel(["id" => 100356, "username" => "Luck"]));

        $author->fetchResources(2, 4);

        $this->assertEquals("2", $this->getQueryParameters()["page"]);
        $this->assertEquals("4", $this->getQueryParameters()["limit"]);
    }
}
