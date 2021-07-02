<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Models\Blacklist;
use Auth;
use Illuminate\Support\Facades\Gate;


class BlacklistController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $blacklists=Blacklist::orderBy('created_at','desc')->paginate(20);
        return view('blacklist.index', compact('blacklists'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('blacklist.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $input=$request->all();
        $term=$input['query'];

    if($input['type']=='Name' || $input['type']=='Alias'){
        $blacklists=Blacklist::select('blacklists.*')
                    ->Where(DB::raw("CONCAT(blacklists.Name1,' ',blacklists.Name2)"),'LIKE','%'.$term.'%')
                    ->orWhere('ALIAS1','LIKE','%'.$term.'%')
                    ->orWhere('ALIAS2','LIKE','%'.$term.'%')
                    ->orWhere('ALIAS3','LIKE','%'.$term.'%')
                    ->paginate(20);
    }
    elseif($input['type']=='Phone'){
        $blacklists=Blacklist::select('blacklists.*')
                ->where('Phone1','LIKE','%'.$term.'%')
                ->paginate(20);
    }
    elseif($input['type']=='ID Number'){
        $blacklists=Blacklist::select('blacklists.*')
                ->where('ID_NUM','LIKE','%'.$term.'%')
                ->paginate(20);
    }
        
        return view('blacklist.search', compact('blacklists','input'));

    }

    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
        'Name1' => 'required',
        'Name2' => 'required',
        'ID_NUM' => 'required',
        'Phone1' => 'required',
        ]);

        $input=$request->all();
        $blacklist=Blacklist::create($input);
        return redirect('/blacklist/'.$blacklist->id);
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
        $blacklist=Blacklist::findorfail($id);
        return view('blacklist.show', compact('blacklist'));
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
        $blacklist=Blacklist::findorfail($id);
        return view('blacklist.edit', compact('blacklist'));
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
        'Name1' => 'required',
        'Name2' => 'required',
        'ID_NUM' => 'required',
        'Phone1' => 'required',
        ]);
        
        $input=$request->all();
        $blacklist=Blacklist::findorfail($id);
        $blacklist->update($input);
        return redirect('/blacklist/'.$blacklist->id)->with('status','Blacklist was updated successfully');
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
        $blacklist=Blacklist::findorfail($id);
        $blacklist->delete();
        return redirect('/blacklist')->with('status','Blacklist was deleted successfully');
    }
}