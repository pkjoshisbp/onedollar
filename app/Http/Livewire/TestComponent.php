<?php

namespace App\Http\Livewire;

use Livewire\Component;

#[\Livewire\Attributes\Layout('layouts.app')]
class TestComponent extends Component
{
    public function test()
    {
        \Log::info('Test method called');
        session()->flash('message', 'Test successful');
    }

    public function render()
    {
        return view('livewire.test-component')->layout('layouts.admin', ['title' => 'Test Component']);
    }
}
