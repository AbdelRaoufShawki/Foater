<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoice = Invoice::get();
        return view('invoices',compact('invoice'));
    }

    public function create()
    {
        return view('create_invoice');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'phone'=>'required',
            'product'=>'required',
            'qty'=>'required',
            'price'=>'required',
            'total'=>'required'
        ]);

        $invoice = Invoice::create([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'product'=>$request->product,
            'qty'=>$request->qty,
            'price'=>$request->price,
            'total'=>$request->total
        ]);

        return redirect()->route('invoices');
    }


      public function showHome()
    {
        $invoices= Invoice::get();

        // return $invoices;
        return view('index',compact('invoices'));
    }

    public function edit($id)
    {
        $invoice = Invoice::findOrFail($id);

        return view('edit_invoice',compact('invoice'));

    }


    public function update(Request $request,$id)
    {
        $invoice = Invoice::findOrFail($id)->update([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'product'=>$request->product,
            'qty'=>$request->qty,
            'price'=>$request->price,
            'total'=>$request->total
        ]);

        return redirect()->route('invoices');
    }

    public function delete($id)
    {
        $invoice = Invoice::findOrFail($id)->delete();

        return redirect()->route('invoices');
    }
}
