@extends('Main_layout')

@section('title')
    تعديل طالب
@endsection

@section('content')
    <div class="col-md-12">

        <!--  message in create-->
        @if (Session::has('error'))
            <div class="alert alert-error"role="alert">
                {{ Session::get('error') }}
            </div>
        @endif


        <!-- /.card-header -->
        <!-- form start -->
        <form method="POST" enctype="multipart/form-data" action="{{ route('student.update',$data['id']) }}"
            style="width: 80%; margin:0 auto; background-color:white">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="name">اسم طالب</label>
                    <input autofocus type=text name="name" class="form-control" value="{{ old('name',$data['name']) }}">
                    @error('name')
                        <span style="color: red;">{{ $message }}</span>
                    @enderror

                </div>

                <div class="form-group">
                    <label> الدولة التابع لها الطالب</label>
                    <select name="country_id" id="country_id" class="form-control">
                        <option value=""> اختر الدولة</option>
                        @if (!@empty($countries))
                            @foreach ($countries as $info)
                                <option value="{{ $info->id }}" @if(old('country_id',$data ['country_id']==$info->id)) selected @endif> {{ $info->name }} </option>
                            @endforeach
                        @endif
                    </select>
                    @error('country_id')
                        <span style="color: red;">{{ $message }}</span>
                    @enderror
                </div>


                 <div class="form-group">
                    <label for="nationaID">الرقم القومي للهوية </label>
                    <input autofocus type=text name="nationaID" class="form-control" value="{{ old('nationaID',$data['nationaID']) }}">

                    @error('nationaID')
                        <span style="color: red;">{{ $message }}</span>
                    @enderror

                </div>

                 <div class="form-group">
                    <label for="phones">الهاتف </label>
                    <input autofocus type=text name="phones" class="form-control" value="{{ old('phones',$data['phones']) }}">

                    @error('phones')
                        <span style="color: red;">{{ $message }}</span>
                    @enderror

                </div>

                <div class="form-group">
                    <label for="address">العنوان </label>
                    <input autofocus type=text name="address" class="form-control" value="{{ old('address',$data['address']) }}">
                </div>

                <div class="form-group">
                    <label for="notes">ملاحظات </label>
                    <input autofocus type=text name="notes" class="form-control" value="{{ old('notes',$data['notes']) }}">
                </div>


                <div class="form-group">
                    <label>حالة التفعيل</label>
                    <select name="active" id="active"class="form-control">
                        <option value=""> اختر الحالة</option>
                        <option value="1"@if (old('active',$data['active']) == 1) selected @endif> مفعل </option>
                        <option value="0"@if (old('active',$data['active']) == 0) selected @endif> معطل </option>
                    </select>
                    @error('active')
                        <span style="color: red;">{{ $message }}</span>
                    @enderror
                </div>

                  <div class="form-group">
                    <label for="photo">قم بارفاق صورة في حالة تريد تغير </label>
                    <img src="{{asset('uploads/'.$data['image']) }}" style="width:200px; height:200px;;">
                    <input autofocus type="file" name="photo" class="form-control" id="photo">
                </div>



                <div class="form-group" style="text-align: center">
                    <button type="submit" class="btn btn-primary">تعديل الطالب</button>
                </div>
            </div>
            <!-- /.card-body -->


        </form>
    </div>
@endsection
