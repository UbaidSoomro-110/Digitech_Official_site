<?php

namespace App\Http\Requests;

use App\Rules\Captcha;
use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
	public function rules()
	{
	    return [
	        'full_name' => 'required|string|max:255',
	        'email' => 'required|email',
	        'phone' => 'required|digits_between:10,15',
	        'course' => 'required|string|max:100',
	        'cv' => 'required|file|mimes:pdf,doc,docx|max:2048',
	        'g-recaptcha-response' => ['required', new Captcha],
	    ];
	}
	
	public function messages()
{
    return [
        'g-recaptcha-response.required' => 'Captcha is required.',
    ];
}
}