<?php

$script = realpath($_SERVER['SCRIPT_FILENAME'] ?? '') ?: ($_SERVER['SCRIPT_FILENAME'] ?? '');

if (preg_match('|^/srv/apache2/vhosts/([^/]+)|', $script, $matches)) {
    $project = $matches[1];
    $cacheDir = '/tmp/app-cache-dir/' . $project;

    if (!getenv('APP_CACHE_DIR')) {
        putenv("APP_CACHE_DIR={$cacheDir}");
        $_ENV['APP_CACHE_DIR'] = $cacheDir;
        $_SERVER['APP_CACHE_DIR'] = $cacheDir;
    }
}

