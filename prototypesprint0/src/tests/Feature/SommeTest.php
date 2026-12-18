<?php

namespace Tests\Feature;

use Tests\TestCase;

class SommeTest extends TestCase
{
    public function test_somme(): void
    {
        $this->get('/somme/3/5')
            ->assertStatus(200)
            ->assertSee('8');
    }

    public function test_somme_invalide(): void
    {
        $this->get('/somme/abc/5')->assertStatus(404);
    }
}