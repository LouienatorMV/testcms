
<table class="table-auto w-full text-left" style="max-width: 400px;">
    <thead>
        <tr>
            <th class="px-4 py-2">Name</th>
            <th class="px-4 py-2">Date Registered</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr>
                <td class="border px-4 py-2">{{ $user->name }}</td>
                <td class="border px-4 py-2">{{ $user->created_at->format('m-d-Y') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>