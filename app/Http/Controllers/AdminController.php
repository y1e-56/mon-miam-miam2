<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class AdminController extends Controller
{
    //
    public function createEmployee(Request $request)
{
    $request->validate([
        'nom' => 'required|string',
        'prenom' => 'required|string',
        'email' => 'required|email|unique:employees,email',
        'telephone' => 'required|string',
        'date_embauche' => 'required|date',
    ]);

    $employee = Employee::create($request->all());

    return response()->json(['message' => 'Employé créé avec succès', 'employee' => $employee], 201);
}

}
