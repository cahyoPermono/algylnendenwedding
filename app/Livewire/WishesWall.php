<?php

namespace App\Livewire;

use App\Models\Wish;
use Livewire\Component;

class WishesWall extends Component
{
    protected $listeners = ['wishAdded' => '$refresh'];

    public function render()
    {
        $wishes = Wish::where('is_approved', true)
            ->latest()
            ->take(30)
            ->get();

        return view('livewire.wishes-wall', compact('wishes'));
    }
}
