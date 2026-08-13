<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_rejects_invalid_credentials(): void
    {
        $this->post('/admin/login', [
            'email' => 'nobody@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    public function test_owner_can_open_dashboard_and_manage_projects(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::query()->where('role', UserRole::Owner)->first();

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Tableau de bord');

        $this->actingAs($user)
            ->post('/admin/projects', [
                'name' => 'Projet test',
                'excerpt' => 'Description courte',
                'status' => 'draft',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('projects', ['name' => 'Projet test']);

        $project = Project::query()->where('name', 'Projet test')->first();

        $this->actingAs($user)
            ->from('/admin/projects/'.$project->id.'/edit')
            ->put('/admin/projects/'.$project->id, [
                'name' => 'Projet test',
                'status' => 'published',
                'excerpt' => 'Publié',
            ])
            ->assertRedirect();
    }

    public function test_editor_cannot_open_settings(): void
    {
        $editor = User::factory()->create(['role' => UserRole::Editor]);

        $this->actingAs($editor)
            ->get('/admin/settings')
            ->assertForbidden();
    }

    public function test_media_library_json_is_not_public(): void
    {
        $this->get('/admin/media/json')->assertRedirect('/admin/login');
    }

    public function test_owner_can_list_media_json(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('role', UserRole::Owner)->first();

        $this->actingAs($user)
            ->getJson('/admin/media/json')
            ->assertOk()
            ->assertJsonStructure(['data']);
    }

    public function test_guest_cannot_preview_unpublished_project(): void
    {
        $this->seed(DatabaseSeeder::class);

        $project = Project::query()->create([
            'name' => 'Brouillon secret',
            'slug' => 'brouillon-secret',
            'status' => 'draft',
            'excerpt' => 'Non publié',
        ]);

        $this->get('/realisations/'.$project->slug)->assertNotFound();

        $owner = User::query()->where('role', UserRole::Owner)->first();

        $this->actingAs($owner)
            ->get('/realisations/'.$project->slug)
            ->assertOk()
            ->assertSee('Aperçu');
    }
}
