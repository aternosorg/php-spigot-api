<?php

namespace Aternos\SpigotApi\Client;

use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Model\ResourceVersion as ResourceVersionModel;

/**
 * A version (uploaded file) of a project.
 *
 * Unlike {@see Version}, which is a resource update with a title and a message,
 * a resource version exists for every release, even if it was released without an update.
 */
class ResourceVersion extends ResourceVersionModel
{

    public function __construct(
        protected SpigotAPIClient $client,
        ResourceVersionModel      $data
    )
    {
        parent::__construct($data->container);
    }

    /**
     * Get the ID of the resource version.
     *
     * @return int
     */
    public function getId(): int
    {
        return intval(parent::getId());
    }

    /**
     * Get the ID of the project this version belongs to.
     *
     * @return int
     */
    public function getProjectId(): int
    {
        return intval($this->getResourceId());
    }

    /**
     * Check if this version has a visible update.
     *
     * @return bool
     */
    public function hasUpdate(): bool
    {
        return $this->getUpdateId() !== null;
    }

    /**
     * Fetch the project this version belongs to from the API.
     *
     * This sends a request to the SpigotMC API every time it is called.
     *
     * @return Project
     * @throws ApiException
     */
    public function fetchProject(): Project
    {
        return $this->client->getProject($this->getProjectId());
    }

    /**
     * Fetch the update of this version from the API.
     * Returns null without sending a request if this version has no visible update.
     *
     * This sends a request to the SpigotMC API every time it is called.
     *
     * @return Version|null
     * @throws ApiException
     */
    public function fetchUpdate(): ?Version
    {
        $updateId = $this->getUpdateId();
        if ($updateId === null) {
            return null;
        }

        return $this->client->getVersion($updateId);
    }
}
