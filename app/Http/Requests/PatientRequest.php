<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatientRequest extends FormRequest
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
        'name' => 'required|string|min:3|max:255',
        'years_old' => 'required|int',
        'date_birth' => 'required',
        'gender' => 'required|string|min:5|max:10',
        'address' => 'required|string|min:8|max:255',
        'phone' => ['required', 'string', 'min:8', 'max:12', Rule::unique('patients')->ignore($this->patient)],
        'identification_card' => ['required', 'string', 'min:16', 'max:20', Rule::unique('patients')->ignore($this->patient)],
        'email' => ['required', 'string', Rule::unique('patients')->ignore($this->patient)],
        ];
    }

    public function messages ()
        {
            return 
            [
                'name.required' => 'Su nombre es requerido',
                'name.string' => 'El nombre solo debe contener caracteres',
                'name.min' => 'El nombre debe de contener al menos 3 caracteres',
                'name.max' => 'El nombre no debe de exceder los 255 caracteres ',

                'years_old.required' => 'La edad es requeridad.',
                'years_old.int' => 'La edad solo debe de contener numeros.',

                'date_birth.required' => 'La fecha de nacimiento es requerida.',

                'gender.required' => 'El género es requerido.',
                'gender.string' => 'El género solo debe de tener caracteres.',
                'gender.min' => 'El género debe de tener al menos 5 caracteres.',
                'gender.max' => 'El género no debe de pasar los 10 caracteres.',

                'address.required' => 'La dirección es requeridad.',
                'address.string' => 'La dirección solo debe de tener caracteres.',
                'address.min' => 'La dirección debe de tener al menos 8 caracteres.',
                'address.max' => 'La dirección no debe de pasar los 255 caracteres.',

                'phone.required' => 'El número de telefono es requerido.',
                'phone.string' => 'El número de telefono solo debe de tener caracteres.',
                'phone.min' => 'El número de telefono debe de tener al menos 8 caracteres.',
                'phone.max' => 'El número de telefono no debe de pasar los 12 caracteres.',
                'phone.unique' => 'El número de telefono es unico.',

                'identification_card.required' => 'La cédula es requerida.',
                'identification_card.string' => 'La cédula solo debe de tener caracteres.',
                'identification_card.min' => 'La cédula debe de tener al menos 16 caracteres.',
                'identification_card.max' => 'La cédula no debe de pasar los 20 caracteres.',
                'identification_card.unique' => 'La cédula es unica.',

                'email.required' => 'El correo es requerido.',
                'email.string' => 'El correo solo debe de tener caracteres.',
                'email.min' => 'El correo debe de tener al menos 6 caracteres',
                'email.max' => 'El correo no debe de pasar los 255 caracteres.',
                'email.unique' => 'El correo es único.',

            ];
        }
}
