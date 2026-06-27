<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Chat') }} </flux:heading>
        <flux:subheading size="lg" class="mb-6">
            {{ __('Chat with other users') }}
        </flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <div class="flex h-[550px] text-sm border rounded-xl overflow-hidden bg-white">
        {{-- left: user list --}}
        <div class="w-1/4 border-r bg-gray-50">
            <div class="p-4 font-bold text-gray-700 border-b">Users</div>
            <div class="divide-y">
                @foreach ($users as $user)
                    <div wire:click="selectUser({{ $user->id }})" 
                        class="p-3 cursor-pointer hover:bg-blue-100 transition
                        {{ $selectedUser->id === $user->id ? 'bg-blue-50' : '' }}">
                        <div class="text-gray-800">{{ $user->name }}</div>
                        <div class="text-xs text-gray-800">{{ $user->email }}</div>
                    </div>
                @endforeach
            </div>
        </div>


        {{-- Right: chat section --}}
        <div class="w-3/4 flex flex-col">

            {{-- Header --}}
            <div class="p-4 bg-gray-50 border-b">
                <div class="text-gray-800">{{ $selectedUser->name }}</div>
                <div class="text-xs text-gray-500">{{ $selectedUser->email }}</div>
            </div>

            {{-- Messages --}}
            <div class="flex-1 p-4 overflow-y-auto space-y-4 bg-gray-50">
                @foreach ($messages as $message)
                    <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                        <div class="{{ $message->sender_id === auth()->id() ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800' }} p-2 rounded-lg max-w-xs">
                            {{ $message->message }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="typing-indicator" class="px-4 pb-1 text-xs text-gray-400 italic"></div>

            {{-- Input --}}
            <form wire:submit="submit" class="p-4 border-t bg-white flex items-center gap-2">
                <input 
                    wire:model.live="newMessage"
                    type="text"
                    class="flex-1 border border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-300"
                    placeholder="Type your message..." />
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-full transition">
                    Send
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('userTyping', (event) => {
            console.log(event);
            window.Echo.private(`chat.${event.selectedUserID}`).whisper('typing', {
                userID: event.userID,
                userName: event.userName
            });
        });

        window.Echo.private(`chat.{{ $loginID }}`).listenForWhisper('typing', (event) => {
            var t = document.getElementById('typing-indicator');
            t.innerText = `${event.userName} is Typing...`;

            setTimeout(() => {
                t.innerText = '';
            }, 2000);
        })
    });
</script>