<?php

namespace App\Helpers;

class Helper
{
    public static function baseUrl()
    {
        return config('app.url');
    }

    public static function getCanonicalUrl()
    {
        $uri = request()->getRequestUri();

        $uri = strtok($uri, '?');

        return self::baseUrl() . $uri;
    }

    public static function getCurrentUrl()
    {
        return url()->current();
    }

    public static function fixUrl($url)
    {
        $url = preg_replace('#^https?://#', '', $url);

        $url = preg_replace('#^//#', '', $url);

        return 'https://' . $url;
    }
}
