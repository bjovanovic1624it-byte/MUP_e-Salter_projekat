<?php

namespace App\Http\Controllers;

use App\Http\Requests\PoliceStationStoreRequest;
use App\Http\Requests\PoliceStationUpdateRequest;
use App\Models\PoliceStation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PoliceStationController extends Controller
{
    public function index(Request $request): View
    {
        PoliceStation::ensureDefaultsExist();

        $policeStations = PoliceStation::orderBy('city')->orderBy('name')->get();

        return view('police-stations.index', [
            'policeStations' => $policeStations,
        ]);
    }

    public function create(Request $request): View
    {
        return view('police-stations.create');
    }

    public function store(PoliceStationStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        PoliceStation::create([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('police-stations.index')
            ->with('success', 'Policijska stanica je uspešno dodata.');
    }

    public function show(Request $request, PoliceStation $policeStation): View
    {
        $policeStation->load('appointments.applicationRequest');

        return view('police-stations.show', [
            'policeStation' => $policeStation,
        ]);
    }

    public function edit(Request $request, PoliceStation $policeStation): View
    {
        return view('police-stations.edit', [
            'policeStation' => $policeStation,
        ]);
    }

    public function update(PoliceStationUpdateRequest $request, PoliceStation $policeStation): RedirectResponse
    {
        $validated = $request->validated();

        $policeStation->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('police-stations.index')
            ->with('success', 'Podaci o policijskoj stanici su uspešno ažurirani.');
    }

    public function destroy(Request $request, PoliceStation $policeStation): RedirectResponse
    {
        $policeStation->delete();

        return redirect()
            ->route('police-stations.index')
            ->with('status', 'Policijska stanica je obrisana.');
    }
}
