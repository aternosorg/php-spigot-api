<?php

namespace Aternos\SpigotApi\Tests\Unit\Client\List;

use Aternos\SpigotApi\Client\List\PaginatedResourceVersionList;
use Aternos\SpigotApi\Client\ResourceVersion;
use Aternos\SpigotApi\Client\ResourceVersionOrder;
use Aternos\SpigotApi\Client\SortDirection;
use Aternos\SpigotApi\Client\SpigotAPIClient;
use Aternos\SpigotApi\Model\ResourceVersion as ResourceVersionModel;
use Aternos\SpigotApi\Tests\TestCase;

class PaginatedResourceVersionListTest extends TestCase
{
    public function testConstructionWrapsResourceVersions(): void
    {
        $resourceVersions = [
            new ResourceVersionModel(['id' => 1, 'resource_id' => 100]),
            new ResourceVersionModel(['id' => 2, 'resource_id' => 100]),
        ];

        $list = new PaginatedResourceVersionList($this->apiClient, 100, 1, $resourceVersions);

        $this->assertCount(2, $list);
        $this->assertSame(2, $list->getHits());
        $this->assertContainsOnlyInstancesOf(ResourceVersion::class, $list->getResults());
    }

    public function testGetNextPageKeepsOrder(): void
    {
        $mockedApiClient = $this->createMock(SpigotAPIClient::class);

        $page1 = new PaginatedResourceVersionList($mockedApiClient, 100, 1, [new ResourceVersionModel(['id' => 1, 'resource_id' => 100])], null, ResourceVersionOrder::RELEASE_DATE, SortDirection::DESC);
        $page2 = new PaginatedResourceVersionList($mockedApiClient, 100, 2, [new ResourceVersionModel(['id' => 2, 'resource_id' => 100])], null, ResourceVersionOrder::RELEASE_DATE, SortDirection::DESC);

        $mockedApiClient->expects($this->once())
            ->method('getResourceVersions')
            ->with(100, 2, null, ResourceVersionOrder::RELEASE_DATE, SortDirection::DESC)
            ->willReturn($page2);

        $this->assertSame($page2, $page1->getNextPage());
    }

    public function testGetResultsFromFollowingPagesAggregatesUntilEmptyPage(): void
    {
        $mockedApiClient = $this->createMock(SpigotAPIClient::class);

        $page1 = new PaginatedResourceVersionList($mockedApiClient, 100, 1, [new ResourceVersionModel(['id' => 10, 'resource_id' => 100])]);
        $page2 = new PaginatedResourceVersionList($mockedApiClient, 100, 2, [new ResourceVersionModel(['id' => 20, 'resource_id' => 100])]);
        $page3 = new PaginatedResourceVersionList($mockedApiClient, 100, 3, []);

        $mockedApiClient->expects($this->exactly(2))
            ->method('getResourceVersions')
            ->willReturnOnConsecutiveCalls($page2, $page3);

        $this->assertCount(2, $page1->getResultsFromFollowingPages());
    }
}
