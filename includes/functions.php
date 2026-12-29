<?php
/**
 * Common Functions
 */

if (!function_exists('e')) {
    /**
     * Escape HTML entities
     */
    function e($string) {
        return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirect to a URL
     */
    function redirect($url) {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('isPostRequest')) {
    /**
     * Check if request is POST
     */
    function isPostRequest() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}

if (!function_exists('verifyCsrfToken')) {
    /**
     * Verify CSRF token
     */
    function verifyCsrfToken($token) {
        if (empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], (string)$token);
    }
}

if (!function_exists('isAllowedUniversityEmail')) {
    /**
     * Check if email is allowed university email
     */
    function isAllowedUniversityEmail($email) {
        // Add your university email domain check here
        return true;
    }
}
