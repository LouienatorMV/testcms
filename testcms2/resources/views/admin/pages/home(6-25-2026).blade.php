
<div class="content-section__list" style="margin-top: 2em;">
        <section id="" class="content-section rounded-md" style="background: #fff; margin-bottom: 1em; padding: 1em;">
        <div class="content-section__inner">


            {{-- Image --}}
            <div class="content-image" id="">
                <input type="file" value="input image" name="">
            </div>

            <div class="content-text" id="">
                <input type="text" value="" name="">
            </div>

            <div class="content-text" id="">
                <input type="text" value="" name="">
            </div>

            <div class="content-textarea" id="">
                <textarea value="" name=""></textarea>
            </div>

            <div class="content-text" id="">
                <input type="text" value="" name="">
            </div>

            <div class="content-text" id="">
                <input type="text" value="" name="">
            </div>


            
            <div class="content-list" style="margin-top: 1em;">
                <div class="content-list__inner">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Image</button>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Text/Label</button>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Textarea</button>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Button</button>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Ordered List</button>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Unordered List</button>
                </div>
            </div>

            

        </div>
    </section>
</div>


<div class="add-section" style="margin-top: 1em;">
    <form action="{{ route('sections.store', $page) }}" method="POST">
    @csrf

    <button
        id="addSectionBtn"
        type="button"
        style="background: rgb(216 255 0); font-weight: 500;"
        class="rounded-md px-4 py-2 bg-blue-600"
    >
        Add Section
    </button>
</form>

</div>

<div id="sectionsContainer">

    {{-- sdfdsdsfsdf --}}
    @foreach($page->sections as $section)
        <div class="section" id="{{ $section->id }}">
            <h3>{{ $section->name }}</h3>

            <p>Section ID: {{ $section->id }}</p>
        </div>
    @endforeach
</div>  

<script>
    document.getElementById('addSectionBtn').addEventListener( 'click', function() {
        
    });
    // document.getElementById('addSectionBtn').addEventListener('click', function(e) {
    //     // e.preventDefault();

    //     document.getElementById('sectionsContainer') //toggle display

    //     fetch("{{ route('sections.store', $page) }}", {
    //     method: "POST",
    //     headers: {
    //         "X-CSRF-TOKEN": document
    //             .querySelector('meta[name="csrf-token"]')
    //             .getAttribute("content"),
    //         "Accept": "application/json"
    //     }
    // })
    // .then(async response => {

    //     console.log('Status:', response.status);

    //     const text = await response.text();

    //     console.log('Raw Response:', text);

    //     return text;
    // })
    // .catch(error => console.error(error));
    // });
</script>
