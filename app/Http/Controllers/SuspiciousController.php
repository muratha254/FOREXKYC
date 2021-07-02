<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Suspicious;
use Auth;
use Illuminate\Support\Facades\Gate;


class SuspiciousController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $suspiciouss=Suspicious::orderBy('created_at','desc')->paginate(20);
        return view('suspicious.index', compact('suspiciouss'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
        'reason'=> 'required',
        ]);
        
        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        $suspicious=Suspicious::create($input);
        if(isset($suspicious->transfer_id)){
          return redirect('/transfer/'.$suspicious->transfer_id);  
        }
        else{
            return redirect('/forex/'.$suspicious->forex_id);
        }
        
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
        $suspicious=Suspicious::findorfail($id);
        
        return view('suspicious.show', compact('suspicious'));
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
        $suspicious=Suspicious::findorfail($id);
        
        return view('suspicious.edit', compact('suspicious'));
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
        'reason'=> 'required',
        'user_id'=> 'required',
        ]);
        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        $suspicious=Suspicious::findorfail($id);
        $suspicious->update($input);
        
        return redirect('/suspicious/'.$suspicious->id)->with('status','Suspicious was updated successfully');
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
        $suspicious=Suspicious::findorfail($id);
        $suspicious->delete();
        return redirect('/suspicious')->with('status','Suspicious was deleted successfully');
    }
}
