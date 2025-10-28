<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class modal extends Component
{
    public $modalId, $modalTitle, $hiddenButton;
    /**
     * Create a new component instance.
     */
    public function __construct($modalId='modalTest', $modalTitle='modalTitle', $hiddenButton=false)
    {
        $this->modalId = $modalId;
        $this->modalTitle = $modalTitle;
        $this->hiddenButton = $hiddenButton;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.modal');
    }
}
