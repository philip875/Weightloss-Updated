<div class="p-3 border rounded">
    <h4>Live Chat</h4>
    <div class="mb-3" style="max-height: 200px; overflow-y: auto;">
        @foreach($messages as $msg)
            <div class="alert alert-secondary p-2 mb-1">{{ $msg }}</div>
        @endforeach
    </div>
    <div class="input-group">
        <input type="text" wire:model="message" class="form-control" placeholder="Type message...">
        <button class="btn btn-success" wire:click="sendMessage">Send</button>
    </div>
</div>
