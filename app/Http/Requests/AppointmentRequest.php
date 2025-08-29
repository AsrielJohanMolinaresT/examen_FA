<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AppointmentRequest extends FormRequest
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
            'date_appoitment' => 'required',
            'time' => 'required|string',
            'dentist_id' => 'required',
            'patient_id' => 'required',
        ];
    }

    public function messages()
    {
        return 
        [
            'date_appoitment.required' => 'La fecha es requerida',

            'dentist_id.required' => 'El identificador del dentista es requerido',

            'patient_id.required' => 'El identificador del paciente es requerido',
        ];
    }
}
