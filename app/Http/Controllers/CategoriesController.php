<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // mengambil data dari table users
        $data = Categories::with('creator')->where('soft_delete',0)->orderByDesc('updated_at')->paginate(12);

        // mengirim data dari table users ke view index
        return view('admin.categories.index', [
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
        return view('admin.categories.create',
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
        if(!is_null($request->photo)) {
            $image = $request->photo;
            $namaFile = $image->getClientOriginalName();
            $image->storePubliclyAs('images', $namaFile, 'public');
        }

        $data = Categories::create([
            'photo_url' => !empty($namaFile) ? '/storage/images/'.$namaFile : null,
            'title' => $request->title,
            'creator_id' => auth()->user()->id
        ]);

        if($data) {
            session()->flash('success', 'Berhasil membuat kategori baru!');
            return redirect('/admin/categories');
        } else {
            session()->flash('error', 'Gagal membuat kategori baru!');
            return redirect('/admin/categories');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Categories::with('creator')->where('id',$id)->first();
        if(!$data) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->back();
        } else {
            return view('admin.categories.show', [
                'data' => $data,
                'countPendingOrders' => OrderController::pendingOrders(),
            ]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Categories::findOrFail($id);
        if(!$data) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->back();
        } else {
            return view('admin.categories.update', [
                'data' => $data,
                'countPendingOrders' => OrderController::pendingOrders(),
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        if(!is_null($request->newPhoto)) {
            $image = $request->newPhoto;
            $namaFile = $image->getClientOriginalName();
            $image->storePubliclyAs('images', $namaFile, 'public');
            $nama_lokasi = '/storage/images/'.$namaFile;
        }

        $data = Categories::findOrFail($request->id);
        if(!$data) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->back();
        } else {
            $data->title = $request->title;
            $data->photo_url = empty($nama_lokasi) ? $data->photo_url : $nama_lokasi;
            $data->save();

            session()->flash('success', 'Berhasil ubah kategori!');
            return redirect('/admin/categories');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {
        $data = Categories::findOrFail($id);
        if(!$data) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->back();
        } else {
            $data->soft_delete = 1;
            $data->creator_id = auth()->user()->id;
            $data->save();

            session()->flash('success', 'Berhasil hapus kategori!');
            return redirect('/admin/categories');
        }
    }
}
