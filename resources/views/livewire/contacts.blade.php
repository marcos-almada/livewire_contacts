<div class="card p-5">

    {{-- o between faz com que os elementos fiquem espaçados entre si, um na esquerda e outro na direita --}}
    <div class="d-flex justify-content-between mb-3">
        <div>
            <h3 class="mb-4">Contatos</h3>
        </div>

        <div class="d-flex gap-2 align-items-center">
            <span>Pesquisar:</span>
            <input type="text" class="form-control form-control-sm" wire:model.live="search" placeholder="Nome, email ou telefone">
        </div>
    </div>


    @if ($contacts->count() === 0)
        <div class="opacity-50 text-center">
            Nenhum contato encontrado.

        </div>

    @endif

    @foreach ($contacts as $contact)
        <div class="card bg-dark p-3 mb-1">
            <div class="row">
                <div class="col">{{ $contact->name }}</div>
                <div class="col">{{ $contact->email }}</div>
                <div class="col">{{ $contact->phone }}</div>
                <div class="col">
                    <a href=" {{ route('contacts.edit', ['id' => $contact->id]) }}" class="btn btn-success">Editar</a>
                    <a href=" {{ route('contacts.delete', ['id' => $contact->id]) }}" class="btn btn-danger">Excluir</a>
                </div>
            </div>
        </div>

    @endforeach

    <div class="mt-4">
        {{ $contacts->links() }}
    </div>



</div>
