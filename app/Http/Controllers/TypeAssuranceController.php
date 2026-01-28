<?php

namespace App\Http\Controllers;

use App\Models\TypeAssurance;
use Illuminate\Http\Request;

class TypeAssuranceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $typeAssurances = TypeAssurance::orderBy('id','desc')->paginate(5); //model
        return view('type.typeassurance',['typeAssur'=>$typeAssurances]);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $typeAssurance = new TypeAssurance();
        return view('type.formTypeAssurance',['typeAssurance'=>$typeAssurance]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $typeAssurance = new TypeAssurance();
        $typeAssurance -> libelle = $request['libelle'];
        $typeAssurance -> save();
        return redirect('/type-assurance');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return typeAssurance :: find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $typeAssurance = $this->show($id);
        return view('type.formTypeAssurance',['typeAssurance'=>$typeAssurance]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $typeAssurance = $this->show($request['id']);
        $typeAssurance -> libelle = $request['libelle'];
        $typeAssurance -> save();
        return redirect('/type-assurance');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $typeAssurance = $this->show($id);
        $typeAssurance -> delete();
        return redirect('/type-assurance');
    }
}
