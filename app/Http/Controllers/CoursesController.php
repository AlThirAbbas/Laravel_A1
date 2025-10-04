<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCourseVlidationRequest;
use Illuminate\Http\Request;
use App\Models\Courses;

class CoursesController extends Controller
{
public function index(){
    $data=Courses::all();
    return view('courses.index',['data'=>$data]);
}
public function create(){
return view('courses.create');
}
public function store(CreateCourseVlidationRequest $request){
  $counter=Courses::where('name','=',$request->name)->count();
  if($counter>0){
    return redirect()->back()->with(['error'=>'عفوا الاسم مسجل من قبل '])->withInput();
  }

    $course=new Courses();
    $course->name=$request->name;
    $course->active=$request->active;
    $course->save();

   /* $dataToInsert['name']=$request->name;
    $dataToInsert['active']=$request->active;
Courses::create($dataToInsert);*/
    return redirect()->route('courses.index')
    ->with(['success'=>'تم اضافة البيانات بنجاح']);// message is create

}
public function edit($id){
    $data =Courses::find($id);
   if(empty($data)){
    return redirect()->back()->with(['error'=>'عفوا الاسم مسجل من قبل ']);
  }
  return view('courses.edit',['data'=>$data]);
}
public function update($id,CreateCourseVlidationRequest $request)
{
    $dataCourse =Courses::find($id);
   if(empty($dataCourse)){
    return redirect()->back()->with(['error'=>'عفوا الاسم مسجل من قبل ']);
  }
$dataCourse['name']=$request->name;
$dataCourse['active']=$request->active;
$dataCourse->save();
 return redirect()->route('courses.index')->with(['success'=>'تم التعديل البيانات بنجاح']);

}
public function destroy($id){
    $dataCourse =Courses::find($id);
   if(empty($dataCourse)){
    return redirect()->route('courses.index')->with(['error'=>'عفوا الاسم مسجل من قبل ']);
  }
  $dataCourse->delete();
      return redirect()->route('courses.index')->with(['success'=>'تم الحذف بنجاح']);

}
}
