<div class="card p-5">

    <h3 class="mb-4">Adicionar Contato</h3>

    <hr>

    <form wire:submit="newContact">

        <div class="mb-3">
            <label for="name">Name</label>
            <input type="text" class="form-control" id="name" wire:model="name">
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
            <button class="btn btn-secondary px-5">Save</button>
        </div>

        <script>
            window.addEventListener('notify', (event) => {
                let type = event.detail.type;
                let title = event.detail.title;
                let position = event.detail.position;

                Swal.fire({
                    position: position,
                    icon: type,
                    title: title,
                    showConfirmButton: false,
                    timer: 1500
                });
            });
        </script>

    </form>
</div>
