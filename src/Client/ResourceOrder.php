<?php

namespace Aternos\SpigotApi\Client;

/**
 * Fields that resources can be ordered by.
 */
enum ResourceOrder: string
{
    case ID = "id";

    case FIRST_RELEASE = "first_release";

    case LAST_UPDATE = "last_update";

    case DOWNLOAD_COUNT = "download_count";
}
