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
        $carts = Cart::with(['Item', 'User'])->where('user_id', Auth::user()->id)->get();
        // $carts = DB::table('carts')
        //     ->where('user_id', Auth::user()->id)
        //     ->get();
        $subtotal = 0;
        foreach ($carts as $cart) {
            $subtotal += $cart->item->price * $cart->quantity;
        }
        $payment = \App\Models\Payment::where('soft_delete',0)->orderBy('id')->get();
        return view('user.cart.index', [
            'carts' => $carts,
            'payment' => $payment,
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

    public function checkout(Request $request) {
        $items = DB::table('carts')
            ->where('user_id', Auth::user()->id)
            ->get();

        $subtotal = 0;
        $discount = 0;
        $total = 0;
        $tahun = date('Y');

        foreach ($items as $item) {
            $product = \App\Models\Item::findOrFail($item->item_id);

            if($product->stock < $item->quantity) {
                session()->flash('error', 'Oops! Produk "'.$product->name.'" hanya tersedia '.$product->stock.' pcs');
                return redirect("/cart");
            }

            $subtotal += ($item->quantity * $product->price);
            $discount += auth()->user()->a_koperasi == 1 ? ($item->quantity * $product->discount_koperasi) : 0;
        }

        if($request->bank) {
            $bank = \App\Models\Payment::findOrFail($request->bank);
        }

        $getYear = \App\Models\Order::whereYear('created_at', $tahun)->count();

        $order = \App\Models\Order::create([
            'invoice' => 'INV-'.$tahun.sprintf("%04d", ($getYear+1)),
            'user_id' => $item->user_id,
            'status' => 0,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => ($subtotal - $discount),
            'pengiriman' => $request->pengiriman,
            'pembayaran' => $request->pembayaran == 'transfer' ? 'transfer ('.$bank->bank.' - '.$bank->no_rekening.')' : $request->pembayaran,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        foreach($items AS $item) {
            $product = \App\Models\Item::findOrFail($item->item_id);
            \App\Models\ItemOrder::create([
                'order_id' => $order->id,
                'item_id' => $item->item_id,
                'quantity' => $item->quantity,
                'harga' => $product->price,
                'soft_delete' => 0,
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]);

            \App\Models\Cart::where('id', $item->id)->delete();
        }

        session()->flash('success', 'Produk berhasil ditambahkan ke keranjang!');
        return redirect("/orders");
    }
}
