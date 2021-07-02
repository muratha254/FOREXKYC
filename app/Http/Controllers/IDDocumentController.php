<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IDDocument;
use Auth;
use Illuminate\Support\Facades\Gate;


class IDDocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $idDocuments=IDDocument::orderBy('created_at','desc')->paginate(20);
        return view('idDocument.index', compact('idDocuments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('idDocument.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'customer_id'=> 'required',
            'type'=> 'required',
            'number'=> 'required|unique:id_documents',
            'file'=> 'required | mimes:jpeg,bmp,png,pdf'
        ]);
        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        $file=$request->file('file');
        if(isset($file)){
                $input['scan']= 'storage/app/'.$request->file('file')->store('uploads');
        }
        $idDocument=IDDocument::create($input);
        return redirect('/customer/'.$idDocument->customer->id);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $idDocument=IDDocument::findorfail($id);
        return view('idDocument.edit', compact('idDocument'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $validatedData = $request->validate([
            'customer_id'=> 'required',
            'type'=> 'required',
            'number'=> 'required',
            'file'=> 'required | mimes:jpeg,bmp,png,pdf'
        ]);
        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        $file=$request->file('file');
        if(isset($file)){
                $input['scan']= 'storage/app/'.$request->file('file')->store('uploads');
        }
        
        $idDocument=IDDocument::findorfail($id);
        $idDocument->update($input);
        $customer=$idDocument->customer;
        return redirect('/customer/'.$customer->id)->with('status','ID Document was updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $idDocument=IDDocument::findorfail($id);
        $customer=$idDocument->customer;
        $idDocument->delete();
        return redirect('/customer/'.$customer->id)->with('status','ID Document was deleted successfully');
    }
}
