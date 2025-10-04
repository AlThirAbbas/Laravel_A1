<!DOCTYPE html>
<html>
<body style="direction: rtl; float:right; text-align:center">

<h2>اضافة الرحلة</h2>

<form action="{{ route('update_flights',$data['id']) }}" method="POST">
    @csrf
  <label for="name">:اسم الرحلة</label><br>
  <input type="text" id="name" name="name" value="{{ $data['name'] }}" ><br><br>
  <input type="submit" value="تعديل">
</form>

</body>
</html>

