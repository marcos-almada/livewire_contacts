<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-4">
            <div class="card p-5">
                <form wire:submit="updateContact">

                    <div class="mb-3">
                        <label for="name">Name</label>
                        {{-- regatar o valor anitgo --}}
                        <input type="text" class="form-control text-primary" id="name" wire:model="name" value="{{ $contact->name }}">
                        @error('name')
                            <span class="text-danger"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" wire:model="email" value="{{ $contact->email }}">
                        @error('email')
                            <span class="text-danger"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone">Phone</label>
                        <input type="phone" class="form-control" id="phone" wire:model="phone" value="{{ $contact->phone }}">
                        @error('phone')
                            <span class="text-danger"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div class="text-end">
                        <a href="{{ route('home') }}" class="btn btn-secondary px-5 mr-2">Cancelar</a>
                        <button class="btn btn-secondary px-5">Atualizar</button>
                    </div>


                </form>
            </div>
        </div>
    </div>
</div>
