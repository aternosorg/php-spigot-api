<?php

namespace Aternos\SpigotApi\Client;

/**
 * Fields that resource updates can be ordered by.
 */
enum ResourceUpdateOrder: string
{
    case ID = "id";

    case POST_DATE = "post_date";

    case DOWNLOAD_COUNT = "download_count";
}
