# Lab 4 --- Veterinary Pet Management System (Our Exact Implementation)

This is the code we created for the veterinary pet-management exercise.
It is not a set of examples: these are the files and commands used in
our project. The bonus statistics are intentionally excluded.

------------------------------------------------------------------------

## 1. Commands we ran

Run these from the Laravel project folder:

``` bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

We generated the model, controller and migration with:

``` bash
php artisan make:model Pet -mc
```

After editing the pets migration, we ran:

``` bash
php artisan migrate
```

To inspect routes:

``` bash
php artisan route:list
```

After changing `.env` or configuration:

``` bash
php artisan config:clear
```

------------------------------------------------------------------------

## 2. `.env` changes

These are the relevant settings we used:

``` env
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
```

The project started with `SESSION_DRIVER=database`; we changed it to
`file`.

------------------------------------------------------------------------

## 3. Migration

File: `database/migrations/...create_pets_table.php`

``` php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->string('pet_name');
            $table->string('pet_type');
            $table->string('breed')->nullable();
            $table->date('birth_date');
            $table->string('owner_name');
            $table->string('owner_phone');
            $table->date('next_vaccination_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
```

------------------------------------------------------------------------

## 4. Model

File: `app/Models/Pet.php`

``` php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $guarded = ['id'];
}
```

------------------------------------------------------------------------

## 5. Controller

File: `app/Http/Controllers/PetController.php`

``` php
<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    // Display all pets
    public function index()
    {
        $pets = Pet::all();

        return view('pets.index', compact('pets'));
    }

    // Show form for adding a pet
    public function create()
    {
        return view('pets.create');
    }

    // Save a new pet
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_name' => 'required|string|max:255',
            'pet_type' => 'required|in:Dog,Cat,Bird,Other',
            'breed' => 'nullable|string|max:255',
            'birth_date' => 'required|date',
            'owner_name' => 'required|string|max:255',
            'owner_phone' => 'required|string|max:50',
            'next_vaccination_date' => 'nullable|date',
        ]);

        Pet::create($validated);

        return redirect()->route('pets.index');
    }

    // Show form for editing a pet
    public function edit(Pet $pet)
    {
        return view('pets.edit', compact('pet'));
    }

    // Update an existing pet
    public function update(Request $request, Pet $pet)
    {
        $validated = $request->validate([
            'pet_name' => 'required|string|max:255',
            'pet_type' => 'required|in:Dog,Cat,Bird,Other',
            'breed' => 'nullable|string|max:255',
            'birth_date' => 'required|date',
            'owner_name' => 'required|string|max:255',
            'owner_phone' => 'required|string|max:50',
            'next_vaccination_date' => 'nullable|date',
        ]);

        $pet->update($validated);

        return redirect()->route('pets.index');
    }

    // Delete a pet
    public function destroy(Pet $pet)
    {
        $pet->delete();

        return redirect()->route('pets.index');
    }
}
```

------------------------------------------------------------------------

## 6. Routes

File: `routes/web.php`

Keep any existing starter routes. Add this import with the other
imports:

``` php
use App\Http\Controllers\PetController;
```

Add this route:

``` php
Route::resource('pets', PetController::class)->except('show');
```

------------------------------------------------------------------------

## 7. Index view

File: `resources/views/pets/index.blade.php`

``` blade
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
```

------------------------------------------------------------------------

## 8. Create view

File: `resources/views/pets/create.blade.php`

``` blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Pet</title>
</head>
<body>

    <h1>Add New Pet</h1>

    <form action="{{ route('pets.store') }}" method="POST">
        @csrf

        <label>Pet Name:</label>
        <input type="text" name="pet_name" value="{{ old('pet_name') }}">
        @error('pet_name')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Pet Type:</label>
        <select name="pet_type">
            <option value="">Select type</option>
            <option value="Dog" {{ old('pet_type') == 'Dog' ? 'selected' : '' }}>Dog</option>
            <option value="Cat" {{ old('pet_type') == 'Cat' ? 'selected' : '' }}>Cat</option>
            <option value="Bird" {{ old('pet_type') == 'Bird' ? 'selected' : '' }}>Bird</option>
            <option value="Other" {{ old('pet_type') == 'Other' ? 'selected' : '' }}>Other</option>
        </select>
        @error('pet_type')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Breed (optional):</label>
        <input type="text" name="breed" value="{{ old('breed') }}">
        @error('breed')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Birth Date:</label>
        <input type="date" name="birth_date" value="{{ old('birth_date') }}">
        @error('birth_date')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Owner Full Name:</label>
        <input type="text" name="owner_name" value="{{ old('owner_name') }}">
        @error('owner_name')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Owner Phone:</label>
        <input type="text" name="owner_phone" value="{{ old('owner_phone') }}">
        @error('owner_phone')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label>Next Vaccination Date (optional):</label>
        <input type="date" name="next_vaccination_date"
               value="{{ old('next_vaccination_date') }}">
        @error('next_vaccination_date')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Save Pet</button>
    </form>

    <br>
    <a href="{{ route('pets.index') }}">Back to Pets</a>

</body>
</html>
```

------------------------------------------------------------------------

## 9. Edit view

File: `resources/views/pets/edit.blade.php`

``` blade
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
```

------------------------------------------------------------------------

## 10. PHP 8.5 fix we applied

In `config/database.php`, we found two uses of:

``` php
PDO::MYSQL_ATTR_SSL_CA
```

We replaced both with:

``` php
Pdo\Mysql::ATTR_SSL_CA
```

Then we ran:

``` bash
php artisan config:clear
```

We also changed `.env` from `SESSION_DRIVER=database` to
`SESSION_DRIVER=file`. This project needed the PHP 8.5 deprecation fix
for the form submissions to work correctly.

------------------------------------------------------------------------

## 11. Final project structure

``` text
app/
    Http/
        Controllers/
            PetController.php
    Models/
        Pet.php

database/
    migrations/
        ...create_pets_table.php

resources/
    views/
        pets/
            index.blade.php
            create.blade.php
            edit.blade.php

routes/
    web.php
```

## CRUD flow we implemented

-   **Read:** `/pets` → `index()` → `Pet::all()` → `index.blade.php`
-   **Create:** `/pets/create` → `create()` → form → `store()` →
    `Pet::create()`
-   **Update:** `/pets/{pet}/edit` → `edit()` → prefilled form →
    `update()` → `$pet->update()`
-   **Delete:** delete form → `destroy()` → `$pet->delete()`

The bonus statistics are not included.
