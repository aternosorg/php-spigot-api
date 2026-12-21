<?php

namespace Aternos\SpigotApi\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\List\PaginatedAuthorResourceList;
use Aternos\SpigotApi\Model\Author as AuthorModel;

class Author extends AuthorModel
{

    public function __construct(
        protected SpigotAPIClient $client,
        AuthorModel               $data
    )
    {
        parent::__construct($data->container);
    }

    /**
     * Get the ID of the author.
     *
     * @return int
     */
    public function getId(): int
    {
        return intval(parent::getId());
    }

    /**
     * Fetch the resources of this author from the API (paginated).
     *
     * This sends a request to the SpigotMC API every time it is called.
     *
     * @param int $page
     * @param int|null $limit Number of results per page, from 1 to 20. When null, the API default (10) is used.
     * @return PaginatedAuthorResourceList
     * @throws ApiException
     */
    public function fetchResources(int $page = 1, ?int $limit = null): PaginatedAuthorResourceList
    {
        return $this->client->getResourcesByAuthor($this->getId(), $page, $limit);
    }
}
