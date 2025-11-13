<?php

namespace Tests\Feature;

use App\Http\Middleware\ReCaptchaMiddleware;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_returns_validation_errors_in_json_when_name_is_missing()
    {
        $response = $this->withoutMiddleware(ReCaptchaMiddleware::class)
            ->postJson(route('api.send-message'), [
                'email' => 'john@example.com',
                'message' => 'This is a test message.',
            ]);

        $response->assertStatus(422);
    }


    /** @test */
    public function it_returns_validation_errors_when_email_is_invalid()
    {
        $response = $this->withoutMiddleware(ReCaptchaMiddleware::class)
            ->postJson(route('api.send-message'), [
                'name' => 'john',
                'email' => 'zavzav',
                'message' => 'This is a test message.',
            ]);

        $response->assertStatus(422);
    }


    /** @test */
    public function it_returns_validation_errors_in_json_when_message_is_missing()
    {
        $response = $this->withoutMiddleware(ReCaptchaMiddleware::class)
            ->postJson(route('api.send-message'), [
                'name' => 'john',
                'email' => 'john@example.com',
            ]);

        $response->assertStatus(422);
    }

    /** @test */
    public function it_returns_success_message_after_sending_message()
    {
        $response = $this->withoutMiddleware(ReCaptchaMiddleware::class)
            ->postJson(route('api.send-message'), [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'message' => 'This is a test message.',
            ]);
        $response->assertStatus(200);

        $this->assertDatabaseHas('messages', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'message' => 'This is a test message.',
        ]);

    }
}
