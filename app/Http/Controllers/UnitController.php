<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Unit::where('soft_delete',0)->orderBy('id')->get();

        return view('admin.unit.index', [
            'data' => $data,
            'countPendingOrders' => OrderController::pendingOrders(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.unit.create',
            [
                'countPendingOrders' => OrderController::pendingOrders(),
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);

        $data = new Unit();
        $data->name = $request->name;
        $data->creator_id = auth()->user()->id;
        $data->save();

        session()->flash('success', 'Berhasil menambahkan data!');
        return redirect()->route('unit.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function show(Unit $unit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Unit::where('soft_delete',0)->where('id',$id)->first();
        if(!$data) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->route('unit.index');
        }
        return view('admin.unit.edit',
            [
                'data' => $data,
                'countPendingOrders' => OrderController::pendingOrders(),
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate(['name'=>'required']);

        $data = Unit::findOrFail($id);
        if(!$data) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->route('unit.index');
        }
        $data->name = $request->name;
        $data->updater_id = auth()->user()->id;
        $data->save();

        session()->flash('success', 'Berhasil mengubah data!');
        return redirect()->route('unit.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Unit::findOrFail($id);
        if(!$data) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->route('unit.index');
        }
        $data->soft_delete = 1;
        $data->updater_id = auth()->user()->id;
        $data->save();

        session()->flash('success', 'Berhasil menghapus data!');
        return redirect()->route('unit.index');
    }
}
