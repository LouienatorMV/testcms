<?php

namespace App\Services;

use App\Models\PageSection;

class PageSectionService
{
    public function getByPage(string $page)
    {
       return PageSection::where('page', $page)
        ->orderBy('sort_order')
        ->get()
        ->mapWithKeys(function ($section) {
            return [
                $section->section_key => $section->data ?? []
            ];
        });
    }

    public function getField(string $page, string $key, $default = null)
    {
        $section = PageSection::where('page', $page)
            ->where('section_key', $key)
            ->first();

        if (!$section) return $default;

        if ($section->data) {
            return is_string($section->data)
                ? json_decode($section->data, true)
                : $section->data;
        }

        return $section->content
            ?? $section->image
            ?? $default;
    }

    public function saveField(string $page, string $key, array $payload)
    {
        $section = PageSection::updateOrCreate(
            [
                'page' => $page,
                'section_key' => $key,
            ]
        );

        // Always store everything except token fields
        unset($payload['_token']);

        $section->data = $payload;

        $section->save();

        return $section;
    }
}
