<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DOAddstudentTotrainingCourses extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'studenID' => 'required', //اسم حقل  فارغ
            'enrolments_date' => 'required',

        ];
    }
    public function messages(): array
    {
        return [
            'studenID.required' => 'حقل اسم طالب مطلوب', //اسم حقل  فارغ اطبع له رساله
            'enrolments_date.required' => 'حقل تاريخ تسجيل مطلوب', //اسم حقل  فارغ اطبع له رساله

        ];
    }
}
