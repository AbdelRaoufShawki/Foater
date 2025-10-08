<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $client = Client::get();

        return view('client',compact('client'));
    }

    public function create()
    {
        return view('add_client');
    }

    public function insert(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'phone'=>'required',
            'nid'=>'required',
            'address'=>'required'
        ]);

        Client::create([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'nid'=>$request->nid,
            'address'=>$request->address
        ]);

        return redirect()->route('client');
    }



    public function edit($id)
    {

        $client = Client::findOrFail($id);

        return view('edit_client',compact('client'));
    }


    public function update(Request $request,$id)
    {
        $client = Client::findOrFail($id)->update([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'nid'=>$request->nid,
            'address'=>$request->address
        ]);

        return redirect()->route('client');
    }


    public function delete($id)
    {
        $client = Client::findOrFail($id)->delete();

        return redirect()->route('client');
    }
}
