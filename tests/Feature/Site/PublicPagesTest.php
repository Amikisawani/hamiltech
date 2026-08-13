<?php

namespace Tests\Feature\Site;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_presents_hamiltech_and_projects(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('HamilTech', false)
            ->assertSee('Manolya Pharma', false)
            ->assertSee('Démarrer un projet', false)
            ->assertDontSee('lorem ipsum', false);
    }

    public function test_realisations_and_case_study(): void
    {
        $this->get('/realisations')->assertOk()->assertSee('Manolya Pharma');
        $this->get('/realisations/manolya-pharma')
            ->assertOk()
            ->assertSee('Problématique')
            ->assertSee('Laravel');
    }

    public function test_services_contact_and_seo_endpoints(): void
    {
        $this->get('/services')->assertOk();
        $this->get('/services/applications-metier')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/devis')->assertOk();
        $this->get('/a-propos')->assertOk();
        $this->get('/articles')->assertOk();
        $this->get('/sitemap.xml')->assertOk();
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin');
    }

    public function test_admin_is_not_public(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_contact_validation_and_honeypot(): void
    {
        $this->post('/contact', [
            'nom' => '',
            'email' => 'bad',
            'message' => '',
        ])->assertSessionHasErrors(['nom', 'email', 'message']);

        $this->post('/contact', [
            'nom' => 'Test',
            'email' => 'test@example.com',
            'message' => 'Bonjour',
            'website' => 'http://spam.test',
        ])->assertSessionHasErrors('website');
    }

    public function test_contact_stores_message(): void
    {
        $this->post('/contact', [
            'nom' => 'Ada',
            'email' => 'ada@example.com',
            'telephone' => '0990000000',
            'entreprise' => 'Ada Co',
            'message' => 'Nous avons besoin d’une application de stock.',
        ])->assertRedirect();

        $this->assertDatabaseHas('message_contacts', [
            'email' => 'ada@example.com',
            'nom' => 'Ada',
        ]);
    }
}
