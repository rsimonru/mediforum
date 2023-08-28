<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;
use Closure;

class Emails implements ValidationRule
{

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $rules = [
            'email' => 'email:rfc,dns',
        ];
        $value = str_replace(',',';', $value);
        $emails = explode(';',$value);
        foreach ($emails as $email) {
            $data = [
                'email' => trim($email)
            ];
            $validator = Validator::make($data, $rules);
            if ($validator->fails()) {
                $fail('El campo :attribute tiene alguna dirección de e-mail incorrecta.');
            }
        }
    }

}
