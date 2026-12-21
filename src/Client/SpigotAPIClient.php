<?php

namespace Aternos\SpigotApi\Client;

use Aternos\SpigotApi\Api\DefaultApi;
use Aternos\SpigotApi\ApiException;
use Aternos\SpigotApi\Client\List\PaginatedAuthorResourceList;
use Aternos\SpigotApi\Client\List\PaginatedCategoryResourceList;
use Aternos\SpigotApi\Client\List\PaginatedResourceList;
use Aternos\SpigotApi\Client\List\PaginatedResourceUpdateList;
use Aternos\SpigotApi\Client\List\PaginatedResourceVersionList;
use Aternos\SpigotApi\Configuration;
use Composer\InstalledVersions;
use GuzzleHttp\ClientInterface;
use OutOfBoundsException;

class SpigotAPIClient
{
    /**
     * Name of this package on packagist, used to look up the installed version
     */
    public const string PACKAGE_NAME = "aternos/spigot-api";

    protected ?ClientInterface $httpClient;
    protected Configuration $configuration;
    protected DefaultApi $api;

    public function __construct(?Configuration $configuration = null, ?ClientInterface $httpClient = null)
    {
        $this->httpClient = $httpClient;

        $this->setConfiguration($configuration ?? (new Configuration())
            ->setUserAgent(static::getDefaultUserAgent()));
    }

    /**
     * Get the installed version of this library, e.g. "3.0.0" or "dev-main"
     * Returns "unknown" if the version cannot be determined, e.g. if the library was not installed using composer.
     *
     * @return string
     */
    public static function getLibraryVersion(): string
    {
        try {
            return InstalledVersions::getPrettyVersion(static::PACKAGE_NAME) ?? "unknown";
        } catch (OutOfBoundsException) {
            return "unknown";
        }
    }

    /**
     * Get the user agent that identifies this library, e.g. "aternos/php-spigot-api/3.0.0"
     * It is used unless a different user agent is set with {@see setUserAgent()}.
     *
     * @return string
     */
    public static function getDefaultUserAgent(): string
    {
        return "aternos/php-spigot-api/" . static::getLibraryVersion();
    }

    /**
     * @param Configuration $configuration
     * @return $this
     */
    public function setConfiguration(Configuration $configuration): static
    {
        $this->configuration = $configuration;
        $this->configuration->setBooleanFormatForQueryString(Configuration::BOOLEAN_FORMAT_STRING);

        $this->api = new DefaultApi($this->httpClient, $this->configuration);

        return $this;
    }

    /**
     * Set the user agent used for HTTP requests.
     * This replaces the default user agent of this library, see {@see getDefaultUserAgent()}.
     *
     * @param string $userAgent user agent identifying your application, ideally including contact information
     * @return $this
     */
    public function setUserAgent(string $userAgent): static
    {
        $this->configuration->setUserAgent($userAgent);
        return $this->setConfiguration($this->configuration);
    }

    /**
     * Set the HTTP client used for all requests.
     * When null, the default HTTP client from Guzzle will be used.
     *
     * @param ClientInterface|null $httpClient
     * @return $this
     */
    public function setHttpClient(?ClientInterface $httpClient): static
    {
        $this->httpClient = $httpClient;
        return $this->setConfiguration($this->configuration);
    }

    /**
     * List resources
     *
     * @param int $page
     * @param int|null $limit Number of results per page, from 1 to 20. When null, the API default (10) is used.
     * @param ResourceOrder|null $order Field to order the results by. When null, the API default (id) is used.
     * @param SortDirection|null $direction Direction to order the results by. When null, the API default (asc) is used.
     * @return PaginatedResourceList
     * @throws ApiException
     */
    public function listResources(
        int            $page = 1,
        ?int           $limit = null,
        ?ResourceOrder $order = null,
        ?SortDirection $direction = null,
    ): PaginatedResourceList
    {
        $resources = $this->api->listResources(null, $page, $limit, $order?->value, $direction?->value);

        return new PaginatedResourceList($this, $page, $resources, $limit, $order, $direction);
    }

