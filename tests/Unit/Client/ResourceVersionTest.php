<?php

namespace Aternos\SpigotApi\Tests\Unit\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\ResourceVersion;
use Aternos\SpigotApi\Model\ResourceVersion as ResourceVersionModel;
use Aternos\SpigotApi\Tests\TestCase;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;

class ResourceVersionTest extends TestCase
{
    protected function getResourceVersionModel(?int $updateId = 227294): ResourceVersionModel
    {
        return new ResourceVersionModel([
            'id' => 224387,
            'resource_id' => 57242,
            'update_id' => $updateId,
            'version' => '1.0.0',
            'download_count' => 458,
            'release_date' => 1527527040,
            'external_download_url' => '',
        ]);
    }

    public function testExtendsModel(): void
    {
        $resourceVersion = new ResourceVersion($this->apiClient, $this->getResourceVersionModel());

        $this->assertInstanceOf(ResourceVersionModel::class, $resourceVersion);
        $this->assertSame("1.0.0", $resourceVersion->getVersion());
        $this->assertSame(224387, $resourceVersion->getId());
    }

    public function testGetProjectId(): void
    {
        $resourceVersion = new ResourceVersion($this->apiClient, $this->getResourceVersionModel());
        $this->assertSame(57242, $resourceVersion->getProjectId());
    }

    public function testHasUpdate(): void
    {
        $this->assertTrue((new ResourceVersion($this->apiClient, $this->getResourceVersionModel()))->hasUpdate());
        $this->assertFalse((new ResourceVersion($this->apiClient, $this->getResourceVersionModel(null)))->hasUpdate());
    }

    /**
     * @throws ApiException
     */
    public function testFetchProject(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/getResource.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));
        $resourceVersion = new ResourceVersion($this->apiClient, $this->getResourceVersionModel());

        $project = $resourceVersion->fetchProject();
        $this->assertSame(57242, $project->getId());
        $this->assertSame("spark", $project->getTitle());
    }

    /**
     * @throws ApiException
     */
    public function testFetchUpdate(): void
    {
        $handler = new MockHandler([
            new Response(200, [], file_get_contents(__DIR__ . "/Fixtures/getResourceUpdate.json")),
        ]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));
        $resourceVersion = new ResourceVersion($this->apiClient, $this->getResourceVersionModel());

        $update = $resourceVersion->fetchUpdate();
        $this->assertNotNull($update);
        $this->assertSame(227294, $update->getId());
        $this->assertSame("spark", $update->getTitle());
    }

    /**
     * @throws ApiException
     */
    public function testFetchUpdateWithoutUpdateSendsNoRequest(): void
    {
        // an empty mock handler throws if a request is sent
        $handler = new MockHandler([]);
        $this->apiClient->setHttpClient(new Client(['handler' => HandlerStack::create($handler)]));
        $resourceVersion = new ResourceVersion($this->apiClient, $this->getResourceVersionModel(null));

        $this->assertNull($resourceVersion->fetchUpdate());
    }
}
