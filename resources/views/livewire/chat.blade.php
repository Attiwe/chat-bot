@push('styles')
    @vite(['resources/css/chat.css'])
@endpush

@push('scripts')
    @vite(['resources/js/chat.js'])

    <script>
        document.addEventListener('livewire:initialized', () => {
            // Toggle chat visibility when a user is selected
            Livewire.on('chatSelected', (event) => {
                const chatArea = document.getElementById('chat-area');
                const leftSidebar = document.getElementById('left-sidebar');

                if (chatArea) {
                    chatArea.classList.add('show-chat');

                    // On mobile, hide the sidebar when chat is shown
                    if (window.innerWidth < 768) {
                        leftSidebar.classList.add('hide-on-mobile');
                    }
                }
            });

            // Handle back button on mobile
            const backButton = document.getElementById('backButton');
            if (backButton) {
                backButton.addEventListener('click', () => {
                    const chatArea = document.getElementById('chat-area');
                    const leftSidebar = document.getElementById('left-sidebar');

                    if (chatArea) {
                        chatArea.classList.remove('show-chat');
                        leftSidebar.classList.remove('hide-on-mobile');
                    }
                });
            }

            // Handle window resize
            window.addEventListener('resize', () => {
                const chatArea = document.getElementById('chat-area');
                const leftSidebar = document.getElementById('left-sidebar');

                if (window.innerWidth >= 768) {
                    // On desktop, always show sidebar and chat if selected
                    leftSidebar.classList.remove('hide-on-mobile');
                    if (@this.selectedChat) {
                        chatArea.classList.add('show-chat');
                    }
                } else if (@this.selectedChat) {
                    // On mobile, hide sidebar when chat is selected
                    leftSidebar.classList.add('hide-on-mobile');
                }
            });
        });
    </script>
@endpush

