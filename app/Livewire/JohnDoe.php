<?php

namespace App\Livewire;

use Livewire\Attributes\Url;
use Livewire\Component;

class JohnDoe extends Component
{
    #[Url]
    public $searchA = '';

    #[Url]
    public $searchB = '';

    #[Url]
    public $searchC = '';

    public function render()
    {
        return view('livewire.john-doe');
    }
}
