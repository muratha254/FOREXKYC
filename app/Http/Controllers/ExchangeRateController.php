<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExchangeRate;
use App\Models\Currency;
use Auth;
use Illuminate\Support\Facades\Gate;

class ExchangeRateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        //
        $currency=Currency::find($id);
        return view('exchangeRate.create',compact('currency'));
        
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
        'buying' => 'required|max:255',
        'selling' => 'required|max:255',
        ]);
        $input=$request->all();
        $input['mean']=($input['buying']+$input['selling'])/2;
        $input['user_id']=Auth::user()->id;
        $exchangeRate=ExchangeRate::create($input);
        $currency=$exchangeRate->currency;
        return redirect('/currency/'.$currency->id)->with('status','Exchange Rate was added succesfully');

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
        $exchangeRate=ExchangeRate::find($id);
        return view('exchangeRate.edit',compact('exchangeRate'));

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
        'buying' => 'required|max:255',
        'selling' => 'required|max:255',
        ]);
        
        $exchangeRate=ExchangeRate::find($id);
        $input=$request->all();
        $input['mean']=($input['buying']+$input['selling'])/2;
        $exchangeRate->update($input);
        $currency=$exchangeRate->currency;
        return redirect('/currency/'.$currency->id)->with('status','Exchange Rate was updated succesfully');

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
        $exchangeRate=ExchangeRate::find($id);
        $currency=$exchangeRate->currency;
        $exchangeRate->delete();
        return redirect('/currency/'.$currency->id)->with('status','Exchange Rate was deleted succesfully');
    }
}
