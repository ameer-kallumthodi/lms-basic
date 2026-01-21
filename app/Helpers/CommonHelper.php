<?php

if (!function_exists('get_settings')) {
    /**
     * Get settings value by key
     * Equivalent to get_settings() in CI3
     */
    function get_settings($key = '')
    {
        return \App\Models\Setting::where('key', $key)->value('value');
    }
}

if (!function_exists('print_equation')) {
    /**
     * Format equation string with line breaks
     */
    function print_equation($string)
    {
        $string = str_replace("(a)", "<br> (a)", $string);
        $string = str_replace("(b)", "<br> (b)", $string);
        $string = str_replace("(c)", "<br> (c)", $string);
        $string = str_replace("(d)", "<br> (d)", $string);
        $string = str_replace("(c)", "(c )", $string);
        return nl2br($string);
    }
}

if (!function_exists('get_date_time_local')) {
    /**
     * Convert datetime to local format
     */
    function get_date_time_local($time)
    {
        try {
            return \Carbon\Carbon::parse($time)->format('Y-m-d\TH:i:s');
        } catch (\Exception $e) {
            return $time;
        }
    }
}

if (!function_exists('currency')) {
    /**
     * Format currency
     * Equivalent to currency() in CI3
     */
    function currency($price = "")
    {
        if ($price == "") {
            return "";
        }

        $currencyCode = get_settings('system_currency');
        $currency = \App\Models\Currency::where('code', $currencyCode)->first();
        
        if (!$currency) {
            return $price;
        }

        $symbol = $currency->symbol;
        $position = get_settings('currency_position');

        switch ($position) {
            case 'right':
                return $price . $symbol;
            case 'right-space':
                return $price . ' ' . $symbol;
            case 'left':
                return $symbol . $price;
            case 'left-space':
                return $symbol . ' ' . $price;
            default:
                return $price . ' ' . $symbol;
        }
    }
}

if (!function_exists('currency_code_and_symbol')) {
    /**
     * Get currency code or symbol
     */
    function currency_code_and_symbol($type = "")
    {
        $currencyCode = get_settings('system_currency');
        $currency = \App\Models\Currency::where('code', $currencyCode)->first();
        
        if (!$currency) {
            return '';
        }

        if ($type == "") {
            return $currency->symbol;
        } else {
            return $currencyCode;
        }
    }
}

if (!function_exists('get_version')) {
    /**
     * Get app version
     */
    function get_version()
    {
        return \App\Models\AppVersion::first();
    }
}
