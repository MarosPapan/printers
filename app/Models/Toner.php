<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Printer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;

class Toner extends Model
{
    use AsSource, Filterable;

    /**
     * @var array
     */
    protected $fillable = [
        'label',
        'is_color',
        'stock_count',
        'min_stock_level'
    ];

    public function printers()
    {
        return $this->belongsToMany(Printer::class, 'printer_toner');
    }
}
