<?php

namespace App\Http\Requests;

use Seblhaire\TableBuilder\Requests\TableDataBuilderGetRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class TablebuilderGetRequest extends TableDataBuilderGetRequest
{
    public $tableNames = [
        'tabtest', 
        'tab2'
    ];

    public $additionalParams = [
        'startdate' => 'string|date',
        'enddate' => 'string|date',
    ];
/*
    public function rules(): array
    {
        // Voir ce qui est soumis
        //dd($this->all());
        return array_merge(parent::rules(), [

            'dummy' => 'string'
        ]);
    }


    public function failedValidation(Validator $validator)
    {
        throw new ValidationException(
            $validator,
            response()->json([
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422)
        );
    }*/

    public function redirect()
    {
        return route('tablebuilder');
    }
}
