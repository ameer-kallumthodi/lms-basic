<?php

if (!function_exists('get_vimeo_video_id')) {
    /**
     * Extract Vimeo video ID from URL
     */
    function get_vimeo_video_id($url)
    {
        if (preg_match('/vimeo\.com\/(\d+)/', $url, $matches)) {
            return $matches[1];
        }
        return null;
    }
}

if (!function_exists('get_vimeo_thumbnail')) {
    /**
     * Get Vimeo video thumbnail
     */
    function get_vimeo_thumbnail($vimeo_id)
    {
        if (!$vimeo_id) {
            return null;
        }

        try {
            $response = file_get_contents("https://vimeo.com/api/v2/video/{$vimeo_id}.json");
            $data = json_decode($response, true);
            
            if ($data && isset($data[0]['thumbnail_large'])) {
                return $data[0]['thumbnail_large'];
            }
        } catch (\Exception $e) {
            // Handle error
        }

        return null;
    }
}

if (!function_exists('embed_vimeo_video')) {
    /**
     * Generate Vimeo embed code
     */
    function embed_vimeo_video($vimeo_id, $width = '100%', $height = '400')
    {
        if (!$vimeo_id) {
            return '';
        }

        return '<iframe src="https://player.vimeo.com/video/' . $vimeo_id . '" 
                width="' . $width . '" 
                height="' . $height . '" 
                frameborder="0" 
                allow="autoplay; fullscreen; picture-in-picture" 
                allowfullscreen></iframe>';
    }
}