<div id="chat-container"
    class="w-full max-w-7xl bg-zinc-900 sm:rounded-3xl shadow-2xl overflow-hidden flex animate-fade-in">
    <!-- Left Sidebar -->
    <div id="left-sidebar"
        class="w-full {{ $selectedChat ? 'md:w-80 lg:w-96' : 'w-full' }} bg-zinc-800 border-r border-zinc-700 flex flex-col">
        <!-- Header -->
        <div style="height: 90px" class="p-4 sm:p-5 border-b border-zinc-700 flex items-center justify-between">
            <h1 id="section-title" class="text-2xl sm:text-2xl font-bold text-white  ">
                {{ $viewMode == 'chats' ? 'Chats 💌 ' : "User List 📱" }}
            </h1>
            <button id="toggleViewBtn" wire:click="toggleViewMode"
                class="p-2 rounded-lg bg-zinc-700 hover:bg-zinc-600 transition-all duration-300 glow-hover group">
                <!-- Users Icon -->
                @if ($viewMode == 'chats')
                    <svg id="usersIcon" class="w-5 h-5 sm:w-6 sm:h-6 text-cyan-400 icon-rotate" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                @else
                    <!-- Chat Icon -->
                    <svg id="chatIcon" class="w-5 h-5 sm:w-6 sm:h-6 text-cyan-400 icon-rotate" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                        </path>
                    </svg>
                @endif

            </button>
        </div>

        <!-- Contacts List -->
        <div id="contacts-list" class="flex-1 overflow-y-auto custom-scrollbar">

            @if ($viewMode == 'chats')

                @if($conversation && $conversation->count() > 0)
                    @foreach ($conversation as $conv)
                        @php
                            $otherUser = $conv->getOtherUser();
                        @endphp
                        <div wire:click="selectChat({{ $conv->id }})"
                            class="p-3 sm:p-4 {{ $selectedChat && $selectedChat->id == $conv->id ? 'bg-zinc-700 border-l-4 border-cyan-400' : 'hover:bg-zinc-700 border-l-4 border-transparent' }} cursor-pointer transition-all duration-300 hover:border-cyan-400 animate-slide-in message-hover"
                            style="animation-delay: 0.1s">
                            <div class="flex items-start space-x-2 sm:space-x-3">
                                <div
                                    class="user-image w-10 h-10 sm:w-12 sm:h-12 rounded-full flex-shrink-0 bg-zinc-700 flex items-center justify-center text-lg sm:text-xl font-semibold text-white">
                                    {{ $otherUser->initials() }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-baseline">
                                        <h3 class="text-white font-semibold truncate text-sm sm:text-base">
                                            {{ $otherUser->name }}
                                        </h3>
                                        <span class="time-box text-xs text-zinc-500 ml-2 flex-shrink-0"
                                            title="{{ $conv->last_message_at }}">
                                            {{ $conv->last_message_at ? $conv->last_message_at->diffForHumans() : 'No messages' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-baseline">
                                        <p class="text-xs sm:text-sm text-zinc-400 truncate">
                                            {{ optional($conv->messages()->latest()->first())->message ?? 'No messages' }}
                                        </p>

                                        @php
                                            $unreadCount = $conv->messages()
                                                ->where('sender_id', '!=', auth()->id())
                                                ->where('is_read', false)
                                                ->count();
                                        @endphp

                                        @if($unreadCount > 0)
                                            <div
                                                class="bg-cyan-400 text-zinc-900 text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center flex-shrink-0">
                                                {{ $unreadCount }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="p-4 text-center text-zinc-400">
                        No conversations yet. Start a new chat!
                    </div>
                @endif
            @else
                @if(!count($users))
                    <div class="p-4 text-center text-zinc-400">
                        No conversations found.
                    </div>
                @endif
            @endif

            <!-- Usre Box -->
            @if($viewMode != 'chats')
                @foreach ($users as $user)
                    <div wire:click="selectUser({{ $user->id }})"
                        class="p-3 sm:p-4 hover:bg-zinc-700 cursor-pointer transition-all duration-300 border-l-4 border-transparent hover:border-cyan-400 animate-slide-in message-hover">
                        <div class="flex items-start space-x-2 sm:space-x-3">
                            <div
                                class="user-image w-10 h-10 sm:w-12 sm:h-12 rounded-full flex-shrink-0 bg-zinc-700 flex items-center justify-center text-lg sm:text-xl font-semibold text-white">
                                {{ $user->initials() }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-baseline">
                                    <h3 class="text-white font-semibold truncate text-sm sm:text-base">{{ $user->name }}</h3>
                                    <span class="text-xs text-cyan-400 ml-2 flex-shrink-0">Online</span>
                                    <!-- <span class="time-box text-xs text-zinc-500 ml-2 flex-shrink-0">11:20 AM</span> -->
                                </div>
                                <p class="text-xs sm:text-sm text-zinc-400 truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
                @if(!count($users))
                    <div class="p-4 text-center text-zinc-400">
                        No users found.
                    </div>
                @endif
            @endif
        </div>
    </div>

    <!-- Right Chat Area - Only show when a user is selected -->
    @if($selectedChat)
        <div id="chat-area" class="flex-1 flex flex-col show-chat">
            <!-- Chat Header -->
            <div style="height:90px"
                class="p-4 sm:p-5 bg-zinc-800 border-b border-zinc-700 flex items-center justify-between animate-slide-in">
                <div class="flex items-center space-x-3 sm:space-x-4 min-w-0 flex-1">
                    <button
                        class="md:hidden p-2 rounded-lg hover:bg-zinc-700 transition-all duration-300 glow-hover flex-shrink-0"
                        id="backButton">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-cyan-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </button>
                    <div
                        class="w-10 h-10 sm:w-12 sm:h-12 rounded-full ring-2 ring-cyan-400 glow-effect flex-shrink-0 bg-gray-700 flex items-center justify-center text-lg sm:text-xl font-semibold text-white">
                        {{ $selectedChat->getOtherUser()->initials() }}
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-white font-bold text-base sm:text-lg truncate">
                            {{ $selectedChat->getOtherUser()->name }}
                        </h2>
                        <p class="text-xs sm:text-sm text-cyan-400">
                            Online
                        </p>
                    </div>
                </div>
            </div>

            <!-- Messages Area -->
            <div id="messages-area"
                class="flex-1 overflow-y-auto custom-scrollbar p-3 sm:p-4 md:p-6 space-y-3 sm:space-y-4 bg-gradient-to-b from-zinc-900 to-zinc-800">
                <!-- Info Message -->
                <div id="load-more-indicator" class="flex justify-center animate-fade-in">
                    <div class="bg-zinc-700 text-zinc-300 px-3 sm:px-4 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm">
                        Load more...
                    </div>
                </div>

                <div wire:poll.3s>
                    @foreach ($selectedChat->messages as $message)
                        @php
                            $isOwn = $message->sender_id === auth()->id();
                        @endphp

                        @if ($isOwn)
                            <!-- Sent Message -->
                            <div class="flex items-end justify-end space-x-2 animate-slide-in">
                                <div class="flex flex-col items-end max-w-[75%] sm:max-w-md">
                                    <div
                                        class="bg-cyan-500 text-white px-3 sm:px-4 py-2 sm:py-3 rounded-2xl rounded-br-none message-bubble glow-effect">
                                        <p class="text-sm sm:text-base">
                                            {{ $message->message }}
                                        </p>
                                    </div>
                                    <div class="flex flex-col items-end mt-1 mr-2 space-y-1">
                                        <div class="flex items-center space-x-1">
                                            <span
                                                class="text-xs text-zinc-500">{{ $message->created_at?->timezone('Africa/Cairo')->format('g:i A') }}
                                            </span>

                                            @if($message->is_read)
                                                <svg class="w-4 h-4 text-cyan-300" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 13l4 4L19 7" />
                                                </svg>
                                            @endif
                                        </div>
                                        <span class="text-[11px] text-zinc-500">{{ $message->sender->name }}</span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- Received Message -->
                            <div class="flex items-end space-x-2 animate-slide-in">
                                <div
                                    class="w-6 h-6 sm:w-8 sm:h-8 rounded-full flex-shrink-0 bg-zinc-700 flex items-center justify-center text-sm sm:text-base font-semibold text-white">
                                    {{ $selectedChat->getOtherUser()->initials() }}
                                </div>
                                <div class="flex flex-col max-w-[75%] sm:max-w-md">
                                    <div
                                        class="bg-zinc-700 text-white px-3 sm:px-4 py-2 sm:py-3 rounded-2xl rounded-bl-none message-bubble">
                                        <p class="text-sm sm:text-base">
                                            {{ $message->message }}
                                        </p>
                                    </div>
                                    <div class="flex flex-col mt-1 ml-2 space-y-1">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-xs text-zinc-500">{{ $message->created_at?->format('g:i A') }}</span>
                                            @if($message->is_read)
                                                <svg class="w-4 h-4 text-cyan-300" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 13l4 4L19 7" />
                                                </svg>
                                            @endif
                                        </div>
                                        <span class="text-[11px] text-zinc-500">{{ $message->sender->name }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- Message Input -->
                <div id="message-input-container" class="p-3 sm:p-4 bg-zinc-800 border-t border-zinc-700">
                    <form wire:submit.prevent="sendMessage({{ $selectedChat->id }})" id="message-form"
                        class="flex items-center space-x-2 sm:space-x-3">
                        <input wire:model="newMessage" id="message-input" type="text" placeholder="Write your message..."
                            class="flex-1 bg-zinc-700 text-white px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all duration-300" />
                        <button id="send-message-button" type="submit"
                            class="p-2 sm:p-3 bg-cyan-500 hover:bg-cyan-600 rounded-xl transition-all duration-300 glow-effect hover:scale-105 flex-shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
    @else
            <!-- Chat area is hidden by default -->
            <div id="chat-area" class="hidden"></div>
        @endif

        <style>
            /* Hide chat area by default */
            #chat-area {
                display: none !important;
            }

            /* Show chat area only when explicitly selected */
            #chat-area.show-chat {
                display: flex !important;
            }

            /* Mobile styles */
            @media (max-width: 767px) {
                #left-sidebar {
                    width: 100% !important;
                }

                /* Hide sidebar when chat is shown on mobile */
                #left-sidebar.hide-on-mobile {
                    display: none !important;
                }

                /* Show chat area full width on mobile when selected */
                #chat-area.show-chat {
                    width: 100% !important;
                    display: flex !important;
                }
            }

            /* Desktop styles */
            @media (min-width: 768px) {
                #left-sidebar {
                    width: 20rem !important;
                    display: flex !important;
                }

                #chat-area.show-chat {
                    display: flex !important;
                    width: calc(100% - 20rem) !important;
                }
            }
        </style>

    </div>