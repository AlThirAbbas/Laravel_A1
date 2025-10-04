<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class createraingcouse extends FormRequest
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
            'courseID' => 'required', //اسم حقل  فارغ
            'price' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];
    }
    public function messages(): array
    {
        return [
            'courseID.required' => 'حقل الكورس مطلوب', //اسم حقل  فارغ اطبع له رساله
            'price.required' => 'حقل السعر مطلوب', //اسم حقل  فارغ اطبع له رساله
            'start_date.required' => 'حقل تاريخ البداية مطلوب', //اسم حقل  فارغ اطبع له رساله
            'end_date.required' => 'حقل تاريخ الانتهاء مطلوب', //اسم حقل  فارغ اطبع له رساله

        ];
    }
}
