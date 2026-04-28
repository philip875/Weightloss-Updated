<?php

namespace App\Livewire\SuperAdmin;

use Livewire\Component;
use Livewire\Attributes\Layout;
#[Layout('layouts.doctor')]
class Chat extends Component
{
    public $message = '';
    public $messages = [];

    public function sendMessage()
    {
        if (!empty(trim($this->message))) {
            $this->messages[] = $this->message;
            $this->message = '';
        }
    }

    public function render()
    {
        return view('livewire.super-admin.chat');
    }
}
