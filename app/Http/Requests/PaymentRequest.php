<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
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
        'amount' => 'required|int',
        'date_payment' => 'required',
        'patient_id' => 'required',
        ];
    }

    public function messages()
    {
        return 
        [
            'amount.required' => 'La cantidad es requerida',
            'amount.int' => 'La cantidad solo debe de contener numeros.',

            'date_payment.required' => 'Su nombre es requerido',

            'patient_id.required' => 'El identificador del paciente es requerido',

        ];
    }
}
