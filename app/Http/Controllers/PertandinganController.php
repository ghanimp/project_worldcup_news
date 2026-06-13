<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use Illuminate\Http\Request;

class PertandinganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pertandingan::query();

        // Filter berdasarkan babak
        if ($request->filled('babak')) {
            $babak = $request->babak;
            if ($babak == 'Fase Grup') {
                $query->whereIn('group_name', ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L']);
            } else {
                $query->where('group_name', $babak);
            }
        }

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('team_a', 'like', "%{$search}%")
                    ->orWhere('team_b', 'like', "%{$search}%")
                    ->orWhere('stadium', 'like', "%{$search}%")
                    ->orWhere('group_name', 'like', "%{$search}%");
            });
        }

        $pertandingan = $query->orderBy('match_date')->orderBy('match_time')->paginate(10);

        return view('pertandingan.index', [
            'pertandingan' => $pertandingan,
            'search' => $request->search,
            'babak' => $request->babak
        ]);
    }

    public function create()
    {
        return view('pertandingan.create');
    }

    public function store(Request $request)
    {
        Pertandingan::create([
            'team_a' => $request->team_a,
            'team_b' => $request->team_b,
            'group_name' => $request->group_name,
            'stadium' => $request->stadium,
            'match_date' => $request->match_date,
            'match_time' => $request->match_time,
        ]);

        return redirect()->route('pertandingan.index');
    }

    public function show(Pertandingan $pertandingan)
    {
        //
    }

    public function edit(Pertandingan $pertandingan)
    {
        return view('pertandingan.edit', compact('pertandingan'));
    }

    public function update(Request $request, Pertandingan $pertandingan)
    {
        $pertandingan->update([
            'team_a' => $request->team_a,
            'team_b' => $request->team_b,
            'group_name' => $request->group_name,
            'stadium' => $request->stadium,
            'match_date' => $request->match_date,
            'match_time' => $request->match_time,
        ]);

        return redirect()->route('pertandingan.index');
    }

    public function destroy(Pertandingan $pertandingan)
    {
        $pertandingan->delete();

        return redirect()->route('pertandingan.index');
    }
}