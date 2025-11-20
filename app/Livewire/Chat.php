<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Livewire\Component;

class Chat extends Component
{

    public $viewMode = "chats";
    public $users, $conversation;

    public function toggleViewMode()
    {
        $this->viewMode = $this->viewMode == "chats" ? "chat" : "chats";
        $this->loadConversations();
    }

    public function mount()
    {
        $this->users = User::whereNot('id', auth()->id())->get();
        $this->loadConversations();
    }

    public function loadConversations()
    {
        $this->conversation = Auth::user()->chats()
            ->with(['userOne', 'userTwo', 'messages'])
            ->get();
    }

    public function render()
    {
        return view('livewire.chat');
    }
}
