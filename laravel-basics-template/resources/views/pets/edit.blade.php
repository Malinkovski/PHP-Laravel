
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Pet</title>
</head>
<body>

    <h1>Edit Pet</h1>

    <form action="{{ route('pets.update', $pet->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Pet Name:</label>
        <input type="text" name="pet_name"
               value="{{ old('pet_name', $pet->pet_name) }}">
        @error('pet_name')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Pet Type:</label>
        <select name="pet_type">
            <option value="">Select type</option>
            <option value="Dog" {{ old('pet_type', $pet->pet_type) == 'Dog' ? 'selected' : '' }}>Dog</option>
            <option value="Cat" {{ old('pet_type', $pet->pet_type) == 'Cat' ? 'selected' : '' }}>Cat</option>
            <option value="Bird" {{ old('pet_type', $pet->pet_type) == 'Bird' ? 'selected' : '' }}>Bird</option>
            <option value="Other" {{ old('pet_type', $pet->pet_type) == 'Other' ? 'selected' : '' }}>Other</option>
        </select>
        @error('pet_type')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Breed (optional):</label>
        <input type="text" name="breed"
               value="{{ old('breed', $pet->breed) }}">
        @error('breed')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Birth Date:</label>
        <input type="date" name="birth_date"
               value="{{ old('birth_date', $pet->birth_date) }}">
        @error('birth_date')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Owner Full Name:</label>
        <input type="text" name="owner_name"
               value="{{ old('owner_name', $pet->owner_name) }}">
        @error('owner_name')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Owner Phone:</label>
        <input type="text" name="owner_phone"
               value="{{ old('owner_phone', $pet->owner_phone) }}">
        @error('owner_phone')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Next Vaccination Date (optional):</label>
        <input type="date" name="next_vaccination_date"
               value="{{ old('next_vaccination_date', $pet->next_vaccination_date) }}">
        @error('next_vaccination_date')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Update Pet</button>
    </form>

    <br>
    <a href="{{ route('pets.index') }}">Back to Pets</a>

</body>
</html>
