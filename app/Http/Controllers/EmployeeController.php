<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
class EmployeeController extends Controller
{
        public function employee(Request $request){
         $employees = Employee::all();
        return view('home', compact('employees'));
    }
        public function addemployee(Request $request) {
        return view('addemployee');
    }

    public function create(Request $request) {
    $request->validate([
        'name' => 'required',
        'fees' => 'required',
        'cources' => 'required|array',
        'image' => 'required|file|mimes:jpg,png,jpeg|max:10240',
    ]);

    $employee = new Employee;
    $employee->name = $request->name;
    $employee->fees = $request->fees;
    $employee->cources = json_encode($request->cources);

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $name = time() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('/uploads');
        $file->move($destinationPath, $name);
        $employee->image = $name;
    }

    $employee->save();

    return redirect()->route('employees.home')->with('success', 'employee created successfully');
}

    public function edit(Request $request, $id) {
        $employee = Employee::find($id);
        return view('editemployee', compact('employee'));
    }

     public function update(Request $request, $id){
        $request->validate([
        'name' => 'required',
        'fees' => 'required',
        'cources' => 'required|array',
        'image' => 'required|file|mimes:jpg,png,jpeg|max:10240',
        ]);

        $employee = Employee::find($id);
            $employee->name = $request->name;
            $employee->fees = $request->fees;
            $employee->cources = json_encode($request->cources);

            if($request->hasFile('image')) {
                $existingImagePath = public_path('uploads/' . $employee->image);
                 if (is_file($existingImagePath)) {
            unlink($existingImagePath);  // Delete the existing image file
        }

        $file = $request->file('image');
        $image = $file->getClientOriginalName();
        $name = time() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('/uploads');
        $imagePath = $destinationPath . "/" . $name;
        
        // Move the uploaded file
        $file->move($destinationPath, $name);

        // Update the image path in the database
        $employee->image = $name;
            
    }
        $employee->save();

    return redirect()->route('employees.home')->with('success', 'employee created successfully');

    }

}
