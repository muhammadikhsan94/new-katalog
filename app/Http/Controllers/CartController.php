<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\ItemVariant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index() {
        $carts = Cart::with(['Item', 'User', 'variant'])->where('user_id', Auth::user()->id)->get();
        $subtotal = 0;
        foreach ($carts as $cart) {
            $price = $cart->variant ? $cart->variant->price : $cart->item->price;
            $subtotal += $price * $cart->quantity;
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

        // Cek stok berdasarkan variant atau item
        if ($request->item_variant_id) {
            $variant = ItemVariant::findOrFail($request->item_variant_id);
            if ($variant->stock < $request->quantity) {
                session()->flash('error', 'Produk "'.$product->name.' ('.$variant->name.')" hanya tersedia '.$variant->stock.' pcs');
                return redirect("/products/show/$request->item_id");
            }
        } else {
            if ($product->stock < $request->quantity) {
                session()->flash('error', 'Produk "'.$product->name.'" hanya tersedia '.$product->stock.' pcs');
                return redirect("/products/show/$request->item_id");
            }
        }

        // Cek apakah item+variant sudah ada di cart
        $query = DB::table('carts')
            ->where('user_id', Auth::user()->id)
            ->where('item_id', $request->item_id);

        if ($request->item_variant_id) {
            $query->where('item_variant_id', $request->item_variant_id);
        } else {
            $query->whereNull('item_variant_id');
        }

        $itemExist = $query->get();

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
            'item_variant_id' => $request->item_variant_id ?: null,
            'quantity' => $request->quantity,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        session()->flash('success', 'Produk berhasil ditambahkan ke keranjang!');
        return redirect("/cart");
    }
    public function updateCart(Request $request) {
        $product = \App\Models\Item::findOrFail($request->item_id);

        // Cek stok berdasarkan variant atau item
        if ($request->item_variant_id) {
            $variant = ItemVariant::findOrFail($request->item_variant_id);
            if ($variant->stock < $request->quantity) {
                session()->flash('error', 'Produk "'.$product->name.' ('.$variant->name.')" hanya tersedia '.$variant->stock.' pcs');
                return redirect("/cart");
            }
        } else {
            if ($product->stock < $request->quantity) {
                session()->flash('error', 'Produk "'.$product->name.'" hanya tersedia '.$product->stock.' pcs');
                return redirect("/cart");
            }
        }

        $item = DB::table('carts')
            ->where('user_id', Auth::user()->id)
            ->where('id', $request->cart_id)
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
        DB::table('carts')
            ->where('user_id', Auth::user()->id)
            ->where('id', $request->cart_id)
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

            // Tentukan harga dan stok berdasarkan variant
            if ($item->item_variant_id) {
                $variant = ItemVariant::findOrFail($item->item_variant_id);
                $harga = $variant->price;
                $stok = $variant->stock;
            } else {
                $harga = $product->price;
                $stok = $product->stock;
            }

            if($stok < $item->quantity) {
                session()->flash('error', 'Oops! Produk "'.$product->name.'" hanya tersedia '.$stok.' pcs');
                return redirect("/cart");
            }

            $subtotal += ($item->quantity * $harga);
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

            // Tentukan harga dan ukuran berdasarkan variant
            if ($item->item_variant_id) {
                $variant = ItemVariant::findOrFail($item->item_variant_id);
                $harga = $variant->price;
                $ukuran = $variant->name;
            } else {
                $harga = $product->price;
                $ukuran = null;
            }

            \App\Models\ItemOrder::create([
                'order_id' => $order->id,
                'item_id' => $item->item_id,
                'quantity' => $item->quantity,
                'harga' => $harga,
                'ukuran' => $ukuran,
                'soft_delete' => 0,
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]);

            \App\Models\Cart::where('id', $item->id)->delete();
        }

        session()->flash('success', 'Pesanan berhasil dibuat!');
        return redirect("/orders");
    }
}
