<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_create(): void
    {
        $response = $this->get(route('projects.create'));

        $response->assertRedirect(route('login'));
    }

    public function test_guest_is_redirected_from_store_and_project_not_created(): void
    {
        $response = $this->post(route('projects.store'), []);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_authenticated_user_can_create_project_with_cover_image(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $payload = [
            'name' => 'My Test Project',
            'description' => 'A sample description for testing uploads.',
            'url' => 'https://example.com',
'cover_image' => UploadedFile::fake()->create('cover.jpg', 10, 'image/jpeg'),
        ];

        $response = $this->actingAs($user)->post(route('projects.store'), $payload);

        $response->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'name' => 'My Test Project',
            'url' => 'https://example.com',
        ]);

        $project = Project::where('name', 'My Test Project')->first();
        $this->assertNotNull($project);
        $this->assertNotNull($project->cover_image);

        Storage::disk('public')->assertExists($project->cover_image);
    }
}