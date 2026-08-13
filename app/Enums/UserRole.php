<?php

namespace App\Enums;

enum UserRole: string
{
    case Owner = 'owner';
    case Admin = 'admin';
    case Editor = 'editor';
    case ContentManager = 'content_manager';

    public function label(): string
    {
        return config('hamiltech.roles')[$this->value] ?? $this->value;
    }

    public function canAccessAdmin(): bool
    {
        return in_array($this, [
            self::Owner,
            self::Admin,
            self::Editor,
            self::ContentManager,
        ], true);
    }

    public function canManageSettings(): bool
    {
        return in_array($this, [self::Owner, self::Admin], true);
    }
}
