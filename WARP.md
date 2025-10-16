# WARP.md

This file provides guidance to WARP (warp.dev) when working with code in this repository.

Project overview
- Framework: Laravel 12 (PHP ^8.2)
- Frontend tooling: Vite + Tailwind CSS 4 plugin; Bootstrap 5 via CDN in Blade layout
- Domain: Simple Portfolio with Project entries (name, description, url)

Common commands
- Install dependencies
  ```bash path=null start=null
  composer install
  npm install
  ```
- Environment setup (only if not already configured)
  ```bash path=null start=null
  copy .env.example .env   # On PowerShell: Copy-Item .env.example .env
  php artisan key:generate
  php artisan migrate
  ```
- Run the app during development
  - All-in-one (PHP server, queue listener, logs, Vite) via Composer script:
    ```bash path=null start=null
    composer run dev
    ```
  - Or run individually:
    ```bash path=null start=null
    php artisan serve
    npm run dev
    ```
- Build assets for production
  ```bash path=null start=null
  npm run build
  ```
- Tests
  - Run full suite:
    ```bash path=null start=null
    composer test
    ```
  - Run a single test file:
    ```bash path=null start=null
    php artisan test tests/Feature/ExampleTest.php
    ```
  - Run a single test by name (filter):
    ```bash path=null start=null
    php artisan test --filter "test_example"
    ```
- Lint/format (Laravel Pint)
  ```bash path=null start=null
  ./vendor/bin/pint
  ./vendor/bin/pint --test   # check only, no changes
  ```
- Database
  ```bash path=null start=null
  php artisan migrate
  php artisan migrate:fresh --seed
  ```

Architecture and code structure
- High-level
  - Standard Laravel MVC layout with Blade templates. No auth scaffolding installed yet.
  - Projects feature uses a minimalist resource setup: list, create, store. Publicly accessible.
  - PHPUnit is configured to use in-memory SQLite for tests (phpunit.xml).
  - Asset pipeline: vite.config.js with laravel-vite-plugin and Tailwind CSS 4 plugin; Bootstrap CSS/JS loaded via CDN in the Blade layout.

- Key paths
  - Routing: routes/web.php
    ```php path=C:\Users\Denrey\projects\laravel-portfolio\routes\web.php start=1
    <?php
    
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\ProjectController;
    
    Route::get('/', [ProjectController::class, 'index']);
    Route::resource('projects', ProjectController::class)->only(['index', 'create', 'store']);
    ```
  - Controller: app/Http/Controllers/ProjectController.php
    ```php path=C:\Users\Denrey\projects\laravel-portfolio\app\Http\Controllers\ProjectController.php start=1
    <?php
    
    namespace App\Http\Controllers;
    
    use App\Models\Project;
    use Illuminate\Http\Request;
    
    class ProjectController extends Controller
    {
        public function index()
        {
            $projects = Project::latest()->get();
            return view('projects.index', compact('projects'));
        }
    
        public function create()
        {
            return view('projects.create');
        }
    
        public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'url' => ['nullable', 'url', 'max:255'],
            ]);
    
            Project::create($validated);
    
            return redirect()->route('projects.index')->with('status', 'Project created!');
        }
    }
    ```
  - Model: app/Models/Project.php
    ```php path=C:\Users\Denrey\projects\laravel-portfolio\app\Models\Project.php start=1
    <?php
    
    namespace App\Models;
    
    use Illuminate\Database\Eloquent\Model;
    
    class Project extends Model
    {
        protected $fillable = [
            'name',
            'description',
            'url',
        ];
    }
    ```
  - Database: database/migrations/2025_09_26_040627_create_projects_table.php
    ```php path=C:\Users\Denrey\projects\laravel-portfolio\database\migrations\2025_09_26_040627_create_projects_table.php start=1
    <?php
    
    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;
    
    return new class extends Migration
    {
        public function up(): void
        {
            Schema::create('projects', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->string('url')->nullable();
                $table->timestamps();
            });
        }
    
        public function down(): void
        {
            Schema::dropIfExists('projects');
        }
    };
    ```
  - Views:
    - Layout: resources/views/layouts/app.blade.php loads Bootstrap and renders @yield('content')
    - Projects pages: resources/views/projects/index.blade.php and create.blade.php

Notable tooling
- Composer scripts
  - dev: runs PHP server, queue listener, Pail logs, and Vite concurrently.
  - test: clears config cache and runs artisan test.
- phpunit.xml config uses in-memory SQLite and disables non-essential features in tests.

Important notes for future changes
- Authentication is configured (config/auth.php) but no scaffolding (e.g., Breeze/Jetstream) is installed. If you add login/registration, prefer Laravel Breeze for minimal scaffolding, then protect project creation routes with auth middleware.
- If you add file uploads (e.g., project images), remember to:
  - Add columns to the projects table (e.g., cover_image) via a new migration.
  - Validate and store uploads using the public disk, and run `php artisan storage:link` once.
  - Serve files from storage via Storage::url().
