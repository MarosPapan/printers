<?php

namespace App\Orchid\Screens\Printers;

use Orchid\Screen\Screen;
use App\Orchid\Layouts\PrintersMenu;
use App\Orchid\Layouts\TonerReleaseListener;
use App\Models\Printer;
use App\Models\Toner;
use App\Models\TonerRelease;
use Illuminate\Http\Request;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Actions\Button;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Alert;
use Illuminate\Support\Facades\Log;


class TonerReleaseScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Vydanie tonera';
    }


    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [];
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
            TonerReleaseListener::class,
        ];
    }

    public function releaseToner(Request $request)
    {
        // Validácia
        $data = $request->validate([
            'release.printer_id' => 'required|exists:printers,id',
            'release.toner_id'   => 'required|exists:toners,id',
            'release.user_name'  => 'required|string|max:255',
            'release.released_at'=> 'required|date',
        ]);

        // Zápis do tabuľky toner_releases
        TonerRelease::create($data['release']);

        Alert::success('Toner bol úspešne vydaný a zaevidovaný.');

        // Presmerovanie na zoznam tlačiarní alebo históriu
        return redirect()->route('platform.printers');
    }
}
