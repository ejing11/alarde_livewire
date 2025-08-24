<div class="max-w-md mx-4 mt-10">
    <form wire:submit.prevent="subscribe" class="space-y-4">
        <div>
            <label class="block">Name:</label>
            <input type="text" wire:model.live.debounce.1000ms="name" class="w-full p-2 border rounded" autocomplete="name" placeholder="Enter your name"></input>
            @error('name')
                <span class="text-red-500 text-sm">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div>
            <label class="block">Email:</label>
            <input type="text" wire:model.live.debounce.1000ms="email" class="w-full p-2 border rounded" placeholder="Enter your email"></input>
            @error('email')
                <span class="text-red-500 text-sm">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-800">
            Subscribe
        </button>
    </form>

    @if($successMessage)
        <div class="bg-green-500 text-white p-4 rounded mt-4" id="success-message">
            {{ $successMessage }}
        </div>
    @endif
</div>

<script>
    window.addEventListener('clear-message', () => {
        setTimeout(() => {
            document.getElementById('success-message')?.remove();
        }, 5000)
    })
</script>
