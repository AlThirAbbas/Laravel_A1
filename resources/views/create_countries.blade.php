<!DOCTYPE html>
<html>
<body style="direction: rtl; float:right; text-align:center">

<h2>اضافة الرحلة</h2>


<!-- /resources/views/post/create.blade.php -->
<!--{{--
<h1>Create Post</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif--}}-->

<!-- Create Post Form -->
<form action="{{ route('country.store') }}" method="POST">
    @csrf
  <label for="name">:اسم الدولة</label><br>
  <input type="text" id="name" name="name" ><br><br>
  @error('name')
  <span style="color: red;">{{ $message }}</span>
  @enderror
  <input type="submit" value="اضف">
</form>

</body>
</html>

