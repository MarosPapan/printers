<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Printer;

class PrinterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $printers = [
            ['brand' => 'HP', 'model' => 'LaserJet Pro M404dw', 'serial_number' => 'PHB1234501', 'location' => 'Recepcia', 'ip_address' => '192.168.1.10'],
            ['brand' => 'HP', 'model' => 'LaserJet Enterprise M507dn', 'serial_number' => 'PHB1234502', 'location' => 'Účtovňa - vľavo', 'ip_address' => '192.168.1.11'],
            ['brand' => 'HP', 'model' => 'LaserJet Enterprise M507dn', 'serial_number' => 'PHB12345021', 'location' => 'Účtovňa - vpravo', 'ip_address' => '192.168.1.12'],
            ['brand' => 'HP', 'model' => 'Color LaserJet MFP M283fdw', 'serial_number' => 'PHB1234503', 'location' => 'Marketing', 'ip_address' => '192.168.1.13'],
            ['brand' => 'HP', 'model' => 'PageWide Pro 477dw', 'serial_number' => 'PHB1234504', 'location' => 'Obchodné oddelenie', 'ip_address' => '192.168.1.14'],
            ['brand' => 'HP', 'model' => 'LaserJet Pro MFP M428fdn', 'serial_number' => 'PHB1234505', 'location' => 'Chodba 1. poschodie', 'ip_address' => '192.168.1.15'],
            
            ['brand' => 'Xerox', 'model' => 'VersaLink B400', 'serial_number' => 'XRX8877001', 'location' => 'Sklad - expedícia', 'ip_address' => '192.168.1.16'],
            ['brand' => 'Xerox', 'model' => 'VersaLink C405', 'serial_number' => 'XRX8877002', 'location' => 'Personalistika (HR)', 'ip_address' => '192.168.1.17'],
            ['brand' => 'Xerox', 'model' => 'VersaLink C405', 'serial_number' => 'XRX88770021', 'location' => 'Personalistika (HR) - záložný', 'ip_address' => '192.168.1.18'],
            ['brand' => 'Xerox', 'model' => 'B210V_DNI', 'serial_number' => 'XRX8877003', 'location' => 'IT Oddelenie', 'ip_address' => '192.168.1.19'],
            ['brand' => 'Xerox', 'model' => 'AltaLink B8055', 'serial_number' => 'XRX8877004', 'location' => 'Copy centrum - suterén', 'ip_address' => '192.168.1.20'],
            ['brand' => 'Xerox', 'model' => 'Phaser 3020', 'serial_number' => 'XRX8877005', 'location' => 'Vrátnica', 'ip_address' => '192.168.1.21'],

            ['brand' => 'Brother', 'model' => 'MFC-L2712DN', 'serial_number' => 'BRT66550021', 'location' => 'Sekretariát - starý stôl', 'ip_address' => '192.168.1.22'],
            ['brand' => 'Brother', 'model' => 'DCP-L2532DW', 'serial_number' => 'BRT6655003', 'location' => 'Právne oddelenie', 'ip_address' => '192.168.1.23'],
            ['brand' => 'Brother', 'model' => 'HL-L5100DN', 'serial_number' => 'BRT6655004', 'location' => 'Archív', 'ip_address' => '192.168.1.24'],
            ['brand' => 'Brother', 'model' => 'MFC-J5330DW', 'serial_number' => 'BRT6655005', 'location' => 'Dizajnové štúdio', 'ip_address' => '192.168.1.25'],

            ['brand' => 'Canon', 'model' => 'i-SENSYS LBP223dw', 'serial_number' => 'CAN4433001', 'location' => 'Nákupné oddelenie', 'ip_address' => '192.168.1.26'],
            ['brand' => 'Canon', 'model' => 'imageRUNNER 2625i', 'serial_number' => 'CAN4433002', 'location' => 'Zasadacia miestnosť veľká', 'ip_address' => '192.168.1.27'],
            ['brand' => 'Canon', 'model' => 'imageRUNNER 2625i', 'serial_number' => 'CAN44330021', 'location' => 'Zasadacia miestnosť malá', 'ip_address' => '192.168.1.28'],
            ['brand' => 'Canon', 'model' => 'PIXMA G6040', 'serial_number' => 'CAN4433003', 'location' => 'Kuchynka - kútik', 'ip_address' => '192.168.1.29'],
            
            ['brand' => 'Epson', 'model' => 'EcoTank L3150', 'serial_number' => 'EPS2211001', 'location' => 'Logistika', 'ip_address' => '192.168.1.32'],
            ['brand' => 'Epson', 'model' => 'WorkForce WF-C5790', 'serial_number' => 'EPS2211002', 'location' => 'Serverovňa - servisná', 'ip_address' => '192.168.1.30'],
            ['brand' => 'Epson', 'model' => 'WorkForce WF-C5790', 'serial_number' => 'EPS22110021', 'location' => 'Serverovňa - backup', 'ip_address' => '192.168.1.31'],
        ];

        foreach ($printers as $printer) {
            Printer::create($printer);
        }
    }
}
