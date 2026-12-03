# Lab 5 --- Mountain Trails: Complete implementation

Use a COPY of the Lab 4 Laravel starter project. The following is the
implementation file-by-file. Create the listed files and paste their
contents.

## Commands

``` bash
composer install
php artisan key:generate
php artisan make:model Mountain -m
php artisan make:model Trail -m
php artisan make:controller MountainController --resource
php artisan make:controller TrailController --resource
php artisan make:request StoreMountainRequest
php artisan make:request UpdateMountainRequest
php artisan make:request StoreTrailRequest
php artisan make:request UpdateTrailRequest
php artisan make:seeder MountainSeeder
php artisan make:seeder TrailSeeder
php artisan make:enum TrailDifficultyEnum --string
```

If `.env` and `APP_KEY` already exist in the copied project, keep them.

## `app/Enums/TrailDifficultyEnum.php`

``` php
<?php
namespace App\Enums;

enum TrailDifficultyEnum: string
{
    case EASY = 'easy';
    case MEDIUM = 'medium';
    case HARD = 'hard';
}
```

## Migration: `create_mountains_table`

``` php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mountains', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mountains');
    }
};
```

## Migration: `create_trails_table`

``` php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trails', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('difficulty');
            $table->foreignId('mountain_id')->constrained()->cascadeOnDelete();
            $table->text('recommended_equipment');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trails');
    }
};
```

## `app/Models/Mountain.php`

``` php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mountain extends Model
{
    protected $fillable = ['name'];

    public function trails(): HasMany
    {
        return $this->hasMany(Trail::class);
    }
}
```

## `app/Models/Trail.php`

``` php
<?php
namespace App\Models;

use App\Enums\TrailDifficultyEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trail extends Model
{
    protected $fillable = [
        'name', 'description', 'difficulty', 'mountain_id', 'recommended_equipment'
    ];

    protected function casts(): array
    {
        return ['difficulty' => TrailDifficultyEnum::class];
    }

    public function mountain(): BelongsTo
    {
        return $this->belongsTo(Mountain::class);
    }
}
```

## `app/Http/Requests/StoreMountainRequest.php`

``` php
<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMountainRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return ['name' => 'required|string|max:255|unique:mountains,name'];
    }
}
```

## `app/Http/Requests/UpdateMountainRequest.php`

``` php
<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMountainRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('mountains', 'name')->ignore($this->route('mountain')),
            ],
        ];
    }
}
```

## `app/Http/Requests/StoreTrailRequest.php`

``` php
<?php
namespace App\Http\Requests;

use App\Enums\TrailDifficultyEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTrailRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'difficulty' => ['required', Rule::enum(TrailDifficultyEnum::class)],
            'mountain_id' => 'required|exists:mountains,id',
            'recommended_equipment' => 'required|string',
        ];
    }
}
```

## `app/Http/Requests/UpdateTrailRequest.php`

``` php
<?php
namespace App\Http\Requests;

use App\Enums\TrailDifficultyEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTrailRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'difficulty' => ['required', Rule::enum(TrailDifficultyEnum::class)],
            'mountain_id' => 'required|exists:mountains,id',
            'recommended_equipment' => 'required|string',
        ];
    }
}
```

## `app/Http/Controllers/MountainController.php`

``` php
<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreMountainRequest;
use App\Http\Requests\UpdateMountainRequest;
use App\Models\Mountain;

class MountainController extends Controller
{
    public function index()
    {
        $mountains = Mountain::latest()->paginate(10);
        return view('mountains.index', compact('mountains'));
    }

    public function create()
    {
        return view('mountains.create');
    }

    public function store(StoreMountainRequest $request)
    {
        Mountain::create($request->validated());
        return redirect()->route('mountains.index')->with('success', 'Mountain created successfully.');
    }

    public function show(Mountain $mountain)
    {
        $mountain->load('trails');
        return view('mountains.show', compact('mountain'));
    }

    public function edit(Mountain $mountain)
    {
        return view('mountains.edit', compact('mountain'));
    }

    public function update(UpdateMountainRequest $request, Mountain $mountain)
    {
        $mountain->update($request->validated());
        return redirect()->route('mountains.index')->with('success', 'Mountain updated successfully.');
    }

    public function destroy(Mountain $mountain)
    {
        $mountain->delete();
        return redirect()->route('mountains.index')->with('success', 'Mountain deleted successfully.');
    }
}
```

