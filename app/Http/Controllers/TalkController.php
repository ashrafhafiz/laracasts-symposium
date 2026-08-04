<?php

namespace App\Http\Controllers;

use App\Enums\TalkType;
use App\Models\Talk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TalkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $talks = Auth::user()->talks()->get();

        return view('talks.index', compact('talks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('talks.create', ['talk' => new Talk]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Auth::user()->talks()->create($validated);

        return redirect()->route('talks.index')->with('success', 'Talk created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Talk $talk)
    {
        Gate::authorize('view', $talk);

        return view('talks.show', compact('talk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Talk $talk)
    {
        Gate::authorize('update', $talk);

        return view('talks.edit', compact('talk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Talk $talk)
    {
        Gate::authorize('update', $talk);

        $validated = $request->validate($this->rules());

        $talk->update($validated);

        return redirect()->route('talks.show', ['talk' => $talk])->with('success', 'Talk updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Talk $talk)
    {
        Gate::authorize('delete', $talk);

        $talk->delete();

        return redirect()->route('talks.index')->with('success', 'Talk deleted successfully!');
    }

    /**
     * Get the validation rules used to create/update a talk.
     *
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'length' => 'string|nullable',
            'type' => ['required', Rule::enum(TalkType::class)],
            'abstract' => 'string|nullable',
            'organizer_notes' => 'string|nullable',
        ];
    }
}
