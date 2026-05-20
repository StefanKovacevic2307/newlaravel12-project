<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\UserClient;

class NewShipmentRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'title' => 'required|string|max:128',
        'from_city' => 'required|string|max:64',
        'from_country' => 'required|string|max:64',
        'to_city' => 'required|string|max:64',
        'to_country' => 'required|string|max:64',
        'price' => 'required|integer',
        'status' => 'required|string|max:10',

        'details' => 'required|string',
        'documents' =>'required|array',
        'document.*' =>'file|mimes:jpg,webp,pdf',
        'client_id' => ['required', new UserClient()]
        ];
    }
}
