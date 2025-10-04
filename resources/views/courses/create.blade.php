@extends('Main_layout')

@section('title')
اضافة كورس
@endsection

@section('content')
<div class="col-md-12">

      <!--  message in create-->
               @if(Session::has('error'))
               <div class="alert alert-error"role="alert">
                {{ Session::get('error') }}
               </div>
               @endif


              <!-- /.card-header -->
              <!-- form start -->
              <form  method="POST" action="{{ route('courses.store') }}" style="width: 80%; margin:0 auto; background-color:white">
                @csrf
                <div class="card-body">
                  <div class="form-group">
                    <label for="name">اسم الكورس</label>
                    <input autofocus type=text name="name" class="form-control" value="{{ old('name') }}">
                 @error('name')

                 <span style="color: red;">{{ $message }}</span>

                 @enderror

                </div>
                  <div class="form-group">
                    <label >حالة التفعيل</label>
                    <select name="active" id="active"class="form-contol">
                   <option value="">  اختر الحالة</option>
                    <option value="1"@if (old('active')==1 )selected @endif> مفعل </option>
                   <option value="0"@if(old('active')==0 and old('active')!='') selected @endif> معطل </option>
                    </select>
                   @error('active')
                 <span style="color: red;">{{ $message }}</span>

                 @enderror
                  </div>
                  <div class="form-group" style="text-align: center">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
                </div>
                <!-- /.card-body -->


              </form>
  </div>
@endsection
