<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BillingRequest extends FormRequest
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
            'total_amount'  => 'required|int',
            'payment_date'  => 'required',
            'payment_id'  => 'required',
        ];
    }

    public function messages()
    {
        return 
        [
            'total_amount.required' => 'La cantidad es requerida',
            'total_amount.int' => 'La cantidad solo debe de contener numeros.',

            'payment_date.required' => 'La fechda del pago es requerido',

            'payment_id.required' => 'El identificador del pago es requerido',

        ];
    }
}
