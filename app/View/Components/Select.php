<?php

namespace App\View\Components;

use App\Models\Select as ModelsSelect;
use Illuminate\View\Component;

class Select extends Component
{
	public $label;
	public $options;
    public $allowClear;
	public $multiple;
    public $skin;
	/**
	 * Create a new component instance.
	 *
	 * @return void
	 */
	public function __construct($skin = 'default', $label = '', $query = '', $parameters = [], $allowClear = false, $multiple = false)
	{
		$this->label = $label;
		$this->skin = $skin;
        $this->multiple = $multiple;
        $this->allowClear = $allowClear;
		if (!empty($query)) {
			$this->options = ModelsSelect::emtGet($query,
                $parameters['parameter1']??'', $parameters['parameter2']??'', $parameters['parameter3']??'', $parameters['parameter4']??'');
		}
	}

	/**
	 * Get the view / contents that represent the component.
	 *
	 * @return \Illuminate\Contracts\View\View|string
	 */
	public function render()
	{
		if ($this->multiple) {
			switch ($this->skin) {
				default:
					return view('components.selects.select-multiple');
			}
		} else {
			switch ($this->skin) {
                case 'inline':
					return view('components.selects.select-inline');
				default:
					return view('components.selects.select');
			}
		}
	}
}
