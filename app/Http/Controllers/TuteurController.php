<?php

namespace App\Http\Controllers;

use App\Models\Tuteur;
use Illuminate\Http\Request;

class tuteurController extends Controller
{
    public function listetuteur(){
        $tuteurs = tuteur::orderBy('id','desc')->get();
        //$parents = Tuteur::all();
        return view ('listetuteurs',compact('tuteurs'));
        //return view('liste', compact('tuteurs'));
    }
       public function create(Request $request)
    {
        $tuteurs = tuteur::all();
        
         return view('ajoututeur',compact('tuteurs'));
        
    }
    public function store(Request $request)
    
{
    
 $validated = $request->validate([
        'nom' => ['required', 'max:255'],
        'prenom' => ['required', 'max:255'],
        'telephone' => ['required', 'unique:tuteurs,telephone'],
        'email' => ['required', 'email', 'unique:tuteurs,email'],
        'profession' => ['required'],
        'adresse' => ['required'],
    ]);
    $tuteur = new tuteur();
        $tuteur->nom = $validated['nom'];
        $tuteur->prenom = $validated['prenom'];
        $tuteur->telephone = $validated['telephone'];
        $tuteur->email = $validated['email'];
        $tuteur->profession= $validated['profession'];
        $tuteur->adresse = $validated['adresse'];
        

        $tuteur->save();

        
    return redirect('/listetuteurs');
}
     
    public function edit($id)
    {
        $tuteur = tuteur::all();
        $tuteur = tuteur::find($id);
        //select*from tuteurs where id =?
        return view('updatetuteur', compact('tuteur','tuteur'));
        //return ($tuteur);
    }
    public function update(Request $request, $id)
    {
        $tuteur = tuteur::find($id);
     
 

        $tuteur->nom = $request->nom;
        $tuteur->prenom = $request->prenom;
        $tuteur->telephone = $request->telephone;
        $tuteur->email = $request->email;
        $tuteur->profession = $request->profession;
        $tuteur->adresse= $request->adresse;
       
   
        //dd($request->all());
        $tuteur->save();

        return redirect('/listetuteurs');
    }

    /**
     * Update the specified resource in storage
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(tuteur $tuteur, $id)
    {
        $tuteur = tuteur::find($id);

        $tuteur->delete();

        return redirect('/listetuteurs');
    }
}

