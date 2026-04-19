<?php

namespace App\Orchid\Screens\Printers;

use Orchid\Screen\Screen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Illuminate\Http\Request;
use Orchid\Support\Facades\Alert;
use App\Orchid\Layouts\PrintersListLayout;
use App\Orchid\Layouts\PrintersMenu;
use App\Orchid\Layouts\SubtractListener;
use App\Orchid\Layouts\TonerReleaseListener;
use App\Models\Printer;

class PrintersScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'printers' => Printer::filters()->defaultSort('id', 'desc')->paginate(15),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Zoznam tlačiarní';
    }

    /**
     * Displays a description on the user's screen
     * directly under the heading.
     */
    public function description(): ?string
    {
        return "Hydac electronics";
    }
    

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            // ModalToggle::make('Pridať tlačiareň')
            // ->modal('printerModal')
            // ->method('create')
            // ->icon('plus'),

            Link::make('Pridať tlačiareň')
                ->icon('pencil')
                ->route('platform.printer.edit')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            PrintersMenu::class,
            PrintersListLayout::class,
        ];
    }

    public function create(Request $request)
    {
        // 1. Validácia dát
        // 'printer.serial_number' by malo byť unikátne v tabuľke printers
        $request->validate([
            'printer.brand'         => 'required|string|max:255',
            'printer.model'         => 'required|string|max:255',
            'printer.serial_number' => 'required|string|max:255|unique:printers,serial_number',
            'printer.location'      => 'nullable|string|max:255',
            'printer.ip_address'    => 'required|ip',
        ]);

        // 2. Uloženie do databázy
        // Použijeme metódu create s vytiahnutím dát pod kľúčom 'printer'
        Printer::create($request->get('printer'));

        // 3. Oznámenie užívateľovi (Orchid Toast/Alert)
        Alert::info('Tlačiareň bola úspešne pridaná.');

        // Orchid automaticky po vykonaní tejto metódy v modale zavrie modal a obnoví dáta
    }

    public function delete(Printer $printer)
        {
            $printer->delete();
        }
}
