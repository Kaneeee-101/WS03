<?php

namespace Framework;

use Framework\Session;

class Authorization
{
    public static function currentUserId()
    {
        return Session::get('user')['id'] ?? null;
    }

    public static function isAuthenticated(): bool
    {
        return self::currentUserId() !== null;
    }

    public static function isOwner($ownerId): bool
    {
        if ($ownerId === null) return false;
        return intval($ownerId) === intval(self::currentUserId());
    }
}
