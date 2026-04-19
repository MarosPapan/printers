<?php

namespace App\Orchid\Layouts;

use App\Models\Printer;
use App\Models\Toner;
use Illuminate\Http\Request;
use Orchid\Screen\Layouts\Listener;
use Orchid\Screen\Repository;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Actions\Button;

class TonerReleaseListener extends Listener
{
    /**
     * List of field names for which values will be listened.
     *
     * @var string[]
     */
    protected $targets = [
        'release.printer_id',
    ];

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    protected function layouts(): iterable
    {
        return [
             Layout::rows([
                // 1. Výber tlačiarne
                Select::make('release.printer_id')
                    // ->fromModel(Printer::class, 'full_name', 'id')
                    ->options(
                        Printer::all()->pluck('full_name', 'id')
                    )
                    ->title('Vyberte tlačiareň')
                    ->chunk(70)
                    ->required()
                    ->help('Zadajte model alebo sériové číslo'),

                    //2. Dynamický výber tonera
                    Select::make('release.toner_id ')
                        ->title('Vyberte toner')
                        ->required()
                        ->options($this->query->get('release.toner_id', []))
                        ->empty('Najprv vyberte tlačiareň')
                        ->help('Zobrazujú sa len kompatibilné tonery'),
                        // ->canSee($this->query->has('release.toner_id')),

                    // 3. Kto vydal
                Input::make('release.user_name')
                    ->title('Vydal (meno)')
                    ->required()
                    ->placeholder('napr. Ján Mrkva'),

                // 4. Dátum vydania
                DateTimer::make('release.released_at')
                    ->title('Dátum a čas vydania')
                    ->format('Y-m-d H:i:s')
                    ->enableTime()
                    ->required()
                    ->value(now()), // Predvolený dnešný čas

                Button::make('Vydat toner')
                    ->icon('paper-plane')
                    ->method('releaseToner')
                    ->confirm('Naozaj chcete zaevidovať výdaj tohto tonera?')
            ]),
        ];
    }

    /**
     * Update state
     *
     * @param \Orchid\Screen\Repository $repository
     * @param \Illuminate\Http\Request  $request
     *
     * @return \Orchid\Screen\Repository
     */
    public function handle(Repository $repository, Request $request): Repository
    {
        $printerId = $request->input('release.printer_id');

        if ($printerId) {
            $toners = Toner::whereHas('printers', function ($query) use ($printerId) {
                $query->where('printers.id', $printerId);
            })->pluck('label', 'id')->toArray();
        }
        else {
            $toners = [];
        }
        return $repository
            ->set('release.printer_id', $printerId)
            ->set('release.toner_id', $toners);
    }
}
