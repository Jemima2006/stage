<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;


class EleveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function liste(){
        $eleves = Eleve::all();
        return view ('liste',['eleves' => $eleves]);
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
         return view('formulaire');
    }
    public function store(Request $request): RedirectResponse
    {
        $eleve = new Eleve();

        $eleve->nom = $request->nom;
        $eleve->prenom = $request->prenom;
        $eleve->email = $request->email;
        $eleve->telephone = $request->telephone;
        $eleve->classroom_id = $request->classroom_id;
        $eleve->tuteur_id = $request->tuteur_id;
        $eleve->client_id = $request->client_id;

        $eleve->save();

        return redirect('/liste');
    }
    public function edit($id)
    {
        $eleve = Eleve::find($id);
        //select*from eleves where id =?
        return view('modifications', compact('eleve'));
    }
    public function update(Request $request, $id)
    {
        $eleve = Eleve::find($id);

        $eleve->nom = $request->nom;
        $eleve->prenom = $request->prenom;
        $eleve->email = $request->email;
        $eleve->telephone = $request->telephone;
        $eleve->classroom_id = $request->classroom_id;
        $eleve->tuteur_id = $request->tuteur_id;
        $eleve->client_id = $request->client_id;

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