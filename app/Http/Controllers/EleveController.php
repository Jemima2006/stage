<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Tuteur;
use App\Models\Classeroom;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;


class EleveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function liste(){
        //$eleves = Eleve::all();
        $eleves = Eleve::orderBy('id', 'desc')->get();
        //$parents = Tuteur::all();
        return view ('liste',compact('eleves'));
        //return view('liste', compact('eleves'));
    }

    
    public function listetuteur(){
        //$eleves = Eleve::all();
        $tuteurs = Tuteur::orderBy('id', 'desc')->get();
        //$parents = Tuteur::all();
        return view ('listetuteurs',compact('tuteurs'));
        //return view('liste', compact('eleves'));
    }
    
    public function index()
    {
        //
    }
    /**
     * Show the form for creating a new resource.
     */

   public function create(Request $request)
    {
        $parents = Tuteur::all();
        $classrooms = Classeroom::all();
        
         return view('formulaire',compact('parents','classrooms'));
        
    }
    public function store(Request $request)
    
{
    
    $validated = $request->validate([
        'nom' => ['required', 'max:255'],
        'prenom' => ['required', 'max:255'],
        'email' => ['required', 'email', 'unique:eleves,email'],
        'telephone' => ['required', 'unique:eleves,telephone'],
        'classes' => ['required','exists:classerooms,id'],
        'tuteurs' => ['required','exists:tuteurs,id'],
    ]);
    $eleve = new Eleve();
        $eleve->nom = $validated['nom'];
        $eleve->prenom = $validated['prenom'];
        $eleve->email = $validated['email'];
        $eleve->telephone = $validated['telephone'];
        $eleve->classeroom_id = $validated['classes'];
        $eleve->tuteur_id = $validated['tuteurs'];
        

        $eleve->save();

        
    return redirect('/liste');
}
     
    public function edit($id)
    {
        $classeroom = Classeroom::all();
        $tuteur = Tuteur::all();
        $eleve = Eleve::find($id);
        //select*from eleves where id =?
        return view('modifications', compact('eleve','classeroom','tuteur'));
        //return ($eleve);
    }
    public function update(Request $request, $id)
    {
        $eleve = Eleve::find($id);
     
 

        $eleve->nom = $request->nom;
        $eleve->prenom = $request->prenom;
        $eleve->email = $request->email;
        $eleve->telephone = $request->telephone;
        $eleve->tuteur_id = $request->parent;
        $eleve->classeroom_id= $request->classe;
       
   
        //dd($request->all());
        $eleve->save();

        return redirect('/liste');
    }

    /**
     * Update the specified resource in storage
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Eleve $eleve, $id)
    {
        $eleve = Eleve::find($id);

        $eleve->delete();

        return redirect('/liste');
    }
}