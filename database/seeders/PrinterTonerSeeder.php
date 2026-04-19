<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Printer;
use App\Models\Toner;
use Illuminate\Support\Facades\DB;

class PrinterTonerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // vymaze vsetky stare prepojenia medzi tlaciarňami a tonermi
        DB::table('printer_toner')->truncate();

        $printers = Printer::all();
        $allToners = Toner::all();

        // // 1. Zabezpečíme, aby každá tlačiareň mala aspoň jeden toner
        // foreach ($printers as $printer) {
        //     // Priradíme náhodne 1 až 3 tonery pre každú tlačiareň
        //     $randomToners = $toners->random(rand(1, 5))->pluck('id');
        //     $printer->toners()->attach($randomToners);
        // }

        // // 2. Kontrola: Sú použité všetky tonery? 
        // // Ak niektorý toner ostal "na ocot", priradíme ho k náhodnej tlačiarni.
        // $usedTonerIds = DB::table('printer_toner')->distinct()->pluck('toner_id')->toArray();
        // $allTonerIds = $toners->pluck('id')->toArray();
        // $unusedTonerIds = array_diff($allTonerIds, $usedTonerIds);

        // foreach ($unusedTonerIds as $tonerId) {
        //     $randomPrinter = $printers->random();
        //     $randomPrinter->toners()->attach($tonerId);
        // }

        foreach ($printers as $printer) {
            // 1. Získame značku aktuálnej tlačiarne (napr. "HP")
            $brand = $printer->brand;

            // 2. Vyfiltrujeme tonery, ktoré v stĺpci 'label' obsahujú túto značku
            $compatibleToners = $allToners->filter(function ($toner) use ($brand) {
                // Skontroluje, či label obsahuje značku (case-insensitive)
                return stripos($toner->label, $brand) !== false;
            });

            // 3. Ak sme našli kompatibilné tonery, náhodne nejaké priradíme
            if ($compatibleToners->isNotEmpty()) {
                // Vyberieme náhodne 1 až 5 tonerov (alebo menej, ak ich toľko nie je)
                $count = min($compatibleToners->count(), rand(1, 5));
                $selectedIds = $compatibleToners->random($count)->pluck('id');

                $printer->toners()->attach($selectedIds);
            }
        }

        // 4. Poistka: Ak nejaký toner ostal nepriradený (lebo značka nesedela presne)
        $usedTonerIds = DB::table('printer_toner')->distinct()->pluck('toner_id')->toArray();
        $unusedToners = $allToners->whereNotIn('id', $usedTonerIds);

        foreach ($unusedToners as $toner) {
            // Priradíme ho k prvej tlačiarni, ktorá má rovnakú značku
            $brand = explode(' ', $toner->label)[0]; // Vezmeme prvé slovo z názvu tonera
            $fallbackPrinter = Printer::where('brand', 'LIKE', "%$brand%")->first();
            
            if ($fallbackPrinter) {
                $fallbackPrinter->toners()->attach($toner->id);
            }
        }

    }
}
