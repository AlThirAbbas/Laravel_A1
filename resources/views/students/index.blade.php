@extends('Main_layout')


@section('title')
    الطلاب
@endsection

@section('content')

    <!-- /.row -->

    <div class="col-12" style="background-color: white; padding:15px;">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title" style="text-align: center;float:none"> بيانات الطلاب
                    <a href="{{ route('ar') }}">ar</a>
                    <a href="{{ route('en') }}">en</a>

                    <br> <br><a class="btn btn-sm btn-info pull left"
                        href="{{ route('student.create') }}">{{ __('mycustom.ADDNEW') }}</a>
                </h3>

                <!-- بحث البيانات طلاب من خلال اسم طالب -->
                <div class="col-md-3">
                    <input autofocus type=text name="searchByName" id="searchByName" placeholder="بحث باسم الطالب"
                        class="form-control">

                </div>
            </div>
            <!--  message in create-->
            @if (Session::has('success'))
                <div class="alert alert-success"role="alert">
                    {{ Session::get('success') }}
                </div>
            @endif

            @if (Session::has('error'))
                <div class="alert alert-error"role="alert">
                    {{ Session::get('error') }}
                </div>
            @endif




            <div class="card-body table-responsive p-0" style="height: auto;" id="ajax_responce_div">



                <!--عمل شرط اذاكان جدول مافي بيانات اعرض جدول مع البيانات من قاعدة البيانات -->
                @if (@isset($data) and !@empty($data) and count($data) > 0)
                    <table id="example2" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>اسم الطالب</th>
                                <th> الدولة</th>
                                <th> العنوان</th>
                                <th> الهاتف</th>
                                <th> الصورة</th>
                                <th> ملاحظات</th>
                                <th> التفعيل</th>
                                <th>الاضافة </th>
                                <th> التحديث</th>
                                <th>التحكم</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $info)
                                <tr>
                                    <td>{{ $info->name }}</td>
                                    <td>{{ $info->country_name }} </td>
                                    <td>{{ $info->address }}</td>
                                    <td>{{ $info->phones }}</td>
                                    <td><img style="width: 70px;height:70px;" src="{{ asset('uploads/' . $info->image) }}">
                                    </td>
                                    <td>{{ $info->notes }}</td>
                                    <td>
                                        @if ($info->active == 1)
                                            مفعل
                                        @else
                                            معطل
                                        @endif
                                    </td>
                                    <td>{{ $info->created_at }}</td>
                                    <td>{{ $info->updated_at }}</td>
                                    <td style="width: 15%">
                                        <a href="{{ route('student.edit', $info->id) }}" class="button button4"style="  background-color: #04AA6D;color:white; padding: 5px;
                                 ">تعديل</a>

                                        <a href="{{ route('student.destroy', $info->id) }}" class="button button4"style="  background-color: red;  padding: 5px;color:white;
                             ">حذف </a>
                                    </td>


                                </tr>
                            @endforeach


                        </tbody>
                    </table>
                    <div class="col-md-12">
                        {{ $data->links('pagination::bootstrap-4') }}
                    </div>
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

@section('scripts')
    <script>
        $(document).ready(function() {
                    $(document).on('input', "#searchByName", function(e) {
                        var name = $(this).val();
                        jQuery.ajax({
                            url: '{{ route('student.ajax_search_student') }}',
                            type: 'post',
                            'dataType': 'html',
                            cache: false,
                            data: {
                                "_token": '{{ csrf_token() }}',
                                name: name
                            },
                            success: function(data) {
                                $("#ajax_responce_div").html(data);

                            },
                            error: function() {


                            }


                        });

                    });
                    $(document).on('click', '#ajax_pagination_in_search a ', function(e) {
                        e.preventDefault();
                        var name = $(this).val();
                        var url =$(this).attr("href");
                        jQuery.ajax({
                            url: url,
                            type: 'post',
                            'dataType': 'html',
                            cache: false,
                            data: {
                                "_token": '{{ csrf_token() }}',
                                name: name
                            },
                            success: function(data) {
                                $("#ajax_responce_div").html(data);

                            },
                            error: function() {


                            }});

                        });

                    });

    </script>
@endsection
