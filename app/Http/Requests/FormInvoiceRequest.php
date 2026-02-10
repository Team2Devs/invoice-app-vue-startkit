<?php

namespace App\Http\Requests;

//use id;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Container\Attributes\Auth;
use Illuminate\Foundation\Http\FormRequest;

class FormInvoiceRequest extends FormRequest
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
            'customer_id' => 'required',
            'date' => 'required',
            'due_date' => 'required',
            'number' => 'required',
            'reference' => 'required',
            'discount' => 'required',
            'note' => 'required',
            'sub_total' => 'required',
            'user_id' => 'required|exists:users,id', // Rule for the newly added field
        ];
    }
    protected function prepareForValidation(): void
    {
        // Example: Merge a user_id from the authenticated user into the request data
        $this->merge([
            'user_id' => Auth::id()
            //'user_id' => $this->user()->id,
        ]);
    }
}
