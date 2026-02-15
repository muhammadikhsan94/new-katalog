<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemVariant;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with(['category','variants'])->where('soft_delete',0)->orderBy('name')->get();

        return view('admin.products.index', [
            'items' => $items,
            'countPendingOrders' => OrderController::pendingOrders(),
        ]);
    }

    public function show(string $id)
    {
        $items = Item::with(['category', 'variants'])->where('soft_delete',0)->where('id', $id)->first();
        if(!$items) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->back();
        }
        return view('admin.products.show',
            [
                'id' => $id,
                'items' => $items,
                'countPendingOrders' => OrderController::pendingOrders(),
            ]
        );
    }
    public function detail(string $id)
    {
        $items = DB::SELECT("
            SELECT
                i.*
            FROM
                items AS i
                LEFT JOIN item_orders AS io ON io.item_id = i.id AND io.soft_delete = 0
                LEFT JOIN orders AS o ON o.id = io.order_id AND o.soft_delete = 0 AND o.status = 3
                LEFT JOIN reviews AS r ON r.order_id = o.id AND r.soft_delete = 0
            WHERE
                i.id = '".$id."'
                AND i.soft_delete = 0
        ");
        if(is_null($items)) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect('/');
        } else {
            $items = $items[0];
        }
        $order = \App\Models\ItemOrder::where('soft_delete',0)->where('item_id', $id)->pluck('order_id');
        $reviews = \App\Models\Review::with('user')->whereIn('order_id', $order)->where('soft_delete',0)->orderBy('created_at')->paginate(3);
        $related = Item::where('category_id', $items->category_id)->where('soft_delete',0)->inRandomOrder()->limit(4)->get();
        $variants = ItemVariant::where('item_id', $id)->get();

        return view('details',
            [
                'id' => $id,
                'item' => $items,
                'reviews' => $reviews,
                'related' => $related,
                'variants' => $variants,
            ]
        );
    }

    public function create() {
        $category = \App\Models\Categories::where('soft_delete',0)->orderBy('title')->get();
        return view('admin.products.create',
            [
                'category' => $category,
                'countPendingOrders' => OrderController::pendingOrders(),
            ]
        );
    }

    public function store(Request $request) {
        //store image
        $date = Carbon::now()->format('Ymd_His');
        $image = $request->file('photos');
        if(empty($image)) {
            return redirect('/admin/products');
        }
        $extension = $image->getClientOriginalExtension();
        $newName = "IMG_$date.$extension";
        $image->storePubliclyAs('images/products', $newName, 'public');

        $item = Item::create([
            'name' => $request->name,
            'description' => $request->description,
            'stock' => $request->stock ?? 0,
            'price' => $request->price ?? 0,
            'discount_koperasi' => $request->discount_koperasi,
            'photo' => "/storage/images/products/{$newName}",
            'category_id' => $request->category_id,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'creator_id' => auth()->user()->id
        ]);

        // Simpan variants jika ada
        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['name'])) {
                    ItemVariant::create([
                        'item_id' => $item->id,
                        'name' => $variant['name'],
                        'price' => $variant['price'] ?? 0,
                        'stock' => $variant['stock'] ?? 0,
                    ]);
                }
            }
        }

        session()->flash('success', 'Berhasil menambahkan produk baru!');
        return redirect('/admin/products');
    }

    // delete products
    public function delete(string $id)
	{
        $item = Item::findOrFail($id);
        if(!$item) {
            session()->flash('error', 'Produk tidak ditemukan!');
        } else {
            $item->update(
                [
                    'soft_delete' => 1,
                    'updated_at' => auth()->user()->id
                ]
            );
            session()->flash('success', 'Berhasil menghapus produk!');
        }
		return redirect()->back();
	}

    // edit products
    public function edit(string $id) {
        $item = Item::with('variants')->where('id', $id)->first();
        $category = \App\Models\Categories::where('soft_delete',0)->orderBy('title')->get();

        return view('admin.products.update', [
            'item' => $item,
            'category' => $category,
            'countPendingOrders' => OrderController::pendingOrders(),
        ]);
    }

    // update products
    public function update(Request $request) {
        $oldImage = $request->photo;
        $newImage = $request->file('newPhoto');
        $imgUrl = $oldImage;
        if (!empty($newImage)) {
            $date = Carbon::now()->format('Ymd_His');
            $extension = $newImage->getClientOriginalExtension();
            $newName = "IMG_$date.$extension";
            $newImage->storePubliclyAs('images/products', $newName, 'public');
            $imgUrl = "/storage/images/products/{$newName}";
        }
        DB::table('items')->where('id', $request->id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'stock' => $request->stock ?? 0,
            'category_id' => $request->category_id,
            'price' => $request->price ?? 0,
            'discount_koperasi' => $request->discount_koperasi,
            'photo' => $imgUrl,
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'creator_id' => auth()->user()->id
        ]);

        // Sync variants
        $existingIds = [];
        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['name'])) {
                    if (!empty($variant['id'])) {
                        // Update existing variant
                        ItemVariant::where('id', $variant['id'])->update([
                            'name' => $variant['name'],
                            'price' => $variant['price'] ?? 0,
                            'stock' => $variant['stock'] ?? 0,
                        ]);
                        $existingIds[] = $variant['id'];
                    } else {
                        // Create new variant
                        $newVariant = ItemVariant::create([
                            'item_id' => $request->id,
                            'name' => $variant['name'],
                            'price' => $variant['price'] ?? 0,
                            'stock' => $variant['stock'] ?? 0,
                        ]);
                        $existingIds[] = $newVariant->id;
                    }
                }
            }
        }
        // Hapus variant yang tidak ada di form
        ItemVariant::where('item_id', $request->id)->whereNotIn('id', $existingIds)->delete();

        session()->flash('success', 'Berhasil mengubah produk!');
        return redirect('/admin/products');
    }
}
