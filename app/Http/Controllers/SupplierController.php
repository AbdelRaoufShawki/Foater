<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = Supplier::get();
        return view('suppliers',compact('supplier'));

    }

    public function create()
    {
        return view('add_supplier');

    }

    public function store(Request $request)
    {

        $request->validate([
            'name'=>'required',
            'phone'=>'required',
            'address'=>'required',
            'nid'=>'required',
            'balance'=>'required',
        ]);

        $supplier = Supplier::create([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'address'=>$request->address,
            'nid'=>$request->nid,
            'balance'=>$request->balance,
        ]);


        return redirect()->route('suppliers');
    }


    public function edit($id)
    {
        $supplier =Supplier::findOrFail($id);

        return view('edit_supplier',compact('supplier'));
    }

    public function update(Request $request,$id)
    {
        $supplier = Supplier::findOrFail($id)->update([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'address'=>$request->address,
            'nid'=>$request->nid,
            'balance'=>$request->balance,
        ]);

        return redirect()->route('suppliers');
    }

    public function delete($id)
    {

        $supplier = Supplier::findOrFail($id)->delete();

        return redirect()->route('suppliers');
    }
}
