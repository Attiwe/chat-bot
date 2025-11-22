<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Chat;
use Livewire\Component;
use App\Models\Massages;

class ChatComponent extends Component
{

  public $viewMode = "chats";
  public $users, $conversation, $selectedChat = null, $newMessage = '';

  public function toggleViewMode()
  {
    $this->viewMode = $this->viewMode == "chats" ? "users" : "chats";
    $this->loadConversations();
  }

  public function mount()
  {
    $this->users = User::whereNot('id', auth()->id())->get();
    $this->loadConversations();
    $this->selectedChat = null; // Clear any selected chat on mount
  }

  public function loadConversations()
  {
    $this->conversation = Auth::user()->chats()
      ->with(['userOne', 'userTwo', 'messages'])->orderBy('last_message_at', 'desc')
      ->get();
  }

  public function selectUser($userId)
  {
    $user = User::find($userId);
    if (!$user) {
      return;
    }
    $chat = Chat::getChatBetween(auth()->id(), $userId);
    $this->selectedChat = $chat;
    $this->viewMode = 'chats';
    $this->dispatch('chatSelected', chatId: $chat->id);

    // Force refresh the view
    $this->dispatch('$refresh');
  }

  public function selectChat($chatId)
  {
    $chat = Chat::findOrFail($chatId);
    if (!$chat || !$chat->isChatContainsUser(auth()->id())) {
      return;
    }

    Massages::where('chat_id', $chatId)
      ->where('sender_id', '!=', auth()->id())
      ->where('is_read', false)
      ->update(['is_read' => true]);

    $this->loadConversations();

    $this->viewMode = 'chats';
    $this->selectedChat = $chat;
    $this->dispatch('chatSelected', chatId: $chat->id);
  }


  public function sendMessage($chatId)
  {
    $chat = Chat::findOrFail($chatId);
    if (!$chat || !$chat->isChatContainsUser(auth()->id())) {
      return;
    }

    Massages::create([
      'message' => $this->newMessage,
      'chat_id' => $chatId,
      'sender_id' => auth()->id(),
    ]);

    // Update the last_message_at timestamp
    $chat->update([
      'last_message_at' => now(),
    ]);

    $this->newMessage = '';

    $this->loadConversations();
  }

  public function render()
  {
    return view('livewire.chat');
  }
}
