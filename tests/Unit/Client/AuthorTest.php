<?php

namespace Aternos\SpigotApi\Tests\Unit\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\Author;
use Aternos\SpigotApi\Model\Author as AuthorModel;
use Aternos\SpigotApi\Tests\TestCase;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;

class AuthorTest extends TestCase
{
    protected function getAuthorModel(): AuthorModel
    {
        return new AuthorModel([
            "id" => 100356,
            "username" => "Luck",
            "resource_count" => 4,
            "identities" => [],
            "avatar" => "https://www.spigotmc.org/data/avatars/l/100/100356.jpg?1655500321",
            "last_activity" => 1759349337
        ]);
    }

    public function testExtendsModel(): void
    {
        $author = new Author($this->apiClient, $this->getAuthorModel());

        $this->assertInstanceOf(AuthorModel::class, $author);
        $this->assertSame($this->getAuthorModel()->getUsername(), $author->getUsername());
        $this->assertSame($this->getAuthorModel()->getId(), $author->getId());
    }

    /**
     * @throws ApiException
     */
    public function testFetchResources(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/getResourcesByAuthor.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));
        $author = new Author($this->apiClient, $this->getAuthorModel());

        $resources = $author->fetchResources();
        $this->assertNotNull($resources);
        $this->assertNotEmpty($resources);

        foreach ($resources as $resource) {
            $this->assertValidResource($resource);
            $this->assertEquals($author->getId(), $resource->getAuthor()->getId());
        }
    }
}