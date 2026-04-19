<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Toner;

class TonerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $toners = [
            // HP Tonery
            ['label' => 'HP 59A (CF259A)', 'is_color' => false, 'stock_count' => 5, 'min_stock_level' => 2],
            ['label' => 'HP 59X (CF259X)', 'is_color' => false, 'stock_count' => 1, 'min_stock_level' => 2],
            ['label' => 'HP 89A (CF289A)', 'is_color' => false, 'stock_count' => 3, 'min_stock_level' => 1],
            ['label' => 'HP 207A Black', 'is_color' => false, 'stock_count' => 4, 'min_stock_level' => 2],
            ['label' => 'HP 207A Cyan', 'is_color' => true, 'stock_count' => 2, 'min_stock_level' => 2],
            ['label' => 'HP 207A Magenta', 'is_color' => true, 'stock_count' => 0, 'min_stock_level' => 2],
            ['label' => 'HP 207A Yellow', 'is_color' => true, 'stock_count' => 2, 'min_stock_level' => 2],
            ['label' => 'HP 973X High Yield Black', 'is_color' => false, 'stock_count' => 2, 'min_stock_level' => 1],
            ['label' => 'HP 415A Black', 'is_color' => false, 'stock_count' => 6, 'min_stock_level' => 2],
            ['label' => 'HP 415A Cyan', 'is_color' => true, 'stock_count' => 3, 'min_stock_level' => 2],

            // Xerox Tonery
            ['label' => 'Xerox B400 Black (106R03580)', 'is_color' => false, 'stock_count' => 4, 'min_stock_level' => 2],
            ['label' => 'Xerox C405 Black (106R03512)', 'is_color' => false, 'stock_count' => 2, 'min_stock_level' => 1],
            ['label' => 'Xerox C405 Cyan (106R03513)', 'is_color' => true, 'stock_count' => 1, 'min_stock_level' => 1],
            ['label' => 'Xerox C405 Magenta (106R03514)', 'is_color' => true, 'stock_count' => 1, 'min_stock_level' => 1],
            ['label' => 'Xerox C405 Yellow (106R03515)', 'is_color' => true, 'stock_count' => 5, 'min_stock_level' => 1],
            ['label' => 'Xerox B210 Black (101R00664)', 'is_color' => false, 'stock_count' => 8, 'min_stock_level' => 3],
            ['label' => 'Xerox B8055 Black Drum', 'is_color' => false, 'stock_count' => 2, 'min_stock_level' => 1],
            ['label' => 'Xerox Phaser 3020 Black', 'is_color' => false, 'stock_count' => 12, 'min_stock_level' => 5],

            // Brother Tonery
            ['label' => 'Brother TN-2411', 'is_color' => false, 'stock_count' => 10, 'min_stock_level' => 4],
            ['label' => 'Brother TN-2421 High Yield', 'is_color' => false, 'stock_count' => 4, 'min_stock_level' => 2],
            ['label' => 'Brother TN-243CMYK Pack', 'is_color' => true, 'stock_count' => 2, 'min_stock_level' => 1],
            ['label' => 'Brother TN-3480', 'is_color' => false, 'stock_count' => 3, 'min_stock_level' => 1],
            ['label' => 'Brother LC-3213 Black', 'is_color' => false, 'stock_count' => 7, 'min_stock_level' => 3],
            ['label' => 'Brother LC-3213 Cyan', 'is_color' => true, 'stock_count' => 4, 'min_stock_level' => 2],
            ['label' => 'Brother LC-3213 Magenta', 'is_color' => true, 'stock_count' => 4, 'min_stock_level' => 2],
            ['label' => 'Brother LC-3213 Yellow', 'is_color' => true, 'stock_count' => 4, 'min_stock_level' => 2],

            // Canon Tonery
            ['label' => 'Canon CRG-057', 'is_color' => false, 'stock_count' => 5, 'min_stock_level' => 2],
            ['label' => 'Canon C-EXV 51 Black', 'is_color' => false, 'stock_count' => 2, 'min_stock_level' => 1],
            ['label' => 'Canon GI-40 Black (Ink)', 'is_color' => false, 'stock_count' => 15, 'min_stock_level' => 5],
            ['label' => 'Canon GI-40 Cyan (Ink)', 'is_color' => true, 'stock_count' => 8, 'min_stock_level' => 3],
            ['label' => 'Canon GI-40 Magenta (Ink)', 'is_color' => true, 'stock_count' => 8, 'min_stock_level' => 3],
            ['label' => 'Canon GI-40 Yellow (Ink)', 'is_color' => true, 'stock_count' => 8, 'min_stock_level' => 3],
            ['label' => 'Canon CRG-054 Black', 'is_color' => false, 'stock_count' => 6, 'min_stock_level' => 2],

            // Epson Tonery/Inks
            ['label' => 'Epson 103 Black', 'is_color' => false, 'stock_count' => 20, 'min_stock_level' => 5],
            ['label' => 'Epson 103 Cyan', 'is_color' => true, 'stock_count' => 10, 'min_stock_level' => 3],
            ['label' => 'Epson 103 Magenta', 'is_color' => true, 'stock_count' => 10, 'min_stock_level' => 3],
            ['label' => 'Epson 103 Yellow', 'is_color' => true, 'stock_count' => 10, 'min_stock_level' => 3],
            ['label' => 'Epson T9451 Black', 'is_color' => false, 'stock_count' => 4, 'min_stock_level' => 2],
            ['label' => 'Epson T9452 Cyan', 'is_color' => true, 'stock_count' => 2, 'min_stock_level' => 1],
            ['label' => 'Epson T9453 Magenta', 'is_color' => true, 'stock_count' => 2, 'min_stock_level' => 1],
        ];

        foreach ($toners as $toner) {
            Toner::create($toner);
        }
    }
}
