<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Seblhaire\TableBuilder\Rules\TableGetParamsRule;
use Seblhaire\TableBuilder\Requests\TableDataBuilderRequest;

class TablebuilderGetRequest extends TableDataBuilderRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [config('tablebuilder.table.getattribute') => ['sometimes', new TableGetParamsRule(['tabtest' => [
                    'startdate' => 'string|date',
                    'enddate' => 'string|date',
                ]
            ])
        ]];   
        return $rules;    
    }
}
