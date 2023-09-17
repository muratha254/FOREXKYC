<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransferProvider;
use Auth;
use Illuminate\Support\Facades\Gate;


class TransferProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $transferProviders=TransferProvider::paginate(20);
        return view('transferProvider.index', compact('transferProviders'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('transferProvider.create');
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
        $input=$request->all();
        $transferProvider=TransferProvider::create($input);
        return redirect('/transferProvider/'.$transferProvider->id);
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
        $transferProvider=TransferProvider::find($id);
        return view('transferProvider.show',compact('transferProvider'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $transferProvider=TransferProvider::find($id);
        return view('transferProvider.edit', compact('transferProvider'));
        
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
        $transferProvider=TransferProvider::find($id);
        $input=$request->all();
        $transferProvider->update($input);
        return redirect('/transferProvider/'.$transferProvider->id);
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
        $transferProvider=TransferProvider::find($id);
        $transferProvider->delete();
        return redirect('/transferProvider');
    }
}
