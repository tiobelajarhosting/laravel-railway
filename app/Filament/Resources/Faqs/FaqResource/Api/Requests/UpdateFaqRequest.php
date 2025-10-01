<?php

namespace App\Filament\Resources\Faqs\FaqResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFaqRequest extends FormRequest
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
			'small_title' => 'required',
			'title' => 'required',
			'question' => 'required',
			'answer' => 'required|string'
		];
    }
}
