<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Models\Contact;
use Livewire\Attributes\Title;

class EditContact extends Component
{
    #[Validate('required|string|max:255')]
    public $name;

    #[Validate('required|email|max:255')]
    public $email;
    #[Validate('nullable|string|max:20')]
    public $phone;

    public Contact $contact;

    public function mount($id)
    {
        $this->contact = Contact::findOrFail($id);
        $this->name = $this->contact->name;
        $this->email = $this->contact->email;
        $this->phone = $this->contact->phone;

    }

    public function updateContact()
    {
        $this->validate();

        // verificar se o email ja existe para outro contato
        $existingContact = Contact::where('email', $this->email)
            ->where('id', '!=', $this->contact->id)
            ->first();

        if ($existingContact) {
            session()->flash('error', 'O email ja esta em uso por outro contato.');
            return;
        }

        $this->contact->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ]);

        session()->flash('success', 'Contato atualizado com sucesso.');

        return redirect()->route('home');
    }


    #[Title('Editar Contato')]
    public function render()
    {
        return view('livewire.edit-contact');
    }
}
