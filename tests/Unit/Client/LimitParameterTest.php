<?php

namespace Aternos\SpigotApi\Tests\Unit\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\Author;
use Aternos\SpigotApi\Client\Category;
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
    public function testListProjectsWithoutLimitDoesNotSendLimit(): void
    {
        $this->respondWith("listResources");

        $this->apiClient->listProjects();

        $this->assertArrayNotHasKey("limit", $this->getQueryParameters());
    }

    /**
     * @throws ApiException
     */
    public function testListProjectsSendsLimitAndKeepsItForTheNextPage(): void
    {
        $this->respondWith("listResources", 2);

        $this->apiClient->listProjects(1, limit: 5)->getNextPage();

        $this->assertEquals("5", $this->getQueryParameters(0)["limit"]);
        $this->assertEquals("2", $this->getQueryParameters(1)["page"]);
        $this->assertEquals("5", $this->getQueryParameters(1)["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testListProjectsForCategorySendsLimitAndKeepsItForTheNextPage(): void
    {
        $this->respondWith("listResourcesInSpigotCategory", 2);

        $this->apiClient->listProjectsForCategory(Category::SPIGOT, 1, limit: 20)->getNextPage();

        $this->assertEquals("20", $this->getQueryParameters(0)["limit"]);
        $this->assertEquals("20", $this->getQueryParameters(1)["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testGetProjectVersionsSendsLimitAndKeepsItForTheNextPage(): void
    {
        $this->respondWith("getResourceUpdates", 2);

        $this->apiClient->getProjectVersions(2, 1, limit: 3)->getNextPage();

        $this->assertEquals("3", $this->getQueryParameters(0)["limit"]);
        $this->assertEquals("3", $this->getQueryParameters(1)["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testGetAuthorProjectsSendsLimitAndKeepsItForTheNextPage(): void
    {
        $this->respondWith("getResourcesByAuthor", 2);

        $this->apiClient->getAuthorProjects(100356, 1, 15)->getNextPage();

        $this->assertEquals("15", $this->getQueryParameters(0)["limit"]);
        $this->assertEquals("15", $this->getQueryParameters(1)["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testGetProjectResourceVersionsSendsLimitAndKeepsItForTheNextPage(): void
    {
        $this->respondWith("getResourceVersions", 2);

        $this->apiClient->getProjectResourceVersions(57242, 1, limit: 12)->getNextPage();

        $this->assertEquals("12", $this->getQueryParameters(0)["limit"]);
        $this->assertEquals("12", $this->getQueryParameters(1)["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testProjectFetchResourceVersionsSendsLimit(): void
    {
        $this->respondWith("getResource");
        $project = $this->apiClient->getProject(2);
        $this->respondWith("getResourceVersions");

        $project->fetchResourceVersions(limit: 8);

        $this->assertEquals("8", $this->getQueryParameters()["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testProjectFetchVersionsSendsLimit(): void
    {
        $this->respondWith("getResource");
        $project = $this->apiClient->getProject(2);
        $this->respondWith("getResourceUpdates");

        $project->fetchVersions(limit: 7);

        $this->assertEquals("7", $this->getQueryParameters()["limit"]);
    }

    /**
     * @throws ApiException
     */
    public function testAuthorFetchProjectsSendsPageAndLimit(): void
    {
        $this->respondWith("getResourcesByAuthor");
        $author = new Author($this->apiClient, new AuthorModel(["id" => 100356, "username" => "Luck"]));

        $author->fetchProjects(2, 4);

        $this->assertEquals("2", $this->getQueryParameters()["page"]);
        $this->assertEquals("4", $this->getQueryParameters()["limit"]);
    }
}
