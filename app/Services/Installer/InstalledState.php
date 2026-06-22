<?php

namespace App\Services\Installer;

class InstalledState
{
    public function isInstalled(): bool
    {
        return file_exists(config('branding.installed_flag'));
    }

    public function markInstalled(): void
    {
        $path = config('branding.installed_flag');

        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0775, true);
        }

        file_put_contents($path, now()->toDateTimeString());
    }
}
