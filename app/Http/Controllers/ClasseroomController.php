<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classeroom;

class ClasseroomController extends Controller
{
    public function listeclasse(){
        $classerooms = Classeroom::orderBy('id', 'desc')->get();
        //$parents = Tuteur::all();
        return view ('listeclasse',compact('classerooms'));
        //return view('liste', compact('classerooms'));
    }
       public function create(Request $request)
    {
        $classrooms = Classeroom::all();
        
         return view('ajoutclasse',compact('classrooms'));
        
    }
    public function store(Request $request)
    
{
   
    $validated = $request->validate([
        'nom' => ['required', 'max:255'],
        'code_classe' => ['required', 'max:255'],
    ]);
    $classeroom = new classeroom();
        $classeroom->nom = $validated['nom'];
        $classeroom->code_classe = $validated['code_classe'];
        
    
        $classeroom->save();

     
    return redirect('/listeclasse');
}
     
    public function edit($id)
    {
        $classeroom = Classeroom::all();
        $classeroom = classeroom::find($id);
        //select*from classerooms where id =?
        return view('updateclasse', compact('classeroom','classeroom'));
        //return ($classeroom);
    }
    public function update(Request $request, $id)
    {
        $classeroom = classeroom::find($id);
     
 

        $classeroom->nom = $request->nom;
        $classeroom->code_classe = $request->code_classe;
       
   
        //dd($request->all());
        $classeroom->save();

        return redirect('/listeclasse');
    }

    /**
     * Update the specified resource in storage
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(classeroom $classeroom, $id)
    {
        $classeroom = Classeroom::find($id);

        $classeroom->delete();

        return redirect('/listeclasse');
    }
}
