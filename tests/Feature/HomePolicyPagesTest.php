<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePolicyPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_refund_policy_page_is_public(): void
    {
        $this->get('/refund-policy')
            ->assertOk()
            ->assertSee('Refund Policy')
            ->assertSee('7 days');
    }

    public function test_terms_page_links_to_refund_policy(): void
    {
        $this->get('/terms')
            ->assertOk()
            ->assertSee('/refund-policy');
    }
}
