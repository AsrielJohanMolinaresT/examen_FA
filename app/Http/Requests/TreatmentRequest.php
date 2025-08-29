<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class TreatmentRequest extends FormRequest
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
        'name'  => 'required|string|min:3|max:255',
        'description' => 'required|string|min:3|max:255',
        'cost' => 'required|int',
        'specialty' => 'required|string|min:3|max:255',
        'dentist_id' => 'required',
        ];
    } 

    public function messages()
    {
        return 
        [
            'name.required' => 'Su nombre es requerido',
            'name.string' => 'El nombre solo debe contener caracteres',
            'name.min' => 'El nombre debe de contener al menos 3 caracteres',
            'name.max' => 'El nombre no debe de exceder los 255 caracteres ',

            'description.required' => 'La descripción es requerida',
            'description.string' => 'La descripción solo debe contener caracteres',
            'description.min' => 'La descripción debe de contener al menos 3 caracteres',
            'description.max' => 'La descripción no debe de exceder los 255 caracteres ',

            'cost.required' => 'El costo es requerido',
            'cost.int' => 'El costo solo debe de contener numeros.',

            'specialty.required' => 'Su nombre es requerido',
            'specialty.string' => 'El nombre solo debe contener caracteres',
            'specialty.min' => 'El nombre debe de contener al menos 3 caracteres',
            'specialty.max' => 'El nombre no debe de exceder los 255 caracteres ',

            'dentist_id.required' => 'El identificador del dentista es requerido',
        ]; 
    }
}
