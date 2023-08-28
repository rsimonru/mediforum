<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Datepicker extends Component
{
    public $label;
    public $value;
    protected $skin;
    public $classElement;
    public $addOn;
    public $allowClear;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($label = '', $value = '', $skin = 'datepicker', $classElement = '', $addOn = '', $allowClear = true)
    {
        $this->label = $label;
        $this->value = $value;
        $this->skin = $skin;
        $this->classElement = $classElement;
        $this->addOn = $addOn;
        $this->allowClear = $allowClear;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        switch ($this->skin) {
            case 'datepicker':
                return view('components.datepicker.datepicker');
                break;

            default:
                return view('components.datepicker.datepicker');
                break;
        }
    }
}
