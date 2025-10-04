<?php

use App\Http\Controllers\flightsController;
use App\Http\Controllers\UserController;
use App\Models\flight;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountriesController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\StundetController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Training_coursesController;
use App\Models\Students;

Route::get('/',[HomeController::class,'index'] )->name('home');
/*  */
/* route طباعة من دخل  */

Route::get('/print', function () {
    return "اهلا بكم";
});

/* Route Parometers */

Route::get('/Althir/{age}', function ($age) {
    return " عمري:" . $age;
});
/* print in code */
Route::get('/AT/{age?}/{county?}', function ($age = 25, $county = 'السودان') {
    return "عمري " . $age . " من دولة " . $county;
});

/*شرط */
Route::get('/uesr/{name}/{age}', function ($age, $name) {
    return "welcome" . $name . "your age is" . $age;
})->where(['age' => '[0-9]+', 'name' => '[a-z]+']);;


/* group */
Route::prefix('country')->group(function () {
    Route::get('name/{name}', function ($name) {
        return "Your country is " . $name;
    });
    Route::get('age/{age}', function ($age) {
        return "and You age is " . $age;
    });
});

/* Fallback Routes */
/*Route::fallback(function () {
    return "the page not found";
});*/

Route::get('/asd/{name}', function ($name) {
    return "your name is " . $name;
})->name('asd1');

//توجه تغير لغة
//عربي
Route::get('ar', function () {
session()->put('locale','ar');
return redirect()->back();
})->name('ar');
//انجليزي
Route::get('en', function () {
session()->put('locale','en');
return redirect()->back();
})->name('en');

/* Controller Routes */
Route::get('prin', [UserController::class, 'print1']);
Route::get('pag', [UserController::class, 'page']);
Route::get('login', [UserController::class, 'login']);

Route::get('/aa', function () {
    return view('master');
});
Route::get('/bb', function () {
    return view('page');
});
//نوجية ملف mod
Route::get('flights', function () {
    return flight::all();
});
Route::get('flights',[flightsController::class,'index'])->name('flights');
Route::get('create_flights',[flightsController::class,'create'])->name('create_flights');
Route::post('store_flight',[flightsController::class,'store'])->name('store_flight');
Route::get('edit_flights/{id}',[flightsController::class,'edit'])->name('edit_flights');
Route::post('update_flights/{id}',[flightsController::class,'update'])->name('update_flights');
Route::get('delete_flights/{id}',[flightsController::class,'delete'])->name('delete_flights');
Route::get('delete_soft/{id}',[flightsController::class,'delete_soft'])->name('delete_soft');
Route::get('restore/{id}',[flightsController::class,'restore'])->name('restore');

Route::resource('country',CountriesController::class);//->only(['index','create','edit','destroy']);// تواقف كل ما عاد الاتي   //->except(['update']);//تواقف فقط الاتي


//start courses
Route::get('courses',[CoursesController::class,'index'])->name('courses.index');
Route::get('create_courses',[CoursesController::class,'create'])->name('courses.create');
Route::post('store_courses',[CoursesController::class,'store'])->name('courses.store');
Route::get('edit_courses/{id}',[CoursesController::class,'edit'])->name('courses.edit');
Route::post('update_courses/{id}',[CoursesController::class,'update'])->name('courses.update');
Route::get('destroy_courses/{id}',[CoursesController::class,'destroy'])->name('courses.destroy');

//start students
Route::get('student',[StundetController::class,'index'])->name('student.index');
Route::get('create_student',[StundetController::class,'create'])->name('student.create');
Route::post('store_student',[StundetController::class,'store'])->name('student.store');
Route::get('edit_student/{id}',[StundetController::class,'edit'])->name('student.edit');
Route::post('update_student/{id}',[StundetController::class,'update'])->name('student.update');
Route::get('destroy_student/{id}',[StundetController::class,'destroy'])->name('student.destroy');
Route::post('ajax_search_student/',[StundetController::class,'ajax_search_student'])->name('student.ajax_search_student');

//start training_courses
Route::get('training_courses',[Training_coursesController::class,'index'])->name('training_courses.index');
Route::get('create_training_courses',[Training_coursesController::class,'create'])->name('training_courses.create');
Route::post('store_training_courses',[Training_coursesController::class,'store'])->name('training_courses.store');
Route::get('edit_training_courses/{id}',[Training_coursesController::class,'edit'])->name('training_courses.edit');
Route::post('update_training_courses/{id}',[Training_coursesController::class,'update'])->name('training_courses.update');
Route::get('destroy_training_courses/{id}',[Training_coursesController::class,'destroy'])->name('training_courses.destroy');
Route::get('details_training_courses/{id}',[Training_coursesController::class,'details'])->name('training_courses.details');
Route::get('AddstudentTotrainingCourses/{id}',[Training_coursesController::class,'AddstudentTotrainingCourses'])->name('training_courses.AddstudentTotrainingCourses');
Route::post('DOAddstudentTotrainingCourses/{id}',[Training_coursesController::class,'DOAddstudentTotrainingCourses'])->name('training_courses.DOAddstudentTotrainingCourses');
Route::get('DeletesStudentfromtrainingCourses/{id}',[Training_coursesController::class,'DeletesStudentfromtrainingCourses'])->name('training_courses.DeletesStudentfromtrainingCourses');
