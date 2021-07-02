<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use Illuminate\Support\Facades\Gate;
use Auth;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        if (Gate::denies('branch_permissions', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
        $branches=Branch::orderBy('created_at','desc')->paginate(20);
        return view('branch.index', compact('branches'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        if (Gate::denies('branch_permissions', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
        return view('branch.create');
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
        'name' => 'required',
        'location' => 'required',
        'tel' => 'required',
        ]);

        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        $branch=Branch::create($input);
        return redirect('/branch/'.$branch->id);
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
        $branch=Branch::findorfail($id);
        return view('branch.show', compact('branch'));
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
        if (Gate::denies('branch_permissions', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
        $branch=Branch::findorfail($id);
        return view('branch.edit', compact('branch'));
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
        'name' => 'required',
        'location' => 'required',
        'tel' => 'required',
        ]);

        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        $branch=Branch::findorfail($id);
        $branch->update($input);
        return redirect('/branch/'.$branch->id)->with('status','Branch was updated successfully');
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
        if (Gate::denies('branch_permissions', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
        $branch=Branch::findorfail($id);
        $branch->delete();
        return redirect('/branch')->with('status','Branch was deleted successfully');
    }
}
