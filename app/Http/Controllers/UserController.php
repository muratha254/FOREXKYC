<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\User;
use App\Models\Branch;
use App\Models\Permission;
use Auth;
use Illuminate\Support\Facades\Gate;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $users=User::orderBy('created_at','desc')->paginate(20);
        
        return view('user.index', compact('users'));
    }

    public function clearCache()
{   
    /* php artisan migrate */
    \Artisan::call('optimize');

    dd('optimization-done');
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $branches=Branch::all();
        return view('user.create',compact('branches'));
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
        'name'=> 'required',
        'email'=> 'required',
        'phone'=> 'required',
        ]);
        

        $input=$request->all();
        if($input['role']=='Adminstrator')
        {
            $input['is_admin']=1;
        }
        $input['password']=Hash::make($input['password']);
        $user=User::create($input);
        
        $permissionD=array(); 
        $permissionD['create_customer']=$input['create_customer']?? null;
        $permissionD['edit_customer']=$input['edit_customer']?? null;
        $permissionD['delete_customer']=$input['delete_customer']?? null;
        $permissionD['create_transaction']=$input['create_transaction']?? null;
        $permissionD['edit_transaction']=$input['edit_transaction']?? null;
        $permissionD['delete_transaction']=$input['delete_transaction']?? null;
        $permissionD['generate_excel_reports']=$input['generate_excel_reports']?? null;
        $permissionD['mark_as_suspicious']=$input['mark_as_suspicious']?? null;
        $permissionD['branch_permissions']=$input['branch_permissions']?? null;
        $permissionD['user_permissions']=$input['user_permissions']?? null;
        if(isset($input['branches'])){
        $permissionD['branches']=implode(',', $input['branches']);
        }
        $permissionD['user_id']=$user->id;
        if(config('app.local') == true){
        $permissionD['local']=1;    
        }
        $permission=Permission::create($permissionD);

        return redirect('/user/'.$user->id);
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
        $user=User::findorfail($id);
        
        return view('user.show', compact('user'));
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
        $user=User::findorfail($id);
        $branches=Branch::all();
        return view('user.edit', compact('user','branches'));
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
        'name'=> 'required',
        'email'=> 'required',
        'phone'=> 'required',
        ]);
        $input=$request->all();
        if(!empty($input['password'])){
            $input['password']=Hash::make($input['password']);
        }else{
            unset($input['password']);
        }
        $user=User::findorfail($id);
        $user->update($input);

        $permissionD=array();
        $permissionD['create_customer']=$input['create_customer']?? null;
        $permissionD['edit_customer']=$input['edit_customer']?? null;
        $permissionD['delete_customer']=$input['delete_customer']?? null;
        $permissionD['create_transaction']=$input['create_transaction']?? null;
        $permissionD['edit_transaction']=$input['edit_transaction']?? null;
        $permissionD['delete_transaction']=$input['delete_transaction']?? null;
        $permissionD['generate_excel_reports']=$input['generate_excel_reports']?? null;
        $permissionD['mark_as_suspicious']=$input['mark_as_suspicious']?? null;
        $permissionD['branch_permissions']=$input['branch_permissions']?? null;
        $permissionD['user_permissions']=$input['user_permissions']?? null;
        if(isset($input['branches'])){
        $permissionD['branches']=implode(',', $input['branches']);
        }
        $permissionD['user_id']=$user->id;
        if(config('app.local') == true){
        $permissionD['local']=1;    
        }
        $permission=$user->permission;
        $permission->update($permissionD);
        
        return redirect('/user/'.$user->id)->with('status
            User was updated successfully');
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
        $user=User::findorfail($id);
        $user->delete();
        return redirect('/user')->with('status
            User was deleted successfully');
    }
}
