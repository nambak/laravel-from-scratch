<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIdeaRequest;
use App\Models\Idea;
use App\Notifications\IdeaPublished;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdeaController extends Controller
{
    public function index()
    {
        $ideas = Idea::all();

        return view('idea.index', compact('ideas'));
    }

    public function store(StoreIdeaRequest $request)
    {
        $idea = Auth::user()->ideas()->create([
            'description' => request('description'),
            'state' => 'pending'
        ]);

        // notify the user
        Auth::user()->notify(new IdeaPublished($idea));

        return redirect('/ideas');
    }

    public function show(Idea $idea)
    {
        return view('idea.show', compact('idea'));
    }

    public function edit(Idea $idea)
    {
        return view('idea.edit', compact('idea'));
    }

    public function update(Idea $idea)
    {
        $idea->update([
            'description' => request('description'),
        ]);

        return redirect("/ideas/{$idea->id}");
    }
}
