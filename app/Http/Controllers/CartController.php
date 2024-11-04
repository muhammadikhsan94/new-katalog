<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index() {
        $carts = Cart::with(['Item', 'User'])->where('user_id', Auth::user()->id)
        ->get();
        // $carts = DB::table('carts')
        //     ->where('user_id', Auth::user()->id)
        //     ->get();
        $subtotal = 0;
        foreach ($carts as $cart) {
            $subtotal += $cart->item->price * $cart->quantity;
        }
        return view('user.cart.index', [
            'carts' => $carts,
            'subtotal' => $subtotal,
        ]);
    }
    public function addToCart(Request $request) {
        $product = \App\Models\Item::findOrFail($request->item_id);

        if($product->stock < $request->quantity) {
            session()->flash('error', 'Produk "'.$product->name.'" hanya tersedia '.$product->stock.' pcs');
            return redirect("/products/show/$request->item_id");
        }

        $itemExist = DB::table('carts')
            ->where('user_id', Auth::user()->id)
            ->where('item_id', $request->item_id)
            ->get();
            // var_dump(sizeof($itemExist));
            // exit;
        if (sizeof($itemExist)) {
            $count = $itemExist[0]->quantity + (int)$request->quantity;
            DB::table('carts')->where('id', $itemExist[0]->id)->update([
                'quantity' => $count,
            ]);
            session()->flash('success', 'Produk berhasil ditambahkan ke keranjang!');
            return redirect("/cart");
        }
        DB::table('carts')->insert([
            'id' => $request->id,
            'user_id' => $request->user_id,
            'item_id' => $request->item_id,
            'quantity' => $request->quantity,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        session()->flash('success', 'Produk berhasil ditambahkan ke keranjang!');
        return redirect("/cart");
    }
    public function updateCart(Request $request) {
        $product = \App\Models\Item::findOrFail($request->item_id);

        if($product->stock < $request->quantity) {
            session()->flash('error', 'Produk "'.$product->name.'" hanya tersedia '.$product->stock.' pcs');
            return redirect("/cart");
        }

        $item = DB::table('carts')
            ->where('user_id', Auth::user()->id)
            ->where('item_id', $request->item_id)
            ->get();

        $count = (int)$request->quantity;

        if(!isset($request->minus) && !isset($request->plus)) {
            $count += 1;
        }

        if (sizeof($item)) {
            DB::table('carts')->where('id', $item[0]->id)->update([
                'quantity' => $count,
            ]);
            return redirect("/cart");
        }

        return redirect("/cart");
    }
    public function deleteCart(Request $request) {
        $item = DB::table('carts')
            ->where('user_id', Auth::user()->id)
            ->where('item_id', $request->item_id)
            ->delete();

        return redirect("/cart");
    }

    public function checkout() {
        $items = DB::table('carts')
            ->where('user_id', Auth::user()->id)
            ->get();

        foreach ($items as $item) {
            $product = \App\Models\Item::findOrFail($item->item_id);

            if($product->stock < $item->quantity) {
                session()->flash('error', 'Oops! Produk "'.$product->name.'" hanya tersedia '.$product->stock.' pcs');
                return redirect("/cart");
            }
        }

        foreach($items AS $item) {
            DB::table('orders')->insert([
                'item_id' => $item->item_id,
                'user_id' => $item->user_id,
                'quantity' => $item->quantity,
                'status' => 'pending',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]);
            $product = \App\Models\Item::findOrFail($item->item_id);
            DB::table('items')->where('id', $item->item_id)->update([
                'sold' => $product->sold + $item->quantity,
                'stock' => $product->stock - $item->quantity
            ]);
            DB::table('carts')->where('id', $item->id)->delete();
        }

        session()->flash('success', 'Produk berhasil ditambahkan ke keranjang!');
        return redirect("/orders");
    }
}
