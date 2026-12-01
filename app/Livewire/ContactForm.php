<?php

namespace App\Livewire;

use App\Mail\ContactInquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ContactForm extends Component
{
    public string $name = '';

    public string $company = '';

    public string $email = '';

    public string $phone = '';

    public string $message = '';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please enter a message.',
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        Mail::to('info@wi2will.com')->send(
            (new ContactInquiry(
                name: $validated['name'],
                email: $validated['email'],
                company: $validated['company'] ?: null,
                phone: $validated['phone'] ?: null,
                inquiryMessage: $validated['message'],
            ))->replyTo($validated['email'])
        );

        $this->reset(['name', 'company', 'email', 'phone', 'message']);

        session()->flash('contact-form-success', 'Thank you for your inquiry. We will be in touch soon.');
    }

    public function render(): View
    {
        return view('livewire.contact-form');
    }
}
