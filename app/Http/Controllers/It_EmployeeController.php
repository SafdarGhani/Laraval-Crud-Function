<?php

namespace App\Http\Controllers;
use App\Models\ItEmployee;
use Illuminate\Http\Request;

class It_EmployeeController extends Controller
{
   public function index()
   {
       $itEmployees = ItEmployee::get();
       return view('it-employees.index', compact('itEmployees'));
   }

   public function create()
   {
       return view('it-employees.create');
   }

   public function store(Request $request)
   {
       $request->validate([
           'name' => 'required|string|max:255',
           'age' => 'required|integer',
           'skills' => 'required|string|max:255',
           'address' => 'required|string|max:255',
           'designation' => 'required|string|max:255',
       ]);

       $employee = ItEmployee::where('name', $request->input('name'))->first();

       if ($employee) {
           return redirect()->back()->withErrors(['name' => 'Employee with this name already exists.']);
       }

       $itEmployee = new ItEmployee();
       $itEmployee->name = $request->input('name');
       $itEmployee->age = $request->input('age');
       $itEmployee->skills = $request->input('skills');
       $itEmployee->address = $request->input('address');
       $itEmployee->designation = $request->input('designation');
       $itEmployee->save();

       return redirect()->route('it-employees')->with('success', 'Employee added successfully.');
   }

   //Edit Employee Foam
   public function edit($id)
   {
    $itEmployees = ItEmployee::findOrFail($id);
    return view('it-employees.edit', compact('itEmployees'));
   }

   public function update(Request $request, $id)
   {
       $request->validate([
           'name' => 'required|string|max:255',
           'age' => 'required|integer',
           'skills' => 'required|string|max:255',
           'address' => 'required|string|max:255',
           'designation' => 'required|string|max:255',
       ]);

       $itEmployee = ItEmployee::findOrFail($id);
       $itEmployee->name = $request->input('name');
       $itEmployee->age = $request->input('age');
       $itEmployee->skills = $request->input('skills');
       $itEmployee->address = $request->input('address');
       $itEmployee->designation = $request->input('designation');
       $itEmployee->save();

       return redirect()->route('it-employees')->with('success', 'Employee updated successfully.');
   }

   public function destroy($id)
   {
       $itEmployee = ItEmployee::findOrFail($id);
       $itEmployee->delete();

       return redirect()->route('it-employees')->with('success', 'Employee deleted successfully.');
   }
}
