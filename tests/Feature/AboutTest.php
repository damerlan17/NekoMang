<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutTest extends TestCase
{
    public function test_about_page_is_available_for_guests(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('для тех, кто любит истории')
            ->assertSee('Открыть каталог');
    }
}
