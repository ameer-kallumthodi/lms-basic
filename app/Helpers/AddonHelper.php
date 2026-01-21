<?php

if (!function_exists('is_addon_active')) {
    /**
     * Check if addon is active
     */
    function is_addon_active($addon_name)
    {
        return \App\Models\Addon::where('name', $addon_name)
            ->where('status', 1)
            ->exists();
    }
}

if (!function_exists('get_addon_settings')) {
    /**
     * Get addon settings
     */
    function get_addon_settings($addon_name, $key = '')
    {
        $addon = \App\Models\Addon::where('name', $addon_name)->first();
        
        if (!$addon) {
            return null;
        }

        $settings = json_decode($addon->settings, true);
        
        if ($key != '') {
            return $settings[$key] ?? null;
        }

        return $settings;
    }
}
