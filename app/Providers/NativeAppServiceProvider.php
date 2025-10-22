<?php

namespace App\Providers;

use Native\Desktop\Facades\Window;
use Native\Desktop\Contracts\ProvidesPhpIni;
use Native\Desktop\Facades\Screen;

class NativeAppServiceProvider implements ProvidesPhpIni
{
    /**
     * Executed once the native application has been booted.
     * Use this method to open windows, register global shortcuts, etc.
     */
    public function boot(): void
    {
        Window::open()
            ->title('Dosya Yöneticisi')
            ->width(1200)
            ->height(800)
            ->minWidth(800)
            ->minHeight(600)
            ->maximizable()
            // ->resizable()
            // ->closable()
            // ->minimizable()
            ->showDevTools(false)
            ->alwaysOnTop(false);
    }

    /**
     * Return an array of php.ini directives to be set.
     */
    public function phpIni(): array
    {
        return [
        ];
    }
}
