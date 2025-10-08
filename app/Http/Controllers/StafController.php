<?php

namespace App\Http\Controllers;

use App\Models\Staf;
use Illuminate\Http\Request;

class StafController extends Controller
{
    public function index()
    {
        $staf = Staf::get();
        return view('staf',compact('staf'));

    }

    public function create()
    {
        return  view('add_staf');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'JobName'=>'required',
            'phone'=>'required',
            'nid'=>'required',
            'salary'=>'required'
        ]);

        $staf = Staf::create([
            'name'=>$request->name,
            'JobName'=>$request->JobName,
            'phone'=>$request->phone,
            'nid'=>$request->nid,
            'salary'=>$request->salary
        ]);

         return redirect()->route('staf');
    }


    // public function showStaf()
    // {
    //     $staf= Staf::get();

    //     return view('index',compact('staf'));
    // }

    public function edit($id)
    {
        $staf = Staf::findOrFail($id);

        return view('edit_staf',compact('staf'));
    }

    public function update(Request $request,$id)
    {
        $staf = Staf::findOrFail($id)->update([
            'name'=>$request->name,
            'JobName'=>$request->JobName,
            'phone'=>$request->phone,
            'nid'=>$request->nid,
            'salary'=>$request->salary
        ]);

        return redirect()->route('staf');
    }


    public function delete($id)
    {
        $staf = Staf::findOrFail($id)->delete();

        return redirect()->route('staf');
    }


}