## `app/Http/Controllers/TrailController.php`

``` php
<?php
namespace App\Http\Controllers;

use App\Enums\TrailDifficultyEnum;
use App\Http\Requests\StoreTrailRequest;
use App\Http\Requests\UpdateTrailRequest;
use App\Models\Mountain;
use App\Models\Trail;
use Illuminate\Http\Request;

class TrailController extends Controller
{
    public function index(Request $request)
    {
        $trails = Trail::with('mountain')
            ->when($request->filled('difficulty'), fn ($query) =>
                $query->where('difficulty', $request->difficulty))
            ->latest()->paginate(10)->appends($request->query());

        $difficulties = TrailDifficultyEnum::cases();
        return view('trails.index', compact('trails', 'difficulties'));
    }

    public function create()
    {
        $mountains = Mountain::all();
        $difficulties = TrailDifficultyEnum::cases();
        return view('trails.create', compact('mountains', 'difficulties'));
    }

    public function store(StoreTrailRequest $request)
    {
        Trail::create($request->validated());
        return redirect()->route('trails.index')->with('success', 'Trail created successfully.');
    }

    public function show(Trail $trail)
    {
        $trail->load('mountain');
        return view('trails.show', compact('trail'));
    }

    public function edit(Trail $trail)
    {
        $mountains = Mountain::all();
        $difficulties = TrailDifficultyEnum::cases();
        return view('trails.edit', compact('trail', 'mountains', 'difficulties'));
    }

    public function update(UpdateTrailRequest $request, Trail $trail)
    {
        $trail->update($request->validated());
        return redirect()->route('trails.index')->with('success', 'Trail updated successfully.');
    }

    public function destroy(Trail $trail)
    {
        $trail->delete();
        return redirect()->route('trails.index')->with('success', 'Trail deleted successfully.');
    }
}
```

## `routes/web.php`

``` php
<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MountainController;
use App\Http\Controllers\TrailController;

Route::get('/', fn () => redirect()->route('mountains.index'));
Route::resource('mountains', MountainController::class);
Route::resource('trails', TrailController::class);
```

## `database/seeders/MountainSeeder.php`

``` php
<?php
namespace Database\Seeders;

use App\Models\Mountain;
use Illuminate\Database\Seeder;

class MountainSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Korab', 'Titov Vrv', 'Pelister', 'Jablanica', 'Galicica',
            'Solunska Glava', 'Ljuboten', 'Bistra', 'Shar Planina', 'Vodno',
            'Osogovo', 'Jakupica', 'Kozuf', 'Nidze', 'Golem Kozjak'
        ] as $name) {
            Mountain::create(['name' => $name]);
        }
    }
}
```

## `database/seeders/TrailSeeder.php`

``` php
<?php
namespace Database\Seeders;

use App\Enums\TrailDifficultyEnum;
use App\Models\Mountain;
use App\Models\Trail;
use Illuminate\Database\Seeder;

class TrailSeeder extends Seeder
{
    public function run(): void
    {
        $mountains = Mountain::all();
        $faker = fake();

        for ($i = 0; $i < 30; $i++) {
            Trail::create([
                'name' => $faker->words(3, true),
                'description' => $faker->paragraph(3),
                'difficulty' => $faker->randomElement(TrailDifficultyEnum::cases())->value,
                'mountain_id' => $mountains->random()->id,
                'recommended_equipment' => $faker->words(8, true),
            ]);
        }
    }
}
```

## `database/seeders/DatabaseSeeder.php`

``` php
<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([MountainSeeder::class, TrailSeeder::class]);
    }
}
```

## Blade views

Create `resources/views/mountains` and `resources/views/trails`.

