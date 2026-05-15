<?php

namespace App\Controller;

class errorController
{
    public static function notfound($message = "Page Not Found")
    {
        http_response_code(404);
        // FIX: removed duplicate loadView('error/404') call that pointed to a non-existent view
        loadView('error', ['status' => 404, 'message' => $message]);
    }

    public static function unauthorized($message = "You are not authorized to access this page")
    {
        http_response_code(403);
        // FIX: removed duplicate loadView('error/403') call that pointed to a non-existent view
        loadView('error', ['status' => 403, 'message' => $message]);
    }
}