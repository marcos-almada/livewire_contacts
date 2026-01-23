<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Models\Contact;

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

    }

    public function updateContact()
    {
        $this->validate();

        $this->contact->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ]);

        session()->flash('success', 'Contact updated successfully.');

        return redirect()->route('home');
    }



    public function render()
    {
        return view('livewire.edit-contact')->with('contact', $this->contact);
    }
}
