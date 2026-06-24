
<div class="add-section" style="margin-top: 1em;">
    <form action="{{ route('sections.store', $page) }}" method="POST">
    @csrf

    <button
        id="addSectionBtn"
        type="button"
        style="padding: 0.6em 2em; background: rgb(216 255 0); font-weight: 500; border-radius: 10px;"
    >
        Add Section
    </button>
</form>
</div>

<div id="sectionsContainer">
@foreach($page->sections as $section)

    <div class="section" id="{{ $section->id }}">
        <h3>{{ $section->name }}</h3>

        <p>Section ID: {{ $section->id }}</p>
    </div>

@endforeach
</div>  

<script>
document.getElementById('addSectionBtn').addEventListener('click', function(e) {
    e.preventDefault();

    fetch("{{ route('sections.store', $page) }}", {
    method: "POST",
    headers: {
        "X-CSRF-TOKEN": document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content"),
        "Accept": "application/json"
    }
})
.then(async response => {

    console.log('Status:', response.status);

    const text = await response.text();

    console.log('Raw Response:', text);

    return text;
})
.catch(error => console.error(error));
});
</script>
