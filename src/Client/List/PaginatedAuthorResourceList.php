<?php

namespace Aternos\SpigotApi\Client\List;

use Aternos\SpigotApi\Client\Resource;
use Aternos\SpigotApi\Client\SpigotAPIClient;
use Aternos\SpigotApi\Model\Resource as ResourceModel;

/**
 * @extends PaginatedList<Resource>
 */
class PaginatedAuthorResourceList extends PaginatedList
{

    protected SpigotAPIClient $client;
    protected int $authorId;
    protected ?int $limit;

    /**
     * @param SpigotAPIClient $client
     * @param int $authorId
     * @param int $page
     * @param ResourceModel[] $resources
     * @param int|null $limit
     */
    public function __construct(
        SpigotAPIClient $client,
        int             $authorId,
        int             $page,
        array           $resources,
        ?int            $limit = null,
    )
    {
        $this->client = $client;
        $this->authorId = $authorId;
        $this->limit = $limit;

        $hits = count($resources);
        $wrappedResources = array_map(fn(ResourceModel $resource) => new Resource($this->client, $resource), $resources);

        parent::__construct($page, $hits, $wrappedResources);
    }

    public function getPage(int $page): static
    {
        return $this->client->getResourcesByAuthor($this->authorId, $page, $this->limit);
    }
}
