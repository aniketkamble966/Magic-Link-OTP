<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Invitation;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MagicLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_invite_returns_generic_success(): void
    {
        $res = $this->postJson('/api/invite', [
            'email' => 'dev@example.com',
            'first_name' => 'Dev',
            'last_name' => 'User',
        ]);
        $res->assertOk();
    }

    public function test_magic_link_gets_user_details(): void
    {
        $plain = Str::random(48);
        Invitation::factory()->create([
            'email' => 'dev@example.com',
            'first_name' => 'Dev',
            'last_name' => 'User',
            'token' => hash('sha256', $plain),
            'token_expires_at' => now()->addMinutes(30),
        ]);

        $res = $this->getJson('/api/magic-link/user?token=' . $plain);
        $res->assertOk()->assertJsonStructure(['user' => ['first_name','last_name','email'], 'auth' => ['token','expires_at']]);
    }
}
