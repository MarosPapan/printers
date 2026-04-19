<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Orchid\Filters\Filterable;

class TonerRelease extends Model
{
    use HasFactory, AsSource, Filterable;

    protected $fillable = ['toner_id', 'printer_id', 'quantity', 'released_at', 'user_name'];

    public function toner() {
    return $this->belongsTo(Toner::class);
}

    public function printer() {
        return $this->belongsTo(Printer::class);
    }
}
