<?php
namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class AudioGenerator extends Component
{
    public $category = '';
    public $language = 'en-US';
    public $speaker = 'en-US-AriaNeural';
    public $engine = 'azure';
    public $output = '';

    public $languages = ['en-US', 'hi-IN'];
    public $speakersByLanguage = [
        'en-US' => ['en-US-AriaNeural', 'en-US-GuyNeural'],
        'hi-IN' => ['hi-IN-SwaraNeural', 'hi-IN-MadhurNeural'],
    ];

    public function updatedLanguage($lang)
    {
        $this->speaker = $this->speakersByLanguage[$lang][0] ?? '';
    }

    public function generate()
    {
        try {
            $response = Http::post('https://motivation.mywebsolutions.co.in:3000/api/generate-audio', [
                'categoryId' => $this->category,
                'language' => $this->language,
                'speaker' => $this->speaker,
                'engine' => $this->engine
            ]);

            if ($response->successful()) {
                $this->output = "✅ Audio generation started successfully\n";
                $this->output .= $response->body();
            } else {
                $this->output = "❌ Error: " . $response->body();
            }
        } catch (\Exception $e) {
            $this->output = "❌ Error: " . $e->getMessage();
            \Log::error('Audio generation failed:', ['error' => $e->getMessage()]);
        }
    }

    public function render()
    {
        return view('livewire.audio-generator')->layout('layouts.admin', ['title' => 'Audio Generator']);
    }
}
