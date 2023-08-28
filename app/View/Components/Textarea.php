<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Textarea extends Component
{
    public $label;
    public $value;
    protected $skin;
    public $classElement;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($label = '', $value = '', $skin = 'textarea', $classElement = '')
    {
        $this->label = $label;
        $this->value = $value;
        $this->skin = $skin;
        $this->classElement = $classElement;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        switch ($this->skin) {
            case 'textarea':
                return view('components.textarea.textarea');
                break;

            default:
                return view('components.textarea.textarea-element');
                break;
        }
    }
}
