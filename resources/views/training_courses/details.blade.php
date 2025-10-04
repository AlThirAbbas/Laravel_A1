@extends('Main_layout')

@section('title')
    تعديل دورة جديد
@endsection

@section('content')
    <div class="col-md-12">

        <!--  message in create-->
               @if(Session::has('success'))
               <div class="alert alert-success"role="alert">
                {{ Session::get('success') }}
               </div>
               @endif

               @if(Session::has('error'))
               <div class="alert alert-error"role="alert">
                {{ Session::get('error') }}
               </div>
               @endif

        <!-- /.card-header -->

        <div class="card-body"style="background-color:white !important">
            <table id="example2" class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <td> اسم الدورة</td>
                        <td>{{ $data['course_name'] }} </td>

                    </tr>


                     <tr>
                        <td> السعر</td>
                        <td>{{ $data['price']*1 }} </td>

                    </tr>

                    <tr>
                        <td> تاريخ البداية</td>
                        <td>{{ $data['start_date'] }} </td>

                    </tr>

                     <tr>
                        <td> تاريخ الانتهاء</td>
                        <td>{{ $data['end_date'] }} </td>

                    </tr>

                     <tr>
                        <td> ملاحظات </td>
                        <td>{{ $data['notes'] }} </td>

                    </tr>

                     <tr>
                        <td> عدد الطلاب المسجلبن بالدورة </td>
                        <td>{{ $data['StudnetCounter']*1 }} </td>

                    </tr>

                     <tr>
                        <td>
                            <a href="{{ route('training_courses.AddstudentTotrainingCourses',$data ['id']) }}" class="button button4"style="  background-color: #04AA6D;color:white; padding: 5px;
                         ">اضافة طالب للدورة</a>
                        </td>

                    </tr>
        </div>
        <!-- /.card-body -->

        </table>



                               <!--عمل شرط اذاكان جدول مافي بيانات اعرض جدول مع البيانات من قاعدة البيانات -->
              @if (@isset($training_courses_enrolments)and !@empty($training_courses_enrolments) and count($training_courses_enrolments)>0)




                <table id="example2" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th style="width: 20%">اسم الكورس</th>
                      <th>  اسم الطالب</th>
                      <th> تاريخ تسجيل </th>

                     <th>الاضافة </th>

                    </tr>
                  </thead>
                  <tbody>
                   @foreach ($training_courses_enrolments as $info)
                    <tr>
                      <td>{{$info->student_name}}</td>
                      <td>{{ $info->enrolments_date }} </td>
                      <td>{{$info->created_at}}</td>
                      <td style="width: 15%">

                     <a href="{{ route('training_courses.DeletesStudentfromtrainingCourses',$info->id) }}" class="button button4"style="  background-color: red;  padding: 5px;color:white;
                     ">حذف </a>

                      </td>


                      </tr>

                   @endforeach


                  </tbody>
                </table>
              @else
              <p style="text-align: center; color:brown"> عفوا لاتوجد بيانات لعرضها </p>
              @endif
            </div>
    </div>
@endsection
