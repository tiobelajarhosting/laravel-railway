<?php

namespace App\Filament\Resources\Footers\FooterResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFooterRequest extends FormRequest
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
			'logo' => 'required',
			'description' => 'required|string',
			'email' => 'required',
			'phone' => 'required',
			'location' => 'required',
			'facebook' => 'required',
			'instagram' => 'required',
			'twitter' => 'required',
			'linkedin' => 'required'
		];
    }
}
