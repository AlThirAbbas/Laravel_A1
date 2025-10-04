<html>
<head>
<style>
table {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #ddd;
  padding: 8px;
}

tr:nth-child(even){background-color: #f2f2f2;}

tr:hover {background-color: #ddd;}

th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #04AA6D;
  color: white;
}
.button {
  background-color: #a44e09; /* Green */
  border: none;
  color: white;
  padding: 15px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
  float: right;
}
.button4 {border-radius: 10px;}
</style>
</head>
<body>

<h1 style="text-align: center">جدول بيانات الدول</h1>

<a href="{{ route('country.create') }}" class="button button4">اضافة جديد</a>

<table dir="rtl" style="text-align: center">
  <tr>
    <th style="text-align: center">الاسم</th>
    <th style="text-align: center">تاريخ الاضافة</th>
    <th></th>
  </tr>
@if(@isset($data)and !@empty($data))
@foreach ($data as $info )
<tr>
    <td>{{ $info->name }} </td>
    <td>{{ $info->created_at }}</td>
    <td><a href="{{ route('country.edit',$info->id) }}" class="button button4"style="  background-color: #04AA6D;  padding: 10px;
">تعديل</a>
<form method="POST" action="{{ route('country.destroy',$info->id) }}">
    @csrf
    @method('DELETE')
<button class="button button4"style="  background-color: red;  padding: 10px;
">حذف</button>
</form>

</td>
</tr>
@endforeach

@endif
</table>
</body>
</html>


