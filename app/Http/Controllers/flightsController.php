<?php

namespace App\Http\Controllers;

use App\Models\flight;
use Illuminate\Http\Request;
use App\Http\Requests\CreateFlightRequest;

class flightsController extends Controller
{
    //نعرف دالة عرض البيانات
    public function index()
    {
        $data = flight::withTrashed()
        ->with('destenation')//نعرف علاقة هنا عشان عرض
        ->with('booking')//نعرف علاقة هنا عشان عرض
        ->paginate(20);
        //ordeby('id','DESC')->get();
        //paginate(20);
        //all(); //modelنجيب كل البيانات من
        return view('flights', ['data' => $data]); //توجية لصفحة العرض
    }
    public function create()
    {
        return view('create_flight');
    }
    public function store(CreateFlightRequest $request)

    {

$data =$request ->validated();
flight::create([
'name'=>$data['name']
]);

  /* $validated = $request->validate([
    'name'=>'required'
]);*/
        /*  طريقة الاولية*/
        /* $dataToInser = [
            'name' => $request->name,
            'created_at' => date('Y-m-d H:i:s')
        ];
        flight::create($dataToInser);
                return redirect()->route('flights');

        */

        /*  طريقة الثانية*/
        /*   $dataToInser['name']=$request->name;
        flight::create($dataToInser);
*/

        /*  طريقة الثالث*/
       /* $flight = new flight();
        $flight->name=$request ->name;
        $flight->save();*/

        return redirect()->route('flights');
    }

    public function edit($id)
    {

        $data = flight::find($id);
        return view('edit_flight', ['data' => $data]);
    }
    public function update($id, CreateFlightRequest $request)
    {
        /*  طريقة الاولية*/

        /* $flight =flight::find($id);
         $flight->name=$request->name;
        $flight->save();*/

        /*  طريقة الثانية*/
        $DataToUpdate['name'] = $request->name;
        flight::where("id", "=", $id)->update($DataToUpdate);
        return redirect()->route('flights');
    }
    public function delete($id)
    {
        /*  طريقة الاولية*/
        /* $flight= flight::find($id);
            $flight->delete();*/

        /*  طريقة الثانية*/
        flight::where("id", "=", $id)->forceDelete();//delete_soft قلبنها عشان وجود deleteبدل

        return redirect()->route('flights');
    }
     public function delete_soft($id)
    {
      flight::where("id", "=", $id)->delete();

        return redirect()->route('flights');
    }
     public function restore($id)//استرجع الحذف
    {
      flight::where("id", "=", $id)->restore();

        return redirect()->route('flights');
    }
}
