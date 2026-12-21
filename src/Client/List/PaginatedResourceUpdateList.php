<?php

namespace Aternos\SpigotApi\Client\List;

use Aternos\SpigotApi\Client\ResourceUpdate;
use Aternos\SpigotApi\Client\ResourceUpdateOrder;
use Aternos\SpigotApi\Client\SortDirection;
use Aternos\SpigotApi\Client\SpigotAPIClient;
use Aternos\SpigotApi\Model\ResourceUpdate as ResourceUpdateModel;

/**
 * @extends PaginatedList<ResourceUpdate>
 */
class PaginatedResourceUpdateList extends PaginatedList
{

    protected SpigotAPIClient $client;
    protected int $resourceId;
    protected ?ResourceUpdateOrder $order;
    protected ?SortDirection $direction;
    protected ?int $limit;

    /**
     * @param SpigotAPIClient $client
     * @param int $resourceId
     * @param int $page
     * @param ResourceUpdateModel[] $updates
     * @param ResourceUpdateOrder|null $order
     * @param SortDirection|null $direction
     * @param int|null $limit
     */
    public function __construct(
        SpigotAPIClient      $client,
        int                  $resourceId,
        int                  $page,
        array                $updates,
        ?ResourceUpdateOrder $order = null,
        ?SortDirection       $direction = null,
        ?int                 $limit = null,
    )
    {
        $this->client = $client;
        $this->resourceId = $resourceId;
        $this->order = $order;
        $this->direction = $direction;
        $this->limit = $limit;

        $hits = count($updates);
        $wrappedUpdates = array_map(fn(ResourceUpdateModel $update) => new ResourceUpdate($this->client, $update), $updates);

        parent::__construct($page, $hits, $wrappedUpdates);
    }

    public function getPage(int $page): static
    {
        return $this->client->getResourceUpdates($this->resourceId, $page, $this->order, $this->direction, $this->limit);
    }
}
