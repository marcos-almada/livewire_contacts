<div class="card p-5">

    <p class="mb-3">Contatos</p>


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
                    <a href=" {{ route('contacts.edit', ['id' => $contact->id]) }}" class="btn btn-secondary">Editar</a>
                    <a href=" {{ route('contacts.delete', ['id' => $contact->id]) }}" class="btn btn-danger">Excluir</a>
                </div>
            </div>
        </div>

    @endforeach



</div>
