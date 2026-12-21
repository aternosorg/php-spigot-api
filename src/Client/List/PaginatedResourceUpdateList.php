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
    protected ?int $limit;
    protected ?ResourceUpdateOrder $order;
    protected ?SortDirection $direction;

    /**
     * @param SpigotAPIClient $client
     * @param int $resourceId
     * @param int $page
     * @param ResourceUpdateModel[] $updates
     * @param int|null $limit
     * @param ResourceUpdateOrder|null $order
     * @param SortDirection|null $direction
     */
    public function __construct(
        SpigotAPIClient      $client,
        int                  $resourceId,
        int                  $page,
        array                $updates,
        ?int                 $limit = null,
        ?ResourceUpdateOrder $order = null,
        ?SortDirection       $direction = null,
    )
    {
        $this->client = $client;
        $this->resourceId = $resourceId;
        $this->limit = $limit;
        $this->order = $order;
        $this->direction = $direction;

        $hits = count($updates);
        $wrappedUpdates = array_map(fn(ResourceUpdateModel $update) => new ResourceUpdate($this->client, $update), $updates);

        parent::__construct($page, $hits, $wrappedUpdates);
    }

    public function getPage(int $page): static
    {
        return $this->client->getResourceUpdates($this->resourceId, $page, $this->limit, $this->order, $this->direction);
    }
}
