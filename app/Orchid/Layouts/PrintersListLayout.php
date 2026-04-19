<?php

namespace App\Orchid\Layouts;

use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Button;
use Orchid\Support\Facades\Alert;
use App\Models\Printer;


class PrintersListLayout extends Table
{
    /**
     * Data source.
     *
     * The name of the key to fetch it from the query.
     * The results of which will be elements of the table.
     *
     * @var string
     */
    protected $target = 'printers';

    /**
     * Get the table cells to be displayed.
     *
     * @return TD[]
     */
    protected function columns(): iterable
    {
        return [
            TD::make('brand', 'Značka')
                ->sort()
                ->filter(Input::make()),

            TD::make('model', 'Model')
                ->sort()
                ->filter(Input::make())
                ->render(function (Printer $printer) {
                    return Link::make($printer->model)
                        ->route('platform.printer.edit', $printer);
                }),

            TD::make('ip_address', 'IP Adresa')
                ->sort()
                ->filter(Input::make()),

            TD::make('serial_number', 'Sériové číslo')
                ->filter(Input::make()),

            TD::make('location', 'Umiestnenie')
                ->sort()
                ->filter(Input::make()),

            TD::make('created_at', 'Pridané')
                ->render(fn (Printer $printer) => $printer->created_at->format('d.m.Y')),

            TD::make('Actions')
                ->alignRight()
                ->render(function (Printer $printer) {
                    return Button::make('Delete Printer')
                        ->confirm('After deleting, the printer will be gone forever.')
                        ->method('delete', ['printer' => $printer->id]);
                }),
        ];
    }
}
