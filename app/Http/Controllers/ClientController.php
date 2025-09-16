<?php

namespace App\Http\Controllers;
use App\Models\Client;
use App\Models\Adress;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clientlist=Client::with('adress')->orderBy('created_at','desc')->paginate(10);
        
        return view('pages.index',["items"=>$clientlist]);
    }
    public function show($id)
    {
       $Client= Client::with('adress')->findOrfail($id);
       return view('pages.show',["Client"=>$Client]);
    }
    public function create()
    {
        $addresses = Adress::all(); 
        return view('pages.create',["addresses"=>$addresses]);
    }
    public function store(Request $request)
    {
       $validate=$request->validate(
        [
            'name'=>'required|string|max:255',
            'bio'=>'required|string|min:20|max:1000',
            'skill'=>'required|integer|min:0|max:100',
            'adress_id'=>'required|exists:adresses,id',
        ] );
        Client::create($validate);
        return redirect()->route('Users.index')->with('success','Client Created!');
    }
    public function destory($id)
    {
       $Client=Client::findOrfail($id);
       $Client->delete();
       return redirect()->route('Users.index')->with('success','Client Deleted!');
    }
}
