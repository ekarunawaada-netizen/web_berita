<?php

namespace App\Livewire;

use Livewire\Component;

class NewsletterSubscribe extends Component
{
    public string $email = '';
    public bool   $subscribed = false;
    public string $message = '';

    public function subscribe(): void
    {
        $this->validate(['email' => 'required|email']);
        // TODO: store email to newsletter table or send to mailing service
        $this->subscribed = true;
        $this->message = 'Terima kasih! Anda akan menerima ringkasan berita setiap pagi.';
        $this->email = '';
    }

    public function render()
    {
        return view('livewire.newsletter-subscribe');
    }
}
