<?php

namespace App\Orchid\Screens\Printers;

use Orchid\Screen\Screen;
use App\Models\Printer;
use App\Models\Toner;
use App\Models\User;
use Illuminate\Http\Request;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\TD;

use Orchid\Support\Facades\Alert;

class PrinterEditScreen extends Screen
{
    public $printer;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Printer $printer): iterable
    {

        // Ak upravujeme existujúcu tlačiareň, načítame jej tonery
        $printer->load('toners');
        return [
            'printer' => $printer,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return $this->printer->exists ? 'Edit Printer' : 'Creating a new Printer';
    }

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
            Button::make('Create printer')
                ->icon('pencil')
                ->method('createOrUpdate')
                ->canSee(!$this->printer->exists),

            Button::make('Update')
                ->icon('note')
                ->method('createOrUpdate')
                ->canSee($this->printer->exists),

            Button::make('Remove')
                ->icon('trash')
                ->method('remove')
                ->canSee($this->printer->exists),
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
        Layout::rows([
            // Značka (Brand)
            Select::make('printer.brand')
            ->options([
                'HP'     => 'HP',
                'Xerox'  => 'Xerox',
                'Brother'=> 'Brother',
                'Canon'  => 'Canon',
            ])
            ->title('Značka')
            ->required()
            ->help('Výrobca tlačiarne.'),

            // Model
            Input::make('printer.model')
                ->title('Modelové označenie')
                ->placeholder('napr. LaserJet Pro M404n')
                ->required()
                ->help('Presný model tlačiarne.'),

            Input::make('printer.ip_address')
                ->title('IP Adresa')
                ->type('text')
                // ->mask('999.999.999.999')
                ->placeholder('192.168.1.1')
                ->help('Zadajte platnú IPv4 adresu.'),

            // Sériové číslo
            Input::make('printer.serial_number')
                ->title('Sériové číslo')
                ->placeholder('Sériové číslo (S/N)')
                ->required()
                ->help('Unikátne výrobné číslo zariadenia.'),

            // Lokalita
            Input::make('printer.location')
                ->title('Umiestnenie')
                ->placeholder('napr. Účtovňa, 1. poschodie')
                ->help('Kde sa tlačiareň fyzicky nachádza.'),

            Relation::make('printer.toners.')
                ->fromModel(Toner::class, 'label')
                ->multiple()
                ->chunk(80)
                ->title('Kompatibilné tonery')
                ->help('Vyberte tonery, ktoré pasujú do tejto tlačiarne'),
        ]),
        
        // --- TABUĽKA VYDANÝCH TONEROV (HISTÓRIA) ---
        Layout::table('printer.releases', [
            TD::make('toner_id', 'Toner')
                ->render(fn($release) => $release->toner->label),
            TD::make('user_name', 'Vydal'),
            TD::make('created_at', 'Dátum výdaja')
                ->render(fn($release) => $release->created_at->format('d.m.Y H:i')),
        ])->title('História vydaných tonerov')
          ->canSee($this->printer->exists),


        ];
    }

    public function createOrUpdate(Request $request)
    {
        $this->printer->fill($request->get('printer'))->save();

        Alert::info('You have successfully created a printer.');

        $toners = $request->input('printer.toners', []);
        $this->printer->toners()->sync($toners);

        return redirect()->route('platform.printers');
    }

    public function remove()
    {
        $this->printer->delete();

        Alert::info('You have successfully deleted the printer.');

        return redirect()->route('platform.printers');
    }
}
