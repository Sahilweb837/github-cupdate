<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CupdatePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_and_app_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/how-it-works',
            '/about-us',
            '/contact',
            '/login',
            '/register',
            '/privacy-policy',
            '/terms-and-conditions',
            '/safety',
            '/discover',
            '/live-video',
            '/moments',
            '/cafes',
            '/astrology',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }
    }

    public function test_home_page_displays_cupdate_content(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Free Forever Access')
            ->assertSee('Start CupTV Live Video')
            ->assertSee('Meet Someone.');
    }

    public function test_contact_form_submits_with_confirmation(): void
    {
        $this->post('/contact', [
            'name' => 'Sofia',
            'email' => 'sofia@example.com',
            'subject' => 'General question',
            'category' => 'General Support',
            'message' => 'Loving the coffee-first approach to dating!',
        ])->assertRedirect()->assertSessionHas('success');
    }

    public function test_join_form_authenticates_into_discover(): void
    {
        $this->post('/register', [
            'full_name' => 'Sofia Sharma',
            'city' => 'Shimla',
            'email' => 'sofia.register@example.com',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'dob' => '1999-04-12',
            'gender' => 'female',
            'preference' => 'everyone',
        ])->assertRedirect('/app/profile');
    }
}
