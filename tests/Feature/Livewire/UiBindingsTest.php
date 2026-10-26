<?php

use Livewire\Component;
use Livewire\Livewire;

class UiBindingsFixture extends Component
{
    public string $title = '';

    public string $status = 'draft';

    public string $notes = '';

    public bool $enabled = false;

    public string $date = '';

    public function save(): void
    {
        $this->validate(['title' => 'required|min:3', 'status' => 'required|in:draft,approved']);
    }

    public function render(): string
    {
        return <<<'BLADE'
            <form wire:submit="save">
                <x-ui.input wire:model="title" label="Title" />
                <x-ui.textarea wire:model="notes" label="Notes" />
                <x-ui.select wire:model.live="status" label="Status" :value="$status">
                    <option value="draft">Draft</option>
                    <option value="approved">Approved</option>
                </x-ui.select>
                <x-ui.toggle wire:model="enabled" label="Enabled" />
                <x-ui.date wire:model="date" />
                <x-ui.button type="submit">Save</x-ui.button>
            </form>
            BLADE;
    }
}

it('binds UI form controls through a Livewire update and action', function () {
    $component = Livewire::test(UiBindingsFixture::class)
        ->set('title', 'Board meeting')
        ->set('notes', 'Discuss the community budget.')
        ->set('status', 'approved')
        ->set('enabled', true)
        ->set('date', '2026-10-22')
        ->call('save')
        ->assertHasNoErrors()
        ->assertSet('status', 'approved')
        ->assertSet('enabled', true);

    $document = new DOMDocument;
    @$document->loadHTML($component->html());
    $selected = (new DOMXPath($document))->query('//select/option[@selected]')->item(0);

    expect($selected->getAttribute('value'))->toBe('approved');
});

it('renders Livewire validation errors through the shared input and select', function () {
    Livewire::test(UiBindingsFixture::class)
        ->set('status', 'invalid')
        ->call('save')
        ->assertHasErrors(['title' => 'required', 'status' => 'in'])
        ->assertSee('The title field is required.')
        ->assertSee('The selected status is invalid.');
});
