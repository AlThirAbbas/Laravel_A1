<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateStudentRequest;
use App\Models\countries;
use App\Models\Students;
use Illuminate\Http\Request;

class StundetController extends Controller
{
    public function index()
    {
        $data = Students::paginate(1);
        if (!empty($data)) {
            foreach ($data as $info) {
                $info->country_name = countries::where('id', '=', $info->country_id)->value('name');
            }
        }
        return view('students.index', ['data' => $data]);
    }
    public function create()
    {
        $countries = countries::select("id", "name")->where("active", 1)->get(); //Studentsمع جدولcountriesربط جدولين جدول
        return view('students.create', ['countries' => $countries]);
    }
    public function store(CreateStudentRequest $request)
    {


        $student = new Students();
        $student->name = $request->name;
        $student->country_id = $request->country_id;
        $student->nationaID = $request->nationaID;
        $student->phones = $request->phones;
        $student->address = $request->address;
        $student->notes = $request->notes;
        $student->active = $request->active;
        //upload image
        if ($request->has('photo')) {
            $image = $request->photo; //جيبت صور عندي
            $extension = strtolower($image->extension()); //عرفت لها اسم عشوئيه لا يكرار
            $filenname = time() . rand(1, 1000) . "." . $extension;
            $image->move("uploads", $filenname); //نقلت صور الي ملف بتعي
            $student->image = $filenname; //نضيف اسم الي قاعد البيانات
        }
        $student->save();
        return redirect()->route('student.index')->with(['success' => 'تم اضافة البيانات بنجاح']); // message is create

    }
    public function edit($id)
    {
        $data = Students::find($id);
        if (empty($data)) {
            return redirect()->route('student.index')->with(['error' => 'عفوا غير قادر للوصول البيات المطلوبة ']);
        }
        $countries = countries::select("id", "name")->where("active", 1)->get(); //عرض دولة


        return view('students.edit', ['data' => $data, 'countries' => $countries]);
    }

    public function update($id, CreateStudentRequest $request)
    {
        $datastudent = Students::find($id);
        if (empty($datastudent)) {
            return redirect()->back()->with(['error' => 'عفوا الاسم مسجل من قبل ']);
        }
        $datastudent->name = $request->name;
        $datastudent->country_id = $request->country_id;
        $datastudent->nationaID = $request->nationaID;
        $datastudent->phones = $request->phones;
        $datastudent->address = $request->address;
        $datastudent->notes = $request->notes;
        $datastudent->active = $request->active;
        //upload image
        if ($request->has('photo')) {
            $image = $request->photo; //جيبت صور عندي
            $extension = strtolower($image->extension()); //عرفت لها اسم عشوئيه لا يكرار
            $filenname = time() . rand(1, 1000) . "." . $extension;
            $image->move("uploads", $filenname); //نقلت صور الي ملف بتعي
            $datastudent->image = $filenname; //نضيف اسم الي قاعد البيان
        }
        $datastudent->save();
        return redirect()->route('student.index')->with(['success' => 'تم التعديل البيانات بنجاح']);
    }
    public function destroy($id)
    {
        $datastudent = Students::find($id);
        if (empty($datastudent)) {
            return redirect()->route('student.index')->with(['error' => 'عفوا غير قادر للوصول البيات المطلوبة ']);
        }
        $datastudent->delete();
        return redirect()->route('student.index')->with(['success' => 'تم الحذف بنجاح']);
    }
    public function ajax_search_student(Request $request)
    {
        if ($request->ajax()) {
            $name = $request->name;
            $data = Students::where('name', 'like', "%{$name}%")->paginate(1);

             if (!empty($data)) {
            foreach ($data as $info) {
                $info->country_name = countries::where('id', '=', $info->country_id)->value('name');
            }

        }
        return view('students.ajax_search_student',['data'=>$data]);
        }
    }
}
