<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('message')) {
    function message($status, $message)
    {
        $_SESSION[$status] = $message;
    }
}
