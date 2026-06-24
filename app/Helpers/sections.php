<?php

use App\Services\PageSectionService;

if (!function_exists('get_section')) {

    function get_section($page, $key, $default = null)
    {
        return app(PageSectionService::class)
            ->getField($page, $key, $default);
    }
}