<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Auth;
use Illuminate\Support\Facades\Gate;


class ImageController extends Controller
{
    //
    public function imageCropPost(Request $request,$id)
    {
        $data = $request->image;


        list($type, $data) = explode(';', $data);
        list(, $data)      = explode(',', $data);


        $data = base64_decode($data);
        $image_name= time().'.png';
        $path = str_replace("public","",public_path()) . '/storage/app/uploads/' . $image_name;
        file_put_contents($path, $data);

        $customer=Customer::find($id);
        $customerD=array();
        $customerD['picture']="/storage/app/uploads/" . $image_name;
        $customer->update($customerD);

        /*return redirect('/profile/'.$user->id);*/
        return response()->json(['success'=>'done']);
    }

}
