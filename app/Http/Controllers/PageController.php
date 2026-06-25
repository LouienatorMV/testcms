<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function dashboard()
    {
        $page = Page::with('sections.fields')
            ->where('slug', 'home')
            ->firstOrFail();

        return view('admin.pages.home', compact('page'));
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

    /**
     * Store a newly created resource in storage.
     */
    //   public function store(Page $page)
    // {
    //     dd('store method reached');
    //     $section = $page->sections()->create([
    //         'name' => 'New Section ' . time(),
    //     ]);

    //     return response()->json($section);
    // }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $page = Page::with('sections.fields')
        ->where('slug', $slug)
        ->firstOrFail();

    return view('home', compact('page'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(Page $page)
    // {
    //     $page->load('sections.fields');

    //     return view('admin.dashboard', compact('page'));
    //     // return view('admin.dashboard', [
    //     //     'page' => $page,
    //     // ]);
    // }

    public function edit(Page $page)
    {
        $page->load([
            'sections.fields',
            'sections.items.fields'
        ]);

        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        //
    }
}
