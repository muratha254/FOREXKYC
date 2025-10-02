<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Currency;
use Auth;
use Illuminate\Support\Facades\Gate;


class CurrencyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $currencies=Currency::orderBy('order','asc')->get();

        return view('currency.index', compact('currencies'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('currency.create');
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
        $currency=explode('-',$input['currency']);
        $currencyD=array();
        $currencyD['name']=$currency[0];
        $currencyD['country']=$currency[0];
        $currencyD['code']=$currency[1];
        $currencyD['user_id']=Auth::user()->id;
        $currency=Currency::create($currencyD);
        return redirect('/currency/'.$currency->id);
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
        $currency=Currency::find($id);
        $exchangeRates=$currency->exchangeRates()->orderBy('created_at','desc')->paginate(10);
        $chartRates=$currency->exchangeRates()->orderBy('created_at','asc')->take(20)->get();
        return view('currency.show',compact('currency','exchangeRates','chartRates'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $currency = Currency::findOrFail($id);
        return view('currency.edit', compact('currency'));
    }

    public function getRate($id)
    {
        $currency=Currency::find($id);
        return response()->json([
    'currency' => $currency->code,
    'buying' => $currency->buying,
    'selling' => $currency->selling,
    'mean' => $currency->mean
]);
    }
    


    public function sortable(Request $request)
    {
        $currencies = Currency::orderBy('order','asc')->get();

        foreach ($currencies as $currency) {
            $currency->timestamps = false; // To disable update_at field updation
            $id = $currency->id;
            foreach ($request->order as $order) {
                if ($order['id'] == $id) {
                    $currencyD=array();
                    $currencyD['order']=$order['position'];
                    $currency->update($currencyD);
                }
            }
        }
        
        return response('Update Successfully.', 200);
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
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'code' => 'required|string|max:3|unique:currency,code,' . $id,
            'order' => 'nullable|integer|min:1',
        ]);

        $currency = Currency::findOrFail($id);
        $validatedData['user_id'] = Auth::user()->id;
        $currency->update($validatedData);
        
        return redirect('/currency/'.$currency->id)->with('status', 'Currency updated successfully!');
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
        $currency=Currency::find($id);
        $currency->delete();
        return redirect('/currency');
    }
}
