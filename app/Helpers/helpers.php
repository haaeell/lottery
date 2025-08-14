<?php

if (!function_exists('setting')) {
        function setting($key, $default = null)
        {
                return app(\App\Services\SettingService::class)->get($key, $default);
        }
}
