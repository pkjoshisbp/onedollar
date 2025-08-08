<div>
    <div class="container mt-4">
        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif
        
        <button type="button" wire:click="test" class="btn btn-primary">
            Test Action
        </button>
    </div>
</div>
