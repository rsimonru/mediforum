<?php

namespace App\Providers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;


class CustomValidatorServiceProvider extends ServiceProvider {
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot() {
        Validator::extend('words', function($attribute, $value, $parameters, $validator) {
            if(count(explode(' ', $value)) < $parameters[0]){
                return false;
            }
            return true;
        });
        Validator::extend('number', function($attribute, $value, $parameters, $validator) {
            //$validator->setData([$attribute => string2decimal($validator->getData()[$parameters[0]])]);
            //dd($attribute, $value, $parameters, $validator, $validator->getData());
            $value = string2decimal($value);
            $min = false;
            if ($value === false) {
                return false;
            }
            // dump($validator);
            // $data = $validator->getData();
            // $data[$attribute] = $value;
            // $validator->setData($data);
            // dd($validator);
            // if (isset($parameters[0])) {
            //     if (is_numeric($parameters[0])) {
            //           $min = $parameters[0];
            //     } else {
            //         if (isset($validator->getData()[$parameters[0]])) {
            //             $min = string2decimal($validator->getData()[$parameters[0]]);
            //         } else {
            //             $min = 0;
            //         }
            //     }
            // }
            // if($min !== false && $value < $min){
            //     return false;
            // }
            return true;
        });
    }
}
