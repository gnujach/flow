<?php

namespace App\Http\Controllers;

use App\Models\CCT;
use Inertia\Inertia;
use App\Http\Resources\CctCollection;
use Illuminate\Http\Request;

class CctController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('viewAny', Cct::class);
        return Inertia::render('Solicitudes/ListSolicitudes', [
            'solicitudes' => new CctCollection(
                Cct::where(1, '=', 1)
            )->OrderBy('cct', 'asc')
                ->paginate(config('openlink.perpage'))
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CCT  $cCT
     * @return \Illuminate\Http\Response
     */
    public function show(CCT $cCT)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CCT  $cCT
     * @return \Illuminate\Http\Response
     */
    public function edit(CCT $cCT)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CCT  $cCT
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CCT $cCT)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CCT  $cCT
     * @return \Illuminate\Http\Response
     */
    public function destroy(CCT $cCT)
    {
        //
    }
}
