<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Modal extends Component
{
    public $maxWidth;
    public $btnCancel;
    public $diposable;
    protected $view;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($maxWidth = 'max-w-lg', $btnCancel = true, $view = 'default', $diposable = true)
    {
        $constants = [
            'max-w-sm',
            'max-w-md',
            'max-w-lg',
            'max-w-xl',
            'max-w-2xl',
            'max-w-3xl',
            'max-w-4xl',
            'max-w-5xl',
            'max-w-6xl',
            'max-w-7xl',
        ];

        $this->maxWidth = $maxWidth;
        $this->btnCancel = $btnCancel;
        $this->diposable = $diposable;
        $this->view =  $view;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        if ($this->view == 'default') {
            return view('components.modals.default-modal');
        }
        if ($this->view == 'cust_1') {
            return view('components.modals.customer-modal');
        }
    }
}
