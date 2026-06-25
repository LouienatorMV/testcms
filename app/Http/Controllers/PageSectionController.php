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

    // public function store(Page $page)
    // {
    //      $page = Page::where('slug', $page)->firstOrFail();

    //     $sectionCount = $page->sections()->count() + 1;

    //     PageSection::create([
    //         'page_id' => $page->id,
    //         'name' => 'Section ' . $sectionCount,
    //     ]);

    //     return back()->with('success', 'Section added successfully.');
    // }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'page_id' => 'required|exists:pages,id',
    //         'name' => 'required|string|max:255',
    //     ]);

    //     $page = Page::findOrFail($request->page_id);

    //     $section = PageSection::create([
    //         'page_id' => $page->id,
    //         'name' => $request->name,
    //         'section_key' => 'section_' . Str::random(10),
    //         'sort_order' => 0,
    //         'is_active' => true,
    //     ]);

    //     return back()->with('success', 'Section created.');
    // }

    /**
     * Display the specified resource.
     */
    // public function show($slug)
    // {
    //     $page->load('sections.fields');

    // return view('home', compact('page'));
    // }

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
            ->where('name', 'Hero Section')
            ->first();

        if (!$section) {
            return back()->withErrors(['section' => 'Hero section not found.']);
        }

        foreach ($request->except('_token', '_method') as $key => $value) {
            $field = $section->fields()
                ->where('field_key', $key)
                ->first();

            if ($field) {
                $field->update([
                    'value' => $value
                ]);
            } else {
                $section->fields()->create([
                    'page_section_id' => $section->id,
                    'label'          => ucfirst(str_replace('_', ' ', $key)),
                    'field_key'      => $key,
                    'field_type'     => 'text',
                    'value'          => $value,
                ]);
            }
        }

        return back()->with('success', 'Section updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    // public function home()
    // {
    //     $section = $this->service->getByPage('home');

    //     return view('home', compact('section'));
    // }
}
