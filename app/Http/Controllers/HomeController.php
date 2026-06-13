<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Team;
use App\Models\Pertandingan;
use App\Models\Klasemen;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ubah ini:
        $news = News::orderBy('published_at', 'desc')->get();

        $totalTeams = Klasemen::count();
        $totalMatches = Pertandingan::count();
        $totalGroups = Klasemen::distinct('group_name')->count('group_name');
        $totalNews = News::count();

        return view('home', compact('news', 'totalTeams', 'totalMatches', 'totalGroups', 'totalNews'));
    }

    public function berita()
    {
        $news = News::orderBy('published_at', 'desc')->paginate(9);
        return view('public.berita', compact('news'));
    }

    public function show(News $news)
    {
        return view('detail', compact('news'));
    }

    public function jadwal(Request $request)
    {
        $query = Pertandingan::query();

        // Filter babak
        if ($request->babak) {
            if ($request->babak == 'Fase Grup') {
                $query->whereIn('group_name', ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L']);
            } else {
                $query->where('group_name', $request->babak);
            }
        }

        // Pencarian berdasarkan tim A, tim B, atau stadion
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('team_a', 'like', "%{$search}%")
                    ->orWhere('team_b', 'like', "%{$search}%")
                    ->orWhere('stadium', 'like', "%{$search}%");
            });
        }

        $pertandingan = $query
            ->orderBy('match_date')
            ->orderBy('match_time')
            ->get();

        return view('public.jadwal', compact('pertandingan'));
    }


    public function klasemen()
    {
        $klasemen = Klasemen::orderBy('group_name')
            ->orderByDesc('points')
            ->orderByDesc('goal_difference')
            ->get();

        return view('public.klasemen', compact('klasemen'));
    }

}