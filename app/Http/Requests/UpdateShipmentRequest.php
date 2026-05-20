<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\UserTrucker;
use App\Rules\UserClient;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:128',
            'from_city' => 'required|string|max:64',
            'from_country' => 'required|string|max:64',
            'to_city' => 'required|string|max:64',
            'to_country' => 'required|string|max:64',
            'price' => 'required|integer',
            'status' => 'required|string|max:20',
            'details' => 'required|string',
            'user_id' => ['required', new UserTrucker()],
            'client_id' => ['required',new UserClient()],
        ];
    }
}
