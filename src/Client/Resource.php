<?php

namespace Aternos\SpigotApi\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\List\PaginatedResourceUpdateList;
use Aternos\SpigotApi\Client\List\PaginatedResourceVersionList;
use Aternos\SpigotApi\Model\Resource as ResourceModel;

class Resource extends ResourceModel
{

    public function __construct(
        protected SpigotAPIClient $client,
        ResourceModel             $data
    )
    {
        parent::__construct($data->container);
    }

    /**
     * Get the ID of the resource.
     *
     * @return int
     */
    public function getId(): int
    {
        return intval(parent::getId());
    }

    /**
     * Get the category of the resource.
     *
     * @return Category
     */
    public function getCategoryType(): Category
    {
        return Category::from($this->getCategory()->getId());
    }

    /**
     * Fetch the author of this resource from the API.
     *
     * This sends a request to the SpigotMC API every time it is called.
     *
     * @return Author
     * @throws ApiException
     */
    public function fetchAuthor(): Author
    {
        return $this->client->getAuthor($this->getAuthor()->getId());
    }

    /**
     * Fetch the resource updates of this resource from the API (paginated).
     *
     * This sends a request to the SpigotMC API every time it is called.
     *
     * @param int $page
     * @param ResourceUpdateOrder|null $order Field to order the results by. When null, the API default (id) is used.
     * @param SortDirection|null $direction Direction to order the results by. When null, the API default (asc) is used.
     * @param int|null $limit Number of results per page, from 1 to 20. When null, the API default (10) is used.
     * @return PaginatedResourceUpdateList
     * @throws ApiException
     */
    public function fetchResourceUpdates(
        int                  $page = 1,
        ?ResourceUpdateOrder $order = null,
        ?SortDirection       $direction = null,
        ?int                 $limit = null,
    ): PaginatedResourceUpdateList
    {
        return $this->client->getResourceUpdates($this->getId(), $page, $order, $direction, $limit);
    }

    /**
     * Fetch the resource versions of this resource from the API (paginated), including versions without an update.
     *
     * This sends a request to the SpigotMC API every time it is called.
     *
     * @param int $page
     * @param ResourceVersionOrder|null $order Field to order the results by. When null, the API default (id) is used.
     * @param SortDirection|null $direction Direction to order the results by. When null, the API default (asc) is used.
     * @param int|null $limit Number of results per page, from 1 to 20. When null, the API default (10) is used.
     * @return PaginatedResourceVersionList
     * @throws ApiException
     */
    public function fetchResourceVersions(
        int                   $page = 1,
        ?ResourceVersionOrder $order = null,
        ?SortDirection        $direction = null,
        ?int                  $limit = null,
    ): PaginatedResourceVersionList
    {
        return $this->client->getResourceVersions($this->getId(), $page, $order, $direction, $limit);
    }
}
