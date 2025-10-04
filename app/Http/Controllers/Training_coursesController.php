<?php

namespace App\Http\Controllers;

use App\Http\Requests\createraingcouse;
use App\Http\Requests\DOAddstudentTotrainingCourses;
use App\Models\Courses;
use App\Models\Students;
use Illuminate\Http\Request;
use App\Models\Training_courses;
use App\Models\training_courses_enrolments;

class Training_coursesController extends Controller
{
    public function index()
    {
        $data = Training_courses::all();
        if (!empty($data)) {
            foreach ($data as $info) {
                $info->course_name = Courses::where('id', '=', $info->courseID)->value('name');
            }
        }
        return view('training_courses.index', ['data' => $data]);
    }
    public function create()
    {
        $Courses = Courses::select("id", "name")->where("active", 1)->get(); //Studentsمع جدولcountriesربط جدولين جدول
        return view('training_courses.create', ['Courses' => $Courses]);
    }
        public function store(createraingcouse $request)
    {
        $student = new Training_courses();
        $student->courseID  = $request->courseID ;
        $student->start_date = $request->start_date;
        $student->end_date = $request->end_date;
        $student->price = $request->price;
        $student->notes = $request->notes;


        $student->save();
        return redirect()->route('training_courses.index')->with(['success' => 'تم اضافة البيانات بنجاح']); // message is create

    }
      public function edit($id){
    $data =Training_courses::find($id);
   if(empty($data)){
    return redirect()->route('training_courses.index')->with(['error'=>'عفوا غير قادر للوصول البيات المطلوبة ']);
  }
        $Courses = Courses::select("id", "name")->where("active", 1)->get(); //عرض بيانات كورسات


  return view('training_courses.edit',['data'=>$data,'Courses'=>$Courses]);
}
public function update($id,createraingcouse $request)
{
    $dataTraining =Training_courses::find($id);
   if(empty($dataTraining)){
    return redirect()->back()->with(['error'=>'عفوا الاسم مسجل من قبل ']);
  }
  $dataTraining->courseID  = $request->courseID ;
        $dataTraining->start_date = $request->start_date;
        $dataTraining->end_date = $request->end_date;
        $dataTraining->price = $request->price;
        $dataTraining->notes = $request->notes;

            $dataTraining->save();
 return redirect()->route('training_courses.index')->with(['success'=>'تم التعديل البيانات بنجاح']);

}
public function destroy($id){
    $dataTraining =Training_courses::find($id);
   if(empty($dataTraining)){
    return redirect()->route('training_courses.index')->with(['error'=>'عفوا غير قادر للوصول البيات المطلوبة ']);
  }
  $dataTraining->delete();
      return redirect()->route('training_courses.index')->with(['success'=>'تم الحذف بنجاح']);

}
public function details($id){
    $dataTraining =Training_courses::find($id);
   if(empty($dataTraining)){
    return redirect()->route('training_courses.index')->with(['error'=>'عفوا غير قادر للوصول البيات المطلوبة ']);
  }
//var_dump($dataTraining);
  $dataTraining ['course_name'] = Courses::where('id', '=', $dataTraining['courseID'])->value('name');
 $dataTraining['StudnetCounter']=training_courses_enrolments::where('training_courses','=',$id)->count();//حسب الطلاب مسجلين في الدوره


 $training_courses_enrolments=training_courses_enrolments::select("*")->where('training_courses','=',$id)->get();//حسب الطلاب مسجلين في الدوره
 if(!empty($training_courses_enrolments))
    foreach($training_courses_enrolments as $info){
      $info->student_name = Students::where('id', '=', $info->studenID)->value('name');

}
 return view('training_courses.details', ['data' => $dataTraining,'training_courses_enrolments'=>$training_courses_enrolments]);
}
public function AddstudentTotrainingCourses($id)
    {
     $dataTraining =Training_courses::find($id);
   if(empty($dataTraining)){
    return redirect()->route('training_courses.index')->with(['error'=>'عفوا غير قادر للوصول البيات المطلوبة ']);
  }

        $students = Students::select("id", "name")->where("active", 1)->get(); //Studentsمع جدولcountriesربط جدولين جدول
        return view('training_courses.AddstudentTotrainingCourses', ['students' => $students,'data'=>$dataTraining]);
    }

    public function DOAddstudentTotrainingCourses($id,DOAddstudentTotrainingCourses $request)
 {

          $dataTraining =Training_courses::find($id);
     if(empty($dataTraining)){
      return redirect()->route('training_courses.index')->with(['error'=>'عفوا غير قادر للوصول البيات المطلوبة ']);
  }
   $StudnetCounter=training_courses_enrolments::where('training_courses','=',$id)->where('studenID','=',$request->studenID)->count();//  حسب الطلاب مسجلين في الدوره ونعرف متغير يساوي طالب
   if($StudnetCounter >0){// اذا كان متغير سند لها رقم طالب اصغر من صفر
        return redirect()->route('training_courses.details',$id)->with(['error'=>'عفوا هذا الطالب مسجل من قبل ']);//اذهب الي صفحة تعديل الدورة

 }
 $dataToInsesrt['training_courses']=$id ;
 $dataToInsesrt['studenID']=$request->studenID;
  $dataToInsesrt['enrolments_date']=$request->enrolments_date;
training_courses_enrolments::create($dataToInsesrt);
  return redirect()->route('training_courses.details',$id)->with(['success'=>'تم تسجبل طالب']);

}

public function DeletesStudentfromtrainingCourses($id)
    {
     $data_training_courses_enrolments =training_courses_enrolments::find($id);
   if(empty($data_training_courses_enrolments)){
    return redirect()->route('training_courses.index')->with(['error'=>'عفوا غير قادر للوصول البيات المطلوبة ']);
  }
$data_training_courses_enrolments ->delete();
         return redirect()->route('training_courses.details',$data_training_courses_enrolments)->with(['success'=>'تم حذف طالب']);

}
}
