<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SettingService
{
        public function all()
        {
                return Cache::rememberForever('app_settings', function () {
                        return DB::table('settings')->pluck('value', 'key')->toArray();
                });
        }

        public function get($key, $default = null)
        {
                $settings = $this->all();
                return $settings[$key] ?? $default;
        }

        public function clearCache()
        {
                Cache::forget('app_settings');
        }
}
