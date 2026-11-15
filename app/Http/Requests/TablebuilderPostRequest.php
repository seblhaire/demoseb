<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

use Seblhaire\TableBuilder\Requests\TableDataBuilderRequest;

class TablebuilderPostRequest extends TableDataBuilderRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $data =  array_merge(parent::rules(), [
            'startdate' => 'string|date',
            'enddate' => 'string|date',

        ]);
        return $data;
    }
}

