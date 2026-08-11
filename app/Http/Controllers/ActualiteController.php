<?php

namespace App\Http\Controllers;

use App\Models\Actualite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ActualiteController extends Controller
{

    public function actualite()
    {
    return view ('front.showactu');
    }
    
    public function index(Request $request)
{
    $query = Actualite::orderBy('dateActu', 'desc');

    if ($request->filled('annee')) {
        $query->whereYear('dateActu', $request->annee);
    }

    $actualites = $query->get();
/*
    foreach ($actualites as $actualite) {
        $actualite->randomImage = $this->getRandomImage();
    }
*/

        $folder = public_path('images');
            $images = glob($folder . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
            $totalImages = count($images);

            foreach ($actualites as $actualite) {
                if ($totalImages > 0) {
                    $image = $images[$actualite->id % $totalImages];
                    $actualite->randomImage = asset('images/' . basename($image));
                } else {
                    $actualite->randomImage = asset('images/default.png');
                }
            }





    return view('front.showactu', compact('actualites'));
}
    public function liste()
{
    $actualites = Actualite::orderBy('id', 'desc')->get();

    return view('front.liste', compact(
        'actualites',
    ));
}
    public function create(Request $request)
{
    return view('front.formulaire');
}


public function store(Request $request)
{
    $validated = $request->validate([
        'titleActu' => ['required', 'string', 'max:255'],
        'linkActu' => ['required', 'url', 'max:255'],
        'dateActu' => ['required', 'date'],
    ]);

    $actualite = new Actualite();

    $actualite->titleActu = $request->titleActu;
    $actualite->linkActu = $request->linkActu;
    $actualite->dateActu = $request->dateActu;

    $actualite->save();

    return redirect('/liste');
}


public function edit($id)
{
    $actualite = Actualite::find($id);

    return view('front.modifications', compact('actualite'));
}


public function update(Request $request, $id)
{
    $request->validate([
        'titleActu' => ['required', 'string', 'max:255'],
        'linkActu' => ['required', 'url', 'max:255'],
        'dateActu' => ['required', 'date'],
    ]);

    $actualite = Actualite::find($id);

    $actualite->titleActu = $request->titleActu;
    $actualite->linkActu = $request->linkActu;
    $actualite->dateActu = $request->dateActu;

    $actualite->save();

    return redirect('/liste');
}


public function destroy(Actualite $actualite, $id)
{
    $actualite = Actualite::find($id);

    $actualite->delete();

    return redirect()->route('actu');
}
  public function getRandomImage()
{
    $folder = public_path('images');

    $images = glob($folder . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);

    if (empty($images)) {
        return asset('images/default-actu.jpg');
    }

    $random = $images[array_rand($images)];

    return asset('images/' . basename($random));
}
    }