### `resources/views/layout.blade.php`

``` blade
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Mountain Trails</title></head>
<body>
<nav>
    <a href="{{ route('mountains.index') }}">Mountains</a> |
    <a href="{{ route('trails.index') }}">Trails</a>
</nav>
@if(session('success')) <p>{{ session('success') }}</p> @endif
@yield('content')
</body>
</html>
```

### `resources/views/mountains/index.blade.php`

``` blade
@extends('layout')
@section('content')
<h1>Mountains</h1>
<a href="{{ route('mountains.create') }}">Add Mountain</a>
<table border="1">
<tr><th>Name</th><th>Actions</th></tr>
@foreach($mountains as $mountain)
<tr>
<td><a href="{{ route('mountains.show', $mountain) }}">{{ $mountain->name }}</a></td>
<td>
<a href="{{ route('mountains.edit', $mountain) }}">Edit</a>
<form action="{{ route('mountains.destroy', $mountain) }}" method="POST" style="display:inline">
@csrf @method('DELETE') <button>Delete</button>
</form>
</td>
</tr>
@endforeach
</table>
{{ $mountains->links() }}
@endsection
```

### `resources/views/mountains/create.blade.php`

``` blade
@extends('layout')
@section('content')
<h1>Create Mountain</h1>
<form action="{{ route('mountains.store') }}" method="POST">
@csrf
<input name="name" value="{{ old('name') }}" placeholder="Mountain name">
@error('name') <p>{{ $message }}</p> @enderror
<button>Save</button>
</form>
@endsection
```

### `resources/views/mountains/edit.blade.php`

``` blade
@extends('layout')
@section('content')
<h1>Edit Mountain</h1>
<form action="{{ route('mountains.update', $mountain) }}" method="POST">
@csrf @method('PUT')
<input name="name" value="{{ old('name', $mountain->name) }}">
@error('name') <p>{{ $message }}</p> @enderror
<button>Update</button>
</form>
@endsection
```

### `resources/views/mountains/show.blade.php`

``` blade
@extends('layout')
@section('content')
<h1>{{ $mountain->name }}</h1>
<table border="1">
<tr><th>Trail</th><th>Difficulty</th></tr>
@foreach($mountain->trails as $trail)
<tr><td>{{ $trail->name }}</td><td>{{ $trail->difficulty->value }}</td></tr>
@endforeach
</table>
<a href="{{ route('mountains.index') }}">Back</a>
@endsection
```

### `resources/views/trails/index.blade.php`

``` blade
@extends('layout')
@section('content')
<h1>Trails</h1>
<a href="{{ route('trails.create') }}">Add Trail</a>
<form method="GET" action="{{ route('trails.index') }}">
<select name="difficulty">
<option value="">All</option>
@foreach($difficulties as $difficulty)
<option value="{{ $difficulty->value }}" @selected(request('difficulty') === $difficulty->value)>
{{ ucfirst($difficulty->value) }}
</option>
@endforeach
</select>
<button>Filter</button>
</form>
<table border="1">
<tr><th>Name</th><th>Difficulty</th><th>Mountain</th><th>Actions</th></tr>
@foreach($trails as $trail)
<tr>
<td><a href="{{ route('trails.show', $trail) }}">{{ $trail->name }}</a></td>
<td>{{ $trail->difficulty->value }}</td>
<td>{{ $trail->mountain->name }}</td>
<td>
<a href="{{ route('trails.edit', $trail) }}">Edit</a>
<form action="{{ route('trails.destroy', $trail) }}" method="POST" style="display:inline">
@csrf @method('DELETE') <button>Delete</button>
</form>
</td>
</tr>
@endforeach
</table>
{{ $trails->links() }}
@endsection
```

### `resources/views/trails/create.blade.php`

