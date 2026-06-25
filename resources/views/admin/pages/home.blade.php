@php

$hero = $page->sections->where('name', 'Hero Section')->first();

$technology = $page->sections->where('name', 'Technology Section')->first();

$technologyFeatures = $page->sections
    ->where('name', 'Technology Features')
    ->first();


    function fieldValue($section, $key)
{
    if (!$section) {
        return null;
    }

    return optional(
        $section->fields->where('field_key', $key)->first()
    )->value;
}

@endphp

<!-- HERO SECTION -->
<div class="bg-white rounded-3xl p-8 shadow-sm mb-8">

    <h2 class="text-3xl font-black uppercase mb-6">
        Hero Section
    </h2>

    <div class="grid md:grid-cols-2 gap-8">

        
        <form
            action="{{ route('sections.update', $page) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')
        
            <!-- Image -->
            <div>
                <label class="block font-semibold mb-2">
                    Hero Background Image
                </label>

                <div class="border-2 border-dashed border-slate-300 rounded-2xl h-64 flex items-center justify-center">
                    Upload Image
                </div>
                <input
                    type="file"
                    name="hero_image">
            </div>

            <!-- Content -->
            <div class="space-y-4">

                <div>
                    <label class="block font-semibold mb-2">
                        Badge Text
                    </label>
                    <input
                        type="text"
                        name="badge_text"
                        value="{{ old('badge_text', fieldValue($hero, 'badge_text')) }}"
                        class="w-full border rounded-xl p-3"
                    >
                </div>

                <div>
                    <label class="block font-semibold mb-2">
                        Main Heading
                    </label>
                    <input
                        type="text"
                        name="heading"
                        value="{{ old('heading', fieldValue($hero, 'heading')) }}"
                        class="w-full border rounded-xl p-3"
                    >
                </div>

                <div>
                    <label class="block font-semibold mb-2">
                        Description
                    </label>
                    <textarea
                        name="description"
                        class="w-full border rounded-xl p-3 h-32"
                    >{{ old('description', fieldValue($hero, 'description')) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">

                    <div>
                        <label class="block font-semibold mb-2">
                            Button 1 Text
                        </label>
                        <input 
                            type="text" 
                            class="w-full border rounded-xl p-3"
                            name="button1_text"
                            value="{{ fieldValue($hero, 'button1_text') }}">
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">
                            Button 1 Link
                        </label>
                        <input 
                            type="url" 
                            class="w-full border rounded-xl p-3"
                            name="button1_link"
                            value="{{ fieldValue($hero, 'button1_link') }}">
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">
                            Button 2 Text
                        </label>
                        <input 
                            type="text" 
                            class="w-full border rounded-xl p-3"
                            name="button2_text"
                            value="{{ old('button2_text', fieldValue($hero, 'button2_text')) }}">
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">
                            Button 2 Link
                        </label>
                        <input 
                            type="url" 
                            class="w-full border rounded-xl p-3"
                            name="button2_link"
                            value="{{ old('button2_link', fieldValue($hero, 'button2_link')) }}">
                    </div>

                </div>

                <!-- Update Button -->
                <div class="pt-4 flex justify-end">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition">
                        Update Hero Section
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>



<!-- TECHNOLOGY SECTION -->
<div class="bg-white rounded-3xl p-8 shadow-sm mb-8">

    <h2 class="text-3xl font-black uppercase mb-6">
        Technology Section
    </h2>

    <div class="grid md:grid-cols-2 gap-8">

        <div>

            <label class="block font-semibold mb-2">
                Featured Image
            </label>

            <div class="border-2 border-dashed border-slate-300 rounded-2xl h-64 flex items-center justify-center">
                Upload Image
            </div>

        </div>

        <div class="space-y-4">

            <div>
                <label class="block font-semibold mb-2">
                    Main Heading
                </label>
                <input type="text" class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Description
                </label>
                <textarea class="w-full border rounded-xl p-3 h-32"></textarea>
            </div>

            <!-- Update Button -->
            <div class="pt-4 flex justify-end">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition">
                    Update Technology Section
                </button>
            </div>

        </div>

    </div>

</div>



<!-- TECHNOLOGY FEATURES -->
<div class="bg-white rounded-3xl p-8 shadow-sm">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-black">
            Technology Features
        </h2>

        <button
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl">
            Add Feature
        </button>
    </div>

    <div class="space-y-6">

        <div class="border rounded-2xl p-6">

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Feature Title
                </label>

                <input type="text"
                    class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Feature Description
                </label>

                <textarea
                    class="w-full border rounded-xl p-3 h-28"></textarea>
            </div>

        </div>

    </div>

    <!-- Update Button -->
    <div class="mt-8 flex justify-end">
        <button type="submit"
            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition">
            Update Technology Features
        </button>
    </div>

</div>