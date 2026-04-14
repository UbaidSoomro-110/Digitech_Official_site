<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index(){
        $services = DB::select('select * from services');
        return view('service', compact('services'));
    }

    public function create(){
        return view('add_service');
    }

        public function store(Request $request)
    {
        $service_name = $request->input('service_name');
        $short_description = $request->input('short_description');
        $long_description = $request->input('long_description');
        $image = time().'.'.$request->image->extension();
        $request->image->move(public_path('img'), $image);
       
        $data=array('service_name'=>$service_name,'short_description'=>$short_description,'long_description'=>$long_description,'image'=>$image);
        DB::table('services')->insert($data);
        return back()->with('status','Record inserted successfully.')->with('image',$image);
    }

    public function details($slug){
        $ser = Service::where('slug', $slug)->first();
        return view('Detail', compact('ser'));
    }
    
        public function careers(){
        
        return view('careers');
    }
            public function gallery(){
        
        return view('gallery');
    }
    
}