    /**
     * List resources for a given category
     *
     * @param Category $category
     * @param int $page
     * @param int|null $limit Number of results per page, from 1 to 20. When null, the API default (10) is used.
     * @param ResourceOrder|null $order Field to order the results by. When null, the API default (id) is used.
     * @param SortDirection|null $direction Direction to order the results by. When null, the API default (asc) is used.
     * @return PaginatedCategoryResourceList
     * @throws ApiException
     */
    public function listResourcesForCategory(
        Category       $category,
        int            $page = 1,
        ?int           $limit = null,
        ?ResourceOrder $order = null,
        ?SortDirection $direction = null,
    ): PaginatedCategoryResourceList
    {
        $resources = $this->api->listResources($category->value, $page, $limit, $order?->value, $direction?->value);

        return new PaginatedCategoryResourceList($this, $category, $page, $resources, $limit, $order, $direction);
    }

    /**
     * Get a resource by its ID
     *
     * @param int $id Resource ID
     * @return Resource
     * @throws ApiException
     */
    public function getResource(int $id): Resource
    {
        return new Resource($this, $this->api->getResource($id));
    }

    /**
     * Get a resource update by ID
     *
     * @param int $id Resource update ID
     * @return ResourceUpdate
     * @throws ApiException
     */
    public function getResourceUpdate(int $id): ResourceUpdate
    {
        return new ResourceUpdate($this, $this->api->getResourceUpdate($id));
    }

    /**
     * Get a list of resource updates from a resource
     *
     * @param int $id The resource ID
     * @param int $page
     * @param int|null $limit Number of results per page, from 1 to 20. When null, the API default (10) is used.
     * @param ResourceUpdateOrder|null $order Field to order the results by. When null, the API default (id) is used.
     * @param SortDirection|null $direction Direction to order the results by. When null, the API default (asc) is used.
     * @return PaginatedResourceUpdateList
     * @throws ApiException
     */
    public function getResourceUpdates(
        int                  $id,
        int                  $page = 1,
        ?int                 $limit = null,
        ?ResourceUpdateOrder $order = null,
        ?SortDirection       $direction = null,
    ): PaginatedResourceUpdateList
    {
        $resources = $this->api->getResourceUpdates($id, $page, $limit, $order?->value, $direction?->value);

        return new PaginatedResourceUpdateList($this, $id, $page, $resources, $limit, $order, $direction);
    }

    /**
     * Get a resource version by ID
     *
     * @param int $id Resource version ID (not the ID of its update)
     * @return ResourceVersion
     * @throws ApiException
     */
    public function getResourceVersion(int $id): ResourceVersion
    {
        return new ResourceVersion($this, $this->api->getResourceVersion($id));
    }

    /**
     * Get a list of resource versions from a resource, including versions without an update
     *
     * @param int $id The resource ID
     * @param int $page
     * @param int|null $limit Number of results per page, from 1 to 20. When null, the API default (10) is used.
     * @param ResourceVersionOrder|null $order Field to order the results by. When null, the API default (id) is used.
     * @param SortDirection|null $direction Direction to order the results by. When null, the API default (asc) is used.
     * @return PaginatedResourceVersionList
     * @throws ApiException
     */
    public function getResourceVersions(
        int                   $id,
        int                   $page = 1,
        ?int                  $limit = null,
        ?ResourceVersionOrder $order = null,
        ?SortDirection        $direction = null,
    ): PaginatedResourceVersionList
    {
        $resourceVersions = $this->api->getResourceVersions($id, $page, $limit, $order?->value, $direction?->value);

        return new PaginatedResourceVersionList($this, $id, $page, $resourceVersions, $limit, $order, $direction);
    }

    /**
     * Get an author by ID
     *
     * @param int $id Author ID
     * @return Author
     * @throws ApiException
     */
    public function getAuthor(int $id): Author
    {
        return new Author($this, $this->api->getAuthor($id));
    }

    /**
     * Find an author by name
     *
     * @param string $name Author name
     * @throws ApiException
     */
    public function findAuthor(string $name): Author
    {
        $author = $this->api->findAuthor($name);
        return new Author($this, $author);
    }

    /**
     * Get a list of resources by an author
     *
     * @param int $id Author ID
     * @param int $page
     * @param int|null $limit Number of results per page, from 1 to 20. When null, the API default (10) is used.
     * @return PaginatedAuthorResourceList
     * @throws ApiException
     */
    public function getResourcesByAuthor(int $id, int $page = 1, ?int $limit = null): PaginatedAuthorResourceList
    {
        $resources = $this->api->getResourcesByAuthor($id, $page, $limit);

        return new PaginatedAuthorResourceList($this, $id, $page, $resources, $limit);
    }

}