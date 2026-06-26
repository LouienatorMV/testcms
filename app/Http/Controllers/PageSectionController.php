<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Services\PageSectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageSectionController extends Controller
{
    protected $service;

    public function __construct(PageSectionService $service)
    {
        $this->service = $service;
    }

    public function dashboard(Request $request)
    {
        $page = $request->get('page', 'home');

        $section = $this->service->getByPage($page);

        return view('admin.dashboard', compact('page', 'section'));
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(Page $page)
    {
        dd('store method reached');
        $section = $page->sections()->create([
            'name' => 'New Section ' . time(),
        ]);

        return response()->json($section);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($page)
    {
        $page = Page::where('slug', $page)
            ->with('sections.fields')
            ->firstOrFail();

        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
        $section = $page->sections()
            ->where('name', $request->section_name)
            ->first();

        if (!$section) {
            return back()->withErrors([
                'section' => $request->section_name . ' not found.'
            ]);
        }

        foreach ($request->except('_token', '_method', 'section_name') as $key => $value) {

            // Handle image uploads
            if ($request->hasFile($key)) {
                $file = $request->file($key);

                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                $file->move(public_path('images'), $filename);

                $value = 'images/' . $filename;
            }

            // Convert array inputs (repeaters) to JSON
            if (is_array($value)) {
                $value = json_encode($value);
            }

            $section->fields()->updateOrCreate(
                [
                    'field_key' => $key,
                ],
                [
                    'page_section_id' => $section->id,
                    'label' => ucfirst(str_replace('_', ' ', $key)),
                    'field_type' => $request->hasFile($key) ? 'image' : 'text',
                    'value' => $value,
            ]
        );
    }

    return back()->with('success', 'Section updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
