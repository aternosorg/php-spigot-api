<?php

namespace Aternos\SpigotApi\Client;

/**
 * Fields that resource versions can be ordered by.
 */
enum ResourceVersionOrder: string
{
    case ID = "id";

    case RELEASE_DATE = "release_date";

    case DOWNLOAD_COUNT = "download_count";
}
