<?php

use Livewire\Component;
use App\Models\Contact;
use Livewire\Attributes\On;

new class extends Component
{

    public Contact $contact;

    public function mount($id)
    {
        $this->contact = Contact::findOrFail($id);
    }

    public function cancel()
    {
        return redirect()->route('home');
    }

    public function delete()
    {
        $this->contact->delete();

        return redirect()->route('home');
    }

    #[layout('layouts.app')]
    #[Title('Confirm Delete Contact')]
};
?>

<div>
    {{-- Well begun is half done. - Aristotle --}}
    <div class="text-center">
        <p class="mb-4">Tem certeza que deseja excluir o contato <strong>{{ $contact->name }}</strong>?</p>
        <button wire:click="delete" class="btn btn-danger mr-2">Sim, excluir</button>
        <button wire:click="cancel" class="btn btn-secondary">Cancelar</button>
    </div>
</div>