``` blade
@extends('layout')
@section('content')
<h1>Create Trail</h1>
<form action="{{ route('trails.store') }}" method="POST">
@csrf
<label>Name</label><input name="name" value="{{ old('name') }}">
@error('name') <p>{{ $message }}</p> @enderror

<label>Description</label><textarea name="description">{{ old('description') }}</textarea>
@error('description') <p>{{ $message }}</p> @enderror

<label>Difficulty</label>
<select name="difficulty">
<option value="">Select difficulty</option>
@foreach($difficulties as $difficulty)
<option value="{{ $difficulty->value }}" @selected(old('difficulty') === $difficulty->value)>{{ ucfirst($difficulty->value) }}</option>
@endforeach
</select>
@error('difficulty') <p>{{ $message }}</p> @enderror

<label>Mountain</label>
<select name="mountain_id">
<option value="">Select mountain</option>
@foreach($mountains as $mountain)
<option value="{{ $mountain->id }}" @selected(old('mountain_id') == $mountain->id)>{{ $mountain->name }}</option>
@endforeach
</select>
@error('mountain_id') <p>{{ $message }}</p> @enderror

<label>Recommended equipment</label><textarea name="recommended_equipment">{{ old('recommended_equipment') }}</textarea>
@error('recommended_equipment') <p>{{ $message }}</p> @enderror
<button>Save</button>
</form>
@endsection
```

### `resources/views/trails/edit.blade.php`

``` blade
@extends('layout')
@section('content')
<h1>Edit Trail</h1>
<form action="{{ route('trails.update', $trail) }}" method="POST">
@csrf @method('PUT')
<label>Name</label><input name="name" value="{{ old('name', $trail->name) }}">
@error('name') <p>{{ $message }}</p> @enderror

<label>Description</label><textarea name="description">{{ old('description', $trail->description) }}</textarea>
@error('description') <p>{{ $message }}</p> @enderror

<label>Difficulty</label>
<select name="difficulty">
@foreach($difficulties as $difficulty)
<option value="{{ $difficulty->value }}" @selected(old('difficulty', $trail->difficulty->value) === $difficulty->value)>{{ ucfirst($difficulty->value) }}</option>
@endforeach
</select>
@error('difficulty') <p>{{ $message }}</p> @enderror

<label>Mountain</label>
<select name="mountain_id">
@foreach($mountains as $mountain)
<option value="{{ $mountain->id }}" @selected(old('mountain_id', $trail->mountain_id) == $mountain->id)>{{ $mountain->name }}</option>
@endforeach
</select>
@error('mountain_id') <p>{{ $message }}</p> @enderror

<label>Recommended equipment</label>
<textarea name="recommended_equipment">{{ old('recommended_equipment', $trail->recommended_equipment) }}</textarea>
@error('recommended_equipment') <p>{{ $message }}</p> @enderror
<button>Update</button>
</form>
@endsection
```

### `resources/views/trails/show.blade.php`

``` blade
@extends('layout')
@section('content')
<h1>{{ $trail->name }}</h1>
<p>{{ $trail->description }}</p>
<p>Difficulty: {{ $trail->difficulty->value }}</p>
<p>Mountain: {{ $trail->mountain->name }}</p>
<p>Recommended equipment: {{ $trail->recommended_equipment }}</p>
<a href="{{ route('trails.index') }}">Back</a>
@endsection
```

## Run it

``` bash
php artisan migrate:fresh --seed
php artisan route:list
php artisan serve
```

**Warning:** `migrate:fresh` deletes all tables/data in the selected
database. Use only in your Lab 5 copy.

Open `/mountains` and `/trails`.

## Requirements covered

-   Mountains and trails with one-to-many relationship.
-   Foreign key and cascade delete.
-   Difficulty enum generates select options.
-   Separate store/update Form Requests for both models.
-   Mountain unique validation; update ignores the current mountain.
-   Trail description min 50; difficulty enum rule; mountain `exists`
    rule.
-   CRUD for both resources, including Show.
-   Mountain Show lists trails and difficulty.
-   Trail index displays mountain and difficulty.
-   Flash success messages.
-   Pagination 10 per page.
-   Difficulty filter retained with `appends()`.
-   Faker seeders create 15 mountains and 30 trails.
