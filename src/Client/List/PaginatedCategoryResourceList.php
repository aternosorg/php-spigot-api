<?php

namespace Aternos\SpigotApi\Client\List;

use Aternos\SpigotApi\Client\Category;
use Aternos\SpigotApi\Client\Resource;
use Aternos\SpigotApi\Client\ResourceOrder;
use Aternos\SpigotApi\Client\SortDirection;
use Aternos\SpigotApi\Client\SpigotAPIClient;
use Aternos\SpigotApi\Model\Resource as ResourceModel;

/**
 * @extends PaginatedList<Resource>
 */
class PaginatedCategoryResourceList extends PaginatedList
{

    protected SpigotAPIClient $client;
    protected Category $category;
    protected ?ResourceOrder $order;
    protected ?SortDirection $direction;
    protected ?int $limit;

    /**
     * @param SpigotAPIClient $client
     * @param Category $category
     * @param int $page
     * @param ResourceModel[] $resources
     * @param ResourceOrder|null $order
     * @param SortDirection|null $direction
     * @param int|null $limit
     */
    public function __construct(
        SpigotAPIClient $client,
        Category        $category,
        int             $page,
        array           $resources,
        ?ResourceOrder  $order = null,
        ?SortDirection  $direction = null,
        ?int            $limit = null,
    )
    {
        $this->client = $client;
        $this->category = $category;
        $this->order = $order;
        $this->direction = $direction;
        $this->limit = $limit;

        $hits = count($resources);
        $wrappedResources = array_map(fn(ResourceModel $resource) => new Resource($this->client, $resource), $resources);

        parent::__construct($page, $hits, $wrappedResources);
    }

    public function getPage(int $page): static
    {
        return $this->client->listResourcesForCategory($this->category, $page, $this->order, $this->direction, $this->limit);
    }
}
