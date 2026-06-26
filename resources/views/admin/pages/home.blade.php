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

    $field = $section->fields->where('field_key', $key)->first();

    if (!$field) {
        return null;
    }

    $value = $field->value;

    // Handle array values
    if (is_array($value)) {
        return json_encode($value);
    }

    return $value;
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
            <input type="hidden" name="section_name" value="Hero Section">
        
            <!-- Image -->
            <div>
                 <!-- Preview Box -->
    <label for="hero_image"
        class="cursor-pointer border-2 border-dashed border-slate-300 rounded-2xl h-64 flex items-center justify-center overflow-hidden relative">

        <!-- Placeholder -->
        <div id="hero_image_placeholder" class="text-slate-500 text-lg {{ fieldValue($hero, 'hero_image') ? 'hidden' : '' }}">
            Upload Hero Background
        </div>

        <!-- Preview -->
        <img
            id="hero_image_preview"
            src="{{ fieldValue($hero, 'hero_image') ? asset(fieldValue($hero, 'hero_image')) : '' }}"
            class="{{ fieldValue($hero, 'hero_image') ? '' : 'hidden' }} absolute inset-0 w-full h-full object-cover"
            alt="Hero Preview">

    </label>

    <!-- Hidden File Input -->
    <input
        id="hero_image"
        type="file"
        name="hero_image"
        accept="image/*"
        class="hidden image-upload">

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


<!-- TECHNOLOGY FEATURES -->
<div class="bg-white rounded-3xl mb-8 p-8 shadow-sm">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-black">
            Technology Features
        </h2>

        {{-- <button
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl">
            Add Feature
        </button> --}}
    </div>

     <form
            action="{{ route('sections.update', $page) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')
            <input type="hidden" name="section_name" value="Technology Features">

        <div class="space-y-6">

            <div class="border rounded-2xl p-6">

                <div class="mb-4">
                    <label class="block font-semibold mb-2">
                        Feature Title
                    </label>

                    <input type="text"
                        name="tf-title"
                        class="w-full border rounded-xl p-3"
                        value="{{ old('tf-title', fieldValue($technologyFeatures, 'tf-title')) }}">
                </div>

                <div>
                    <label class="block font-semibold mb-2">
                        Feature Description
                    </label>

                    <textarea
                        class="w-full border rounded-xl p-3 h-28"
                        name="tf-description">{{ old('tf-description', fieldValue($technologyFeatures, 'tf-description')) }}</textarea>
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
    </form>

</div>

