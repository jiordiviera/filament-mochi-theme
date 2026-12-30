<?php

declare(strict_types=1);

namespace Workbench\App;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Foundation\Auth\User;

final class DemoUser extends User implements FilamentUser, HasAvatar
{
    protected $guarded = [];

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function getFilamentAvatarUrl(): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"><rect width="40" height="40" fill="#64748b"/><text x="20" y="26" font-family="sans-serif" font-size="16" fill="#fff" text-anchor="middle">AM</text></svg>');
    }
}
