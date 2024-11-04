<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->where('soft_delete',0)->orderBy('name')->get();

        return view('admin.products.index', [
            'items' => $items,
            'countPendingOrders' => OrderController::pendingOrders(),
        ]);
    }

    public function show(string $id)
    {
        $items = Item::get();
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
        $items = Item::with('category','order.reviews')->where('id', $id)->where('soft_delete',0)->orderBy('name')->first();
        $order = \App\Models\Order::where('soft_delete',0)->where('item_id', $id)->pluck('id');
        $reviews = \App\Models\Review::with('user')->whereIn('order_id', $order)->where('soft_delete',0)->orderBy('created_at')->paginate(3);
        $related = Item::where('category_id', $items->category_id)->where('soft_delete',0)->inRandomOrder()->limit(4)->get();

        return view('details',
            [
                'id' => $id,
                'item' => $items,
                'reviews' => $reviews,
                'related' => $related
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
            'stock' => $request->stock,
            'price' => $request->price,
            'photo' => "/storage/images/products/{$newName}",
            'category_id' => $request->category_id,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'creator_id' => auth()->user()->id
        ]);

        session()->flash('success', 'Berhasil menambahkan produk baru!');
        return redirect('/admin/products');
    }

    // delete products
    public function delete(string $id)
	{
        $item = DB::table('items')->where('id', $id);
        $item->delete();
		return redirect('/admin/products/page/1');
	}

    // edit products
    public function edit(string $id) {
        $item = DB::table('items')->where('id', $id)->first();
        $category = \App\Models\Categories::where('soft_delete',0)->orderBy('title')->get();

        return view('admin.products.update', [
            'item' => $item,
            'category' => $category,
            'countPendingOrders' => OrderController::pendingOrders(),
        ]);
    }

    // update products
    public function update(Request $request) {

        $oldImage = $request->file('photo');
        $newImage = $request->file('newPhoto');
        $imgUrl = $oldImage;
        if ($newImage != NULL) {
            $date = Carbon::now()->format('Ymd_His');
            $extension = $newImage->getClientOriginalExtension();
            $newName = "IMG_$date.$extension";
            $newImage->storePubliclyAs('images/products', $newName, 'public');
            $imgUrl = "/storage/images/products/{$newName}";
        }
        DB::table('items')->where('id', $request->id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'photo' => $imgUrl,
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'creator_id' => auth()->user()->id
        ]);

        session()->flash('success', 'Berhasil mengubah produk!');
        return redirect('/admin/products');
    }
}
