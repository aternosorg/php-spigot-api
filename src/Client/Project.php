<?php

namespace Aternos\SpigotApi\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\List\PaginatedResourceVersionList;
use Aternos\SpigotApi\Client\List\PaginatedVersionList;
use Aternos\SpigotApi\Model\Resource;

class Project extends Resource
{

    public function __construct(
        protected SpigotAPIClient $client,
        Resource                  $data
    )
    {
        parent::__construct($data->container);
    }

    /**
     * Get the ID of the project.
     *
     * @return int
     */
    public function getId(): int
    {
        return intval(parent::getId());
    }

    /**
     * Get the category of the project.
     *
     * @return Category
     */
    public function getCategoryType(): Category
    {
        return Category::from($this->getCategory()->getId());
    }

    /**
     * Fetch the author of this project from the API.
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
     * Fetch the versions of this project from the API (paginated).
     *
     * This sends a request to the SpigotMC API every time it is called.
     *
     * @param int $page
     * @param VersionOrder|null $order Field to order the results by. When null, the API default (id) is used.
     * @param SortDirection|null $direction Direction to order the results by. When null, the API default (asc) is used.
     * @param int|null $limit Number of results per page, from 1 to 20. When null, the API default (10) is used.
     * @return PaginatedVersionList
     * @throws ApiException
     */
    public function fetchVersions(
        int            $page = 1,
        ?VersionOrder  $order = null,
        ?SortDirection $direction = null,
        ?int           $limit = null,
    ): PaginatedVersionList
    {
        return $this->client->getProjectVersions($this->getId(), $page, $order, $direction, $limit);
    }

    /**
     * Fetch the resource versions of this project from the API (paginated), including versions without an update.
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
        return $this->client->getProjectResourceVersions($this->getId(), $page, $order, $direction, $limit);
    }
}
