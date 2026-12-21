<?php

namespace Aternos\SpigotApi\Tests\Unit\Client\List;

use Aternos\SpigotApi\Client\List\PaginatedResourceList;
use Aternos\SpigotApi\Client\Resource;
use Aternos\SpigotApi\Client\ResourceOrder;
use Aternos\SpigotApi\Client\SortDirection;
use Aternos\SpigotApi\Client\SpigotAPIClient;
use Aternos\SpigotApi\Model\Resource as ResourceModel;
use Aternos\SpigotApi\Tests\TestCase;

class PaginatedResourceListTest extends TestCase
{
    public function testConstructionTransformsResourceModelsToWrappers(): void
    {
        $resources = [
            new ResourceModel(['id' => 1]),
            new ResourceModel(['id' => 2]),
            new ResourceModel(['id' => 3]),
        ];

        $list = new PaginatedResourceList($this->apiClient, 1, $resources);

        $this->assertCount(3, $list);
        $this->assertSame(3, $list->getHits());
        $this->assertInstanceOf(Resource::class, $list[0]);
        $this->assertInstanceOf(Resource::class, $list[1]);
        $this->assertInstanceOf(Resource::class, $list[2]);
    }

    public function testArrayAccessAndIteration(): void
    {
        $resources = [
            new ResourceModel(['id' => 10]),
            new ResourceModel(['id' => 11]),
        ];

        $list = new PaginatedResourceList($this->apiClient, 2, $resources);

        // ArrayAccess
        $this->assertTrue(isset($list[0]));
        $this->assertTrue(isset($list[1]));
        $this->assertFalse(isset($list[2]));

        // Iteration
        $collected = [];
        foreach ($list as $resource) {
            $collected[] = $resource;
        }
        $this->assertCount(2, $collected);
        $this->assertEquals($list[0], $collected[0]);
        $this->assertEquals($list[1], $collected[1]);

        // Rewind + key/valid
        $list->rewind();
        $this->assertTrue($list->valid());
        $this->assertSame(0, $list->key());
        $list->next();
        $this->assertSame(1, $list->key());
    }

    public function testOffsetSetAndUnset(): void
    {
        $list = new PaginatedResourceList($this->apiClient, 1, [new ResourceModel(['id' => 1])]);
        $resource = new Resource($this->apiClient, new ResourceModel(['id' => 2]));

        $list[1] = $resource;
        $this->assertCount(2, $list);
        $this->assertSame($resource, $list[1]);

        unset($list[0]);
        $this->assertCount(1, $list);
        $this->assertFalse(isset($list[0]));
        $this->assertSame($resource, $list[1]);
    }

    public function testGetNextPageUsesClient(): void
    {
        $mockedApiClient = $this->createMock(SpigotAPIClient::class);

        $page1 = new PaginatedResourceList($mockedApiClient, 1, [new ResourceModel(['id' => 1])]);
        $page2 = new PaginatedResourceList($mockedApiClient, 2, [new ResourceModel(['id' => 2])]);

        $mockedApiClient->expects($this->once())
            ->method('listResources')
            ->with(2)
            ->willReturn($page2);

        $next = $page1->getNextPage();
        $this->assertSame($page2, $next);
    }

    public function testGetPreviousPage(): void
    {
        $mockedApiClient = $this->createMock(SpigotAPIClient::class);

        $page1 = new PaginatedResourceList($mockedApiClient, 1, [new ResourceModel(['id' => 1])]);
        $this->assertFalse($page1->hasPreviousPage());
        $this->assertNull($page1->getPreviousPage());

        $page2 = new PaginatedResourceList($mockedApiClient, 2, [new ResourceModel(['id' => 2])]);

        $mockedApiClient->expects($this->once())
            ->method('listResources')
            ->with(1)
            ->willReturn($page1);

        $previous = $page2->getPreviousPage();
        $this->assertSame($page1, $previous);
    }

    public function testGetResultsFromFollowingPagesAggregatesUntilEmptyPage(): void
    {
        $mockedApiClient = $this->createMock(SpigotAPIClient::class);

        $page1 = new PaginatedResourceList($mockedApiClient, 1, [new ResourceModel(['id' => 10])]);
        $page2 = new PaginatedResourceList($mockedApiClient, 2, [
            new ResourceModel(['id' => 20]),
            new ResourceModel(['id' => 21]),
        ]);
        // Empty page (hits = 0) stops the aggregation loop
        $page3 = new PaginatedResourceList($mockedApiClient, 3, []);

        $mockedApiClient->expects($this->exactly(2))
            ->method('listResources')
            ->willReturnOnConsecutiveCalls($page2, $page3);

        $all = $page1->getResultsFromFollowingPages();
        $this->assertCount(3, $all); // 1 from page1 + 2 from page2
        $this->assertContainsOnlyInstancesOf(Resource::class, $all);
    }

    public function testGetNextPageKeepsOrder(): void
    {
        $mockedApiClient = $this->createMock(SpigotAPIClient::class);

        $page1 = new PaginatedResourceList($mockedApiClient, 1, [new ResourceModel(['id' => 1])], null, ResourceOrder::DOWNLOAD_COUNT, SortDirection::DESC);
        $page2 = new PaginatedResourceList($mockedApiClient, 2, [new ResourceModel(['id' => 2])], null, ResourceOrder::DOWNLOAD_COUNT, SortDirection::DESC);

        $mockedApiClient->expects($this->once())
            ->method('listResources')
            ->with(2, null, ResourceOrder::DOWNLOAD_COUNT, SortDirection::DESC)
            ->willReturn($page2);

        $this->assertSame($page2, $page1->getNextPage());
    }
}