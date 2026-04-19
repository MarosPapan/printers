<?php

namespace App\Orchid\Layouts;

use Orchid\Screen\Actions\Menu;
use Orchid\Screen\Layouts\TabMenu;

class PrintersMenu extends TabMenu
{
    /**
     * Get the menu elements to be displayed.
     *
     * @return Menu[]
     */
    protected function navigations(): iterable
    {
        return [
            Menu::make('Tlačiarne')
                ->icon('printer') // odporúčam pridať aj ikonu
                ->route('platform.printers'), // Názov cesty priamo ako string

            Menu::make('Vydanie tonera')
                ->icon('box')
                ->route('platform.toner_release'),

            Menu::make('Get Started')
                ->route('platform.main'),

            Menu::make('Example Screen')
                ->route('platform.example')
                ->badge(fn () => 6),
        ];
    }
}
