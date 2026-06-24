<?php

namespace App\Models;

use App\Models\Page;
use App\Models\SectionField;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PageSection extends Model
{
    protected $fillable = [
        'page_id',
        'name',
    ];
    // protected $fillable = [
    //     'page_id',
    //     'name',
    //     'section_key',
    //     'sort_order',
    //     'is_active',
    // ];

    // public function page()
    // {
    //     return $this->belongsTo(Page::class);
    // }

    // public function fields()
    // {
    //     return $this->hasMany(SectionField::class)
    //         ->orderBy('sort_order');
    // }

    // protected static function booted()
    // {
    //     static::creating(function ($section) {

    //         if (empty($section->section_key)) {
    //             $section->section_key = 'section_' . Str::uuid();
    //         }

    //     });
    // }
}