<div class="p-4">
    <div class="space-y-3">
        <div>
            <label>Category</label>
            <input type="text" wire:model="category" class="form-control" placeholder="e.g. affirmations" />
        </div>

        <div>
            <label>Language</label>
            <select wire:model="language" class="form-control">
                @foreach ($languages as $lang)
                    <option value="{{ $lang }}">{{ $lang }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Speaker</label>
            <select wire:model="speaker" class="form-control">
                @foreach ($speakersByLanguage[$language] ?? [] as $spk)
                    <option value="{{ $spk }}">{{ $spk }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Engine</label>
            <select wire:model="engine" class="form-control">
                <option value="azure">Azure</option>
                <option value="vits">VITS</option>
            </select>
        </div>

        <button wire:click="generate" wire:loading.attr="disabled" class="btn btn-primary mt-3">
            <span wire:loading wire:target="generate">Generating...</span>
            <span wire:loading.remove>Generate Audio</span>
        </button>

        @if ($output)
            <pre class="mt-4 bg-dark text-light p-3">{{ $output }}</pre>
        @endif
    </div>
</div>
