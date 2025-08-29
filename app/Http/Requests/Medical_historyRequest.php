<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Medical_historyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'date' => 'required',
        'description'  => 'required|string|min:3|max:255',
        'diagnosis' => 'required|string|min:3|max:255',
        'medication ' => 'required|string|min:3|max:255',
        'notes' => 'nullable|string|min:3|max:255',
        'patient_id' => 'required',
        ];
    }

    public function messages()
    {
        return 
        [
            'date.required' => 'La fecha es requerida',

            'description.required' => 'La descripción es requerida',
            'description.string' => 'La descripción solo debe contener caracteres',
            'description.min' => 'La descripción debe de contener al menos 3 caracteres',
            'description.max' => 'La descripción no debe de exceder los 255 caracteres ',

            'diagnosis.required' => 'La diagnosis es requerida',
            'diagnosis.string' => 'La diagnosis solo debe contener caracteres',
            'diagnosis.min' => 'La diagnosis debe de contener al menos 3 caracteres',
            'diagnosis.max' => 'La diagnosis no debe de exceder los 255 caracteres ',

            'medication.required' => 'La medicación es requerida',
            'medication.string' => 'La medicación solo debe contener caracteres',
            'medication.min' => 'La medicación debe de contener al menos 3 caracteres',
            'medication.max' => 'La medicación no debe de exceder los 255 caracteres ',

            'patient_id.required' => 'El identificador del pago es requerido',

        ];
    }
}
