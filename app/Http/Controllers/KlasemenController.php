<?php

namespace App\Http\Controllers;

use App\Models\Klasemen;
use Illuminate\Http\Request;

class KlasemenController extends Controller
{
    public function index(Request $request)
    {
        $query = Klasemen::query();

        // Filter berdasarkan grup
        if ($request->filled('group')) {
            $query->where('group_name', $request->group);
        }

        // Filter pencarian berdasarkan nama tim
        if ($request->filled('search')) {
            $query->where('team', 'like', '%' . $request->search . '%');
        }

        $klasemen = $query->orderBy('group_name')
            ->orderBy('points', 'desc')
            ->orderBy('goal_difference', 'desc')
            ->get();

        return view('klasemen.index', [
            'klasemen' => $klasemen,
            'search' => $request->search,
            'selectedGroup' => $request->group
        ]);
    }

    public function create()
    {
        return view('klasemen.create');
    }

    public function store(Request $request)
    {
        $goalDifference = $request->goals_for - $request->goals_against;
        $points = ($request->win * 3) + $request->draw;

        Klasemen::create([
            'team' => $request->team,
            'group_name' => $request->group_name,

            'played' => $request->played,
            'win' => $request->win,
            'draw' => $request->draw,
            'loss' => $request->loss,

            'goals_for' => $request->goals_for,
            'goals_against' => $request->goals_against,

            'goal_difference' => $goalDifference,
            'points' => $points,
        ]);

        return redirect()->route('klasemen.index');
    }

    public function show(Klasemen $klasemen)
    {
        //
    }

    public function edit(Klasemen $klasemen)
    {
        return view('klasemen.edit', compact('klasemen'));
    }

    public function update(Request $request, Klasemen $klasemen)
    {
        $goalDifference = $request->goals_for - $request->goals_against;
        $points = ($request->win * 3) + $request->draw;

        $klasemen->update([
            'team' => $request->team,
            'group_name' => $request->group_name,

            'played' => $request->played,
            'win' => $request->win,
            'draw' => $request->draw,
            'loss' => $request->loss,

            'goals_for' => $request->goals_for,
            'goals_against' => $request->goals_against,

            'goal_difference' => $goalDifference,
            'points' => $points,
        ]);

        return redirect()->route('klasemen.index');
    }

    public function destroy(Klasemen $klasemen)
    {
        $klasemen->delete();

        return redirect()->route('klasemen.index')
            ->with('success', 'Data berhasil dihapus');
    }
}