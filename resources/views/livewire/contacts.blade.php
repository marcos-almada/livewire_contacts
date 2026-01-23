<div class="card p-5">

    <p class="mb-3">Contatos</p>

    @foreach ($contacts as $contact)
        <div class="card p-3 mb-1">
            <div class="row">
                <div class="col">{{ $contact->name }}</div>
                <div class="col">{{ $contact->email }}</div>
                <div class="col">{{ $contact->phone }}</div>
            </div>
        </div>

    @endforeach



</div>