<!-- TECHNOLOGY SECTION -->
<div class="bg-white rounded-3xl p-8 shadow-sm">

    <h2 class="text-3xl font-black uppercase mb-6">
        Technology Section
    </h2>

    <form
        action="{{ route('sections.update', $page) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')
        <input type="hidden" name="section_name" value="Technology Section">

        <div class="grid md:grid-cols-2 gap-8">

            <!-- LEFT -->
            <div>

                {{-- <label class="block font-semibold mb-2">
                    Featured Image
                </label>

                <div class="border-2 border-dashed border-slate-300 rounded-2xl h-64 flex items-center justify-center">
                    Upload Image
                </div> --}}


                <div>
                 <!-- Preview Box -->
    <label for="technology_image"
        class="cursor-pointer border-2 border-dashed border-slate-300 rounded-2xl h-64 flex items-center justify-center overflow-hidden relative">

        <!-- Placeholder -->
        <div id="technology_image_placeholder" class="text-slate-500 text-lg {{ fieldValue($technology, 'technology_image') ? 'hidden' : '' }}">
            Upload Technology Background
        </div>

        <!-- Preview -->
        <img
            id="technology_image_preview"
            src="{{ fieldValue($technology, 'technology_image') ? asset(fieldValue($technology, 'technology_image')) : '' }}"
            class="{{ fieldValue($technology, 'technology_image') ? '' : 'hidden' }} absolute inset-0 w-full h-full object-cover"
            alt="Technology Preview">

    </label>

    <!-- Hidden File Input -->
    <input
        id="technology_image"
        type="file"
        name="technology_image"
        accept="image/*"
        class="hidden image-upload">

            </div>

            <!-- RIGHT -->
            <div class="space-y-4">

                <div>
                    <label class="block font-semibold mb-2">
                        Main Heading
                    </label>

                    <input
                        type="text"
                        name="technology_heading"
                        class="w-full border rounded-xl p-3"
                        value="{{ old('technology_heading', fieldValue($technology, 'technology_heading')) }}">
                </div>

                <div>
                    <label class="block font-semibold mb-2">
                        Description
                    </label>

                    <textarea
                        name="technology_description"
                        class="w-full border rounded-xl p-3 h-32">
                    {{ old('technology_description', fieldValue($technology, 'technology_description')) }}</textarea>
                </div>

            </div>

        </div>

        <!-- REPEATER -->
        <div class="mt-10">

            <div class="flex justify-between items-center mb-4">

                <h3 class="text-2xl font-bold">
                    Technology Features
                </h3>

                <button
                    type="button"
                    id="addFeature"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl">
                    + Add Feature Item
                </button>

            </div>

            <div id="featureWrapper">

                <!-- ITEM -->
                <div class="feature-item border rounded-2xl p-6 mb-5 relative bg-slate-50">

                    <button
                        type="button"
                        class="removeFeature absolute top-4 right-4 text-red-600 font-bold">
                        Remove
                    </button>

                    <div class="grid md:grid-cols-3 gap-4">

                        <div>
                            <label class="block font-semibold mb-2">
                                Icon
                            </label>

                            <input
                                type="text"
                                name="feature_icon[]"
                                placeholder="fa-solid fa-solar-panel"
                                class="w-full border rounded-xl p-3">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">
                                Title
                            </label>

                            <input
                                type="text"
                                name="feature_title[]"
                                class="w-full border rounded-xl p-3">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">
                                Description
                            </label>

                            <textarea
                                name="feature_description[]"
                                class="w-full border rounded-xl p-3 h-28"></textarea>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- UPDATE BUTTON -->
        <div class="pt-6 flex justify-end">

            <button
                type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition">

                Update Technology Section

            </button>

        </div>

    </form>

</div>


{{-- <textarea
    id="editor"
    name="technology_description"
    class="w-full border rounded-xl p-3 h-32">{{ old('technology_description', fieldValue($technology, 'technology_description')) }}</textarea> --}}



    
<script>
document.querySelectorAll('.image-upload').forEach(input => {
    input.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();

        reader.onload = function (event) {
            // Assuming each input has its own preview
            const preview = document.querySelector(`#${input.id}_preview`);
            const placeholder = document.querySelector(`#${input.id}_placeholder`);

            preview.src = event.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };

        reader.readAsDataURL(file);
    });
});


document.getElementById('addFeature').addEventListener('click', function () {

    let wrapper = document.getElementById('featureWrapper');

    let html = `
        <div class="feature-item border rounded-2xl p-6 mb-5 relative bg-slate-50">

            <button
                type="button"
                class="removeFeature absolute top-4 right-4 text-red-600 font-bold">
                Remove
            </button>

            <div class="grid md:grid-cols-3 gap-4">

                <div>
                    <label class="block font-semibold mb-2">
                        Icon
                    </label>

                    <input
                        type="text"
                        name="feature_icon[]"
                        placeholder="fa-solid fa-solar-panel"
                        class="w-full border rounded-xl p-3">
                </div>

                <div>
                    <label class="block font-semibold mb-2">
                        Title
                    </label>

                    <input
                        type="text"
                        name="feature_title[]"
                        class="w-full border rounded-xl p-3">
                </div>

                <div>
                    <label class="block font-semibold mb-2">
                        Description
                    </label>

                    <textarea
                        name="feature_description[]"
                        class="w-full border rounded-xl p-3 h-28"></textarea>
                </div>

            </div>

        </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', html);

});

document.addEventListener('click', function (e) {

    if (e.target.classList.contains('removeFeature')) {
        e.target.closest('.feature-item').remove();
    }

});
</script>