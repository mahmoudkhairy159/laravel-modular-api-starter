<?php

namespace Tests\Feature;

use Tests\TestCase;

class FaqAccessTest extends TestCase
{
    public function test_admin_faq_topics_require_authentication(): void
    {
        $this->getJson('/api/admin/v1/faq-topics')->assertUnauthorized();
    }
}
