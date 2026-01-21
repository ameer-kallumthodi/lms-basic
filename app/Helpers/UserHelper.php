<?php

if (!function_exists('get_user_info')) {
    /**
     * Get user information
     */
    function get_user_info($user_id, $field = '')
    {
        $user = \App\Models\User::find($user_id);
        
        if (!$user) {
            return null;
        }

        if ($field != '') {
            return $user->$field ?? null;
        }

        return $user;
    }
}

if (!function_exists('is_user_enrolled')) {
    /**
     * Check if user is enrolled in a course
     */
    function is_user_enrolled($user_id, $course_id)
    {
        return \App\Models\UserCourseAccess::where('user_id', $user_id)
            ->where('course_id', $course_id)
            ->where('status', 1)
            ->exists();
    }
}

if (!function_exists('ensureCompleteHTML')) {
    /**
     * Ensure HTML is complete
     */
    function ensureCompleteHTML($html)
    {
        if (empty($html)) {
            return '';
        }

        // Add basic HTML structure if missing
        if (stripos($html, '<html') === false) {
            $html = '<!DOCTYPE html><html><body>' . $html . '</body></html>';
        }

        return $html;
    }
}
