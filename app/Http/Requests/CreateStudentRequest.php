<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateStudentRequest extends FormRequest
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
            'name' => 'required', //اسم حقل  فارغ
            'country_id' => 'required',
            'phones' => 'required',
            'nationaID' => 'required',
            'active' => 'required',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'حقل اسم مطلوب', //اسم حقل  فارغ اطبع له رساله
            'country_id.required' => 'حقل الدولة مطلوب', //اسم حقل  فارغ اطبع له رساله
            'phones.required' => 'حقل الهاتف مطلوب', //اسم حقل  فارغ اطبع له رساله
            'nationaID.required' => 'حقل الرقم القومي مطلوب', //اسم حقل  فارغ اطبع له رساله

            'active.required' => 'حقل التفعيل مطلوب', //اسم حقل  فارغ اطبع له رساله

        ];
    }
}
