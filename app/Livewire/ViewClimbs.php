<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class ViewClimbs extends Component
{
    use WithPagination;
    
    public function render()
    {
        $userClimbs = Auth::user()->climb()->paginate(2);
        
        return view('livewire.view-climbs', [
            'userClimbs' => $userClimbs,
        ]);
    }
}
