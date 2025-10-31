<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $cards = new Card();
        // $cards = $cards->get();

        $cards = Card::all();

        return view('cards.index', compact(['cards']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cards.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:255'],
            'class' => ['required', 'max:255'],
            'is_super' => ['nullable'],
            'size' => ['required', 'numeric'],
            'max_deep' => ['required', 'numeric'],
            'min_deep' => ['required', 'numeric'],
            'babies' => ['required', 'numeric'],
            'babies_size' => ['required', 'numeric']
        ]);

        $card = new Card();
        $card->name = $request->name;
        $card->class = $request->class;
        $card->size = $request->size;
        $card->max_deep = $request->max_deep;
        $card->min_deep = $request->min_deep;
        $card->babies = $request->babies;
        $card->babies_size = $request->babies_size;

        if($request->has('is_super')){
            $card->is_super = true;
        }

        $card->save(); #INSERT INTO cards (name, class, size, ....) VALUES ('nome', 'classe', 'size', ....)
        
        return redirect()->route('cards.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $card = Card::find($id);

        return view('cards.show', compact(['card']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $card = Card::find($id);

        return view('cards.create', compact(['card']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => ['required', 'max:255'],
            'class' => ['required', 'max:255'],
            'is_super' => ['nullable'],
            'size' => ['required', 'numeric'],
            'max_deep' => ['required', 'numeric'],
            'min_deep' => ['required', 'numeric'],
            'babies' => ['required', 'numeric'],
            'babies_size' => ['required', 'numeric']
        ]);

        $card = Card::find($id);
        $card->name = $request->name;
        $card->class = $request->class;
        $card->size = $request->size;
        $card->max_deep = $request->max_deep;
        $card->min_deep = $request->min_deep;
        $card->babies = $request->babies;
        $card->babies_size = $request->babies_size;

        if($request->has('is_super')){
            $card->is_super = true;
        }else{
            $card->is_super = false;
        }

        $card->save();
        
        return redirect()->route('cards.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $card = Card::find($id);

        $card->delete();

        return redirect()->route('cards.index');
    }
}
