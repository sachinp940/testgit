<?php

namespace App\Http\Controllers;
use App\Models\Crud;
use Illuminate\Http\Request;

class CrudController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    //$cruds= Crud::all();
    $cruds=Crud::paginate(5);
    return view('crud.index',compact('cruds'));
}


  public function create()
  {
     return view('crud.create');
  }

   public function store(Request $request)
   {
        $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        ]);
        $crud= New Crud();
        $crud->name = $request->name;
        $crud->email = $request->email;
        $crud->phone = $request->phone;
        $crud->save();
        // dd($crud);
        return redirect()->route('crud.index')->with('success', 'Data created successfully.');
   }

    public function destroy($id)
    {
        $crud = Crud::findOrFail($id);
        $crud->delete();
        return redirect()->route('crud.index')->with('success', 'Data deleted successfully.');
    }

    public function edit($id)
    {
        $crud = Crud::findOrFail($id);
        return view('crud.edit', compact('crud'));
    }

     public function update(Request $request, $id)
     {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
        ]);
        $crud = Crud::findOrFail($id);
        $crud->name = $request->name;
        $crud->email = $request->email;
        $crud->phone = $request->phone;
        $crud->save();
        return redirect()->route('crud.index')->with('success', 'Data updated successfully.');
     }


   public function show($id)
   {
        $crud = Crud::findOrFail($id);
        return view('crud.show', compact('crud'));
   }

}
