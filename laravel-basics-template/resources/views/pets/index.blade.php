
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Veterinary Pet Management</title>
</head>
<body>

    <h1>Registered Pets</h1>

    <a href="{{ route('pets.create') }}">Add New Pet</a>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Breed</th>
                <th>Birth Date</th>
                <th>Owner</th>
                <th>Owner Phone</th>
                <th>Next Vaccination</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pets as $pet)
                <tr>
                    <td>{{ $pet->pet_name }}</td>
                    <td>{{ $pet->pet_type }}</td>
                    <td>{{ $pet->breed ?: '-' }}</td>
                    <td>{{ $pet->birth_date }}</td>
                    <td>{{ $pet->owner_name }}</td>
                    <td>{{ $pet->owner_phone }}</td>
                    <td>{{ $pet->next_vaccination_date ?: 'Не е закажана' }}</td>

                    <td>
                        <a href="{{ route('pets.edit', $pet->id) }}">Edit</a>

                        <form action="{{ route('pets.destroy', $pet->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
