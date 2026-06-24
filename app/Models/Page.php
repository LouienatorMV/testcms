<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'status'
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function sections()
    {
        return $this->hasMany(PageSection::class);
        // return $this->hasMany(PageSection::class)
        //     ->orderBy('sort_order');
    }
}
