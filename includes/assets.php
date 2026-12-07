<?php

declare(strict_types=1);

function versionedAsset(string $path): string
{
    return $path . '?v=' . filemtime(__DIR__ . '/../' . $path);
}
