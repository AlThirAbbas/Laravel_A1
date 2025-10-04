@extends('Main_layout')


@section('title')
الدورات
@endsection

@section('content')

 <!-- /.row -->

          <div class="col-12" style="background-color: white; padding:15px;">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title" style="text-align: center;float:none"> بيانات الدورات  </h3>
               <a class="btn btn-sm btn-info pull left" href="{{ route('training_courses.create') }}">اضافة جديد</a>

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


               <div class="card-tools">
                  <div class="input-group input-group-sm" style="width: 150px;">
                    <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

                    <div class="input-group-append">
                      <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                    </div>
                  </div>
                </div>
              </div>
              <!-- /.card-header -->

              <div class="card-body table-responsive p-0" style="height: 300px;">

                               <!--عمل شرط اذاكان جدول مافي بيانات اعرض جدول مع البيانات من قاعدة البيانات -->
              @if (@isset($data)and !@empty($data) and count($data)>0)




                <table id="example2" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th style="width: 20%">اسم الكورس</th>
                      <th> سعر الدورة</th>
                      <th> تاريخ البداية</th>
                      <th> تاريخ الانتهاء</th>
                      <th> ملاحظات</th>
                     <th>الاضافة </th>
                      <th> التحديث</th>
                      <th>التحكم</th>
                    </tr>
                  </thead>
                  <tbody>
                   @foreach ($data as $info)
                    <tr>
                      <td>{{$info->course_name}}</td>
                      <td>{{ $info->price*1 }} </td>
                      <td>{{$info->start_date}}</td>
                      <td>{{$info->end_date}}</td>
                       <td>{{$info->notes}}</td>
                      <td>{{$info->created_at}}</td>
                      <td>{{$info->updated_at}}</td>
                      <td style="width: 15%">
                        <a href="{{ route('training_courses.edit',$info->id) }}" class="button button4"style="  background-color: #04AA6D;color:white; padding: 5px;
                         ">تعديل</a>

                     <a href="{{ route('training_courses.destroy',$info->id) }}" class="button button4"style="  background-color: red;  padding: 5px;color:white;
                     ">حذف </a>

                     <a href="{{ route('training_courses.details',$info->id) }}" class="button button4"style="  background-color:rgb(9, 96, 60);color:white; padding: 5px;
                         ">طلاب</a>

                      </td>


                      </tr>

                   @endforeach


                  </tbody>
                </table>
              @else
              <p style="text-align: center; color:brown"> عفوا لاتوجد بيانات لعرضها </p>
              @endif
            </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>


@endsection
