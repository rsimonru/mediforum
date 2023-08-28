<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as LaravelModel;

class Model extends LaravelModel
{
    /**
	 * Overload model save.
	 */
    public function save (array $options = array(), $do_log = true)
    {
        parent::save($options); // Calls Default Save
    }
    /**
	 * Overload model delete.
	 */
    public function delete ($do_log = true)
    {
        parent::delete(); // Calls Default Save
    }
}
