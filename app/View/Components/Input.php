<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Input extends Component
{
    public $label;
    public $value;
    public $edit;
    public $classElement;
    public $classLabel;
    public $skin;
    public $addOn;
    public $disabled;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($label = '', $value = '', $edit = true, $disabled = false, $classElement = '', $classLabel = '', $skin = 'input', $addOn = '')
    {
        $this->label = $label;
        $this->value = $value;
        $this->disabled = $disabled;
        $this->edit = $edit;
        $this->classElement = $classElement;
        $this->classLabel = $classLabel;
        $this->skin = $skin;
        $this->addOn = $addOn;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {

        switch ($this->skin) {
            case 'input':
                return view('components.input.input');
                break;
            case 'input_element':
                return view('components.input.input-element');
                break;
            case 'input_numeric':
                return view('components.input.input-number');
                break;
            case 'input_numeric_simple':
                return view('components.input.input-number-simple');
                break;
            case 'tinymce':
                return view('components.input.tinymce');
                break;
            case 'quill':
                return view('components.input.quill');
                break;
            default:
                'No se ha definido tipo de input';
                break;
        }
    }
}
