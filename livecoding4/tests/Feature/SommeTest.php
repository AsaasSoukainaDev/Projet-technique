<?php

namespace Tests\Feature;

use Tests\TestCase;

class SommeTest extends TestCase
{
    public function test_affiche_la_somme_de_deux_nombres(): void
    {
        $this->get('/somme/5/6')
            ->assertStatus(200)
            ->assertSee('5 + 6')
            ->assertSee('11');
    }

    public function test_affiche_la_somme_par_defaut(): void
    {
        $this->get('/somme')
            ->assertStatus(200)
            ->assertSee('5 + 6')
            ->assertSee('11');
    }
}
