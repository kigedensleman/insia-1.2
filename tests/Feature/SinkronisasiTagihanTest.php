<?php

namespace Tests\Feature;

use App\Livewire\Keuangan\SinkronisasiTagihan;
use Livewire\Livewire;
use Tests\TestCase;

class SinkronisasiTagihanTest extends TestCase
{
    public function test_sync_requires_a_preview(): void
    {
        Livewire::test(SinkronisasiTagihan::class)
            ->call('sinkronkan')
            ->assertSet('pratinjauSiap', false);
    }
}
