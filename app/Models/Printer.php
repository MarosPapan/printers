<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Toner;
use App\Models\TonerRelease;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class Printer extends Model
{
    use HasFactory, AsSource, Filterable;

    protected $fillable = ['brand', 'model', 'serial_number', 'location', 'ip_address'];

    protected $allowedFilters = [
        'id'            => \Orchid\Filters\Types\Where::class,
        'brand'         => \Orchid\Filters\Types\Like::class,
        'model'         => \Orchid\Filters\Types\Like::class,
        'serial_number' => \Orchid\Filters\Types\Like::class,
        'ip_address'    => \Orchid\Filters\Types\Like::class,
        'location'      => \Orchid\Filters\Types\Like::class,
    ];

    protected $allowedSorts = [
        'brand',
        'model',
        'ip_address',
        'location',
        'id',
    ];

    public function toners()
    {
        return $this->belongsToMany(Toner::class, 'printer_toner', 'printer_id', 'toner_id');
    }

    public function releases() 
    {
        return $this->hasMany(TonerRelease::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->brand} {$this->model} (S/N: {$this->serial_number})";;
    }
}
