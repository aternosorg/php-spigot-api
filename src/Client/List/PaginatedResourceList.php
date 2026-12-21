<?php

namespace Aternos\SpigotApi\Client\List;

use Aternos\SpigotApi\Client\Resource;
use Aternos\SpigotApi\Client\ResourceOrder;
use Aternos\SpigotApi\Client\SortDirection;
use Aternos\SpigotApi\Client\SpigotAPIClient;
use Aternos\SpigotApi\Model\Resource as ResourceModel;

/**
 * @extends PaginatedList<Resource>
 */
class PaginatedResourceList extends PaginatedList
{

    protected SpigotAPIClient $client;
    protected ?ResourceOrder $order;
    protected ?SortDirection $direction;
    protected ?int $limit;

    /**
     * @param SpigotAPIClient $client
     * @param int $page
     * @param ResourceModel[] $resources
     * @param ResourceOrder|null $order
     * @param SortDirection|null $direction
     * @param int|null $limit
     */
    public function __construct(
        SpigotAPIClient $client,
        int             $page,
        array           $resources,
        ?ResourceOrder  $order = null,
        ?SortDirection  $direction = null,
        ?int            $limit = null,
    )
    {
        $this->client = $client;
        $this->order = $order;
        $this->direction = $direction;
        $this->limit = $limit;

        $hits = count($resources);
        $wrappedResources = array_map(fn(ResourceModel $resource) => new Resource($this->client, $resource), $resources);

        parent::__construct($page, $hits, $wrappedResources);
    }

    public function getPage(int $page): static
    {
        return $this->client->listResources($page, $this->order, $this->direction, $this->limit);
    }
}
