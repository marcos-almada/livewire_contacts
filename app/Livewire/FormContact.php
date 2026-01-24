<?php

namespace App\Livewire;

use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Validate;
use Livewire\Component;

use function PHPSTORM_META\type;
use function Symfony\Component\Translation\t;

class FormContact extends Component
{
    #[Validate('required|string|max:255')]
    public $name;

    #[Validate('required|email|max:255')]
    public $email;
    #[Validate('nullable|string|max:20')]
    public $phone;

    public function newContact()
    {
        // Validate input data
        // $this->validate([
        //     'name' => 'required|string|max:255',
        //     'email' => 'required|email|unique:contacts,email',
        //     'phone' => 'nullable|string|max:20',
        // ]);

        $this->validate(); // usando atributos de validação definidos na propriedade da variável




        // tmp in log file - ** USADO APENAS PARA TESTE/DEBUG **
        // Log::info("New contact added: Name: {$this->name}, Email: {$this->email}, Phone: {$this->phone}");

        // SALVAR NO BANCO DE DADOS


        $result = Contact::firstOrCreate(
            [
                'name' => $this->name,
                'email' => $this->email,
            ],
            [
                'phone' => $this->phone,
            ]);

        // Reset form fields
        // option 1
        // $this->name = '';
        // $this->email = '';
        // $this->phone = '';

        // option 2
        // $this->reset();

        // option 3
        // $this->reset(['name', 'email', 'phone']);

        /// Verificar se o contato foi criado ou se ocorreu um conflito de duplicidade
        if ($result->wasRecentlyCreated) {

            $this->reset(); // resetar o formulário apenas se o contato foi criado com sucesso

            // Set success message
            // $this->success = 'Contact added successfully!';

            // create event to inform other components
            $this->dispatch('contactAdded');
            $this->dispatch(
                'notify',
                type: 'success',
                title: 'Contato Adicionado com Sucesso!',
                position: 'center'
                );

        } else {
            // Set error message
            $this->dispatch(
                'notify',
                type: 'error',
                title: 'Erro: Contato já existe!',
                position: 'center'
                );
        }
    }

    public function render()
    {
        return view('livewire.form-contact');
    }
}
