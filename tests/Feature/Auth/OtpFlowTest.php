<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Invitation;

class OtpFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_requires_invitation(): void
    {
        $this->getJson('/api/verify-email?email=nope@example.com')->assertStatus(403);
    }
}
