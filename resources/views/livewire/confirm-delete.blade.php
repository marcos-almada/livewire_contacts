<div>
    {{-- Well begun is half done. - Aristotle --}}
    <div class="text-center">
        <p class="mb-4">Tem certeza que deseja excluir o contato <strong>{{ $contact->name }}</strong>?</p>
        <button wire:click="delete" class="btn btn-danger mr-2">Sim, excluir</button>
        <button wire:click="cancel" class="btn btn-secondary">Cancelar</button>
    </div>
</div>
