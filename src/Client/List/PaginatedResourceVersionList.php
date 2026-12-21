<?php

namespace Aternos\SpigotApi\Client\List;

use Aternos\SpigotApi\Client\ResourceVersion;
use Aternos\SpigotApi\Client\ResourceVersionOrder;
use Aternos\SpigotApi\Client\SortDirection;
use Aternos\SpigotApi\Client\SpigotAPIClient;
use Aternos\SpigotApi\Model\ResourceVersion as ResourceVersionModel;

/**
 * @extends PaginatedList<ResourceVersion>
 */
class PaginatedResourceVersionList extends PaginatedList
{

    protected SpigotAPIClient $client;
    protected int $resourceId;
    protected ?int $limit;
    protected ?ResourceVersionOrder $order;
    protected ?SortDirection $direction;

    /**
     * @param SpigotAPIClient $client
     * @param int $resourceId
     * @param int $page
     * @param ResourceVersionModel[] $resourceVersions
     * @param int|null $limit
     * @param ResourceVersionOrder|null $order
     * @param SortDirection|null $direction
     */
    public function __construct(
        SpigotAPIClient       $client,
        int                   $resourceId,
        int                   $page,
        array                 $resourceVersions,
        ?int                  $limit = null,
        ?ResourceVersionOrder $order = null,
        ?SortDirection        $direction = null,
    )
    {
        $this->client = $client;
        $this->resourceId = $resourceId;
        $this->limit = $limit;
        $this->order = $order;
        $this->direction = $direction;

        $hits = count($resourceVersions);
        $wrappedVersions = array_map(
            fn(ResourceVersionModel $resourceVersion) => new ResourceVersion($this->client, $resourceVersion),
            $resourceVersions
        );

        parent::__construct($page, $hits, $wrappedVersions);
    }

    public function getPage(int $page): static
    {
        return $this->client->getResourceVersions($this->resourceId, $page, $this->limit, $this->order, $this->direction);
    }
}
