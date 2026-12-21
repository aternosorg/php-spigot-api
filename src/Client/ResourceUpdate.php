<?php

namespace Aternos\SpigotApi\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Model\ResourceUpdate as ResourceUpdateModel;

class ResourceUpdate extends ResourceUpdateModel
{

    public function __construct(
        protected SpigotAPIClient $client,
        ResourceUpdateModel       $data
    )
    {
        parent::__construct($data->container);
    }

    /**
     * Get the ID of the resource update.
     *
     * @return int
     */
    public function getId(): int
    {
        return intval(parent::getId());
    }

    /**
     * Fetch the resource this update belongs to from the API.
     *
     * This sends a request to the SpigotMC API every time it is called.
     *
     * @return Resource
     * @throws ApiException
     */
    public function fetchResource(): Resource
    {
        return $this->client->getResource($this->getResourceId());
    }
}
