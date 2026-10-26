<?php

use Livewire\Component;
use Livewire\Livewire;

class CommonSearchFixture extends Component
{
    public string $query = '';

    public string $appliedQuery = '';

    public function apply(): void
    {
        $this->appliedQuery = $this->query;
    }

    public function render(): string
    {
        return <<<'BLADE'
            <div>
                <x-commons.search-filter wire:model.live="query" wire:submit="apply" searchLabel="Find accounts" />
                <p>{{ $appliedQuery }}</p>
            </div>
            BLADE;
    }
}

it('applies a Livewire search through the common toolbar', function () {
    Livewire::test(CommonSearchFixture::class)
        ->set('query', 'Maria Santos')
        ->call('apply')
        ->assertSet('appliedQuery', 'Maria Santos')
        ->assertSee('Maria Santos');
});
