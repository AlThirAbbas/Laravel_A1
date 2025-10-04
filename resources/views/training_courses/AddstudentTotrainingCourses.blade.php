@extends('Main_layout')

@section('title')
    اضافة طالب للدورة جديد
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
        <!-- form start -->
        <form method="POST"  action="{{ route('training_courses.DOAddstudentTotrainingCourses',$data['id']) }}"
            style="width: 80%; margin:0 auto; background-color:white">
            @csrf
            <div class="card-body">

                <div class="form-group">
                    <label>بيانات الطلاب</label>
                    <select name="studenID" id="studenID" class="form-control">
                        <option value=""> اختر الطالب</option>
                        @if (!@empty($students))
                            @foreach ($students as $info)
                                <option value="{{ $info->id }}"@if(old('studenID'==$info->id))selected @endif> {{ $info->name }} </option>
                            @endforeach
                        @endif
                    </select>
                    @error('studenID')
                        <span style="color: red;">{{ $message }}</span>
                    @enderror
                </div>



                 <div class="form-group">
                    <label for="enrolments_date">تاريخ تسجيله بالدورة </label>
                    <input autofocus type=date name="enrolments_date" class="form-control" value="@php echo date("Y-m-d");@endphp">

                    @error('enrolments_date')
                        <span style="color: red;">{{ $message }}</span>
                    @enderror



                <div class="form-group" style="text-align: center">
                    <button type="submit" class="btn btn-primary"> اضف الطالب للدورةالتدريبية</button>



                </div>

            </div>
            <!-- /.card-body -->


        </form>
        <a href="{{ route('training_courses.details',$info->id) }}" class="button button4"style="  background-color: red;  padding: 5px;color:white;
                     ">الغاء </a>
    </div>
@endsection
