@extends('Main_layout')


@section('title')
الكورسات
@endsection

@section('content')

 <!-- /.row -->

          <div class="col-12" style="background-color: white; padding:15px;">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title" style="text-align: center;float:none"> بيانات الكورسات  </h3>
               <a class="btn btn-sm btn-info pull left" href="{{ route('courses.create') }}">اضافة جديد</a>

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
                      <th>الاسم</th>
                      <th>حالة التفعيل</th>
                      <th>تاريح الاضافة</th>
                      <th>تاريخ التحديث</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                   @foreach ($data as $info)
                    <tr>
                      <td>{{$info->name}}</td>
                      <td>@if($info->active==1)مفعل   @else معطل @endif</td>
                      <td>{{$info->created_at}}</td>
                      <td>{{$info->updated_at}}</td>
                      <td>
                        <a href="{{ route('courses.edit',$info->id) }}" class="button button4"style="  background-color: #04AA6D;color:white; padding: 10px;
                         ">تعديل</a>

                     <a href="{{ route('courses.destroy',$info->id) }}" class="button button4"style="  background-color: red;  padding: 10px;color:white;
                     ">حذف نهائي</a>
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
