<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-4">
            <div class="card p-5">

                <h3 class="mb-4">Editar Contato</h3>
                <hr>

                <form wire:submit="updateContact">

                    <div class="mb-3">
                        <label for="name">Name</label>
                        {{-- regatar o valor anitgo --}}
                        <input type="text" class="form-control text-primary" id="name" wire:model="name">
                        @error('name')
                            <span class="text-danger"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" wire:model="email">
                        @error('email')
                            <span class="text-danger"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone">Phone</label>
                        <input type="phone" class="form-control" id="phone" wire:model="phone">
                        @error('phone')
                            <span class="text-danger"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div class="text-end">
                        <a href="{{ route('home') }}" class="btn btn-secondary px-5 mr-2">Cancelar</a>
                        <button class="btn btn-primary px-5">Atualizar</button>
                    </div>


                </form>

                @if (session()->has('error'))
                    <div class="alert alert-danger mt-3">
                        {{ session('error') }}
                    </div>
                @endif



            </div>
        </div>
    </div>
</div>
