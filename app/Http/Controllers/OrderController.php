<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public static function pendingOrders() {
        $pendingOrders = DB::table('orders')->where('status', 'pending')->get();
        return count($pendingOrders);
    }

    public function index()
    {
        // mengambil data dari table orders
        $orders = Order::with(['User'])->where('soft_delete',0)->orderBy('status','ASC')->orderBy('updated_at','DESC')->get();
        $pendingOrders = DB::table('orders')->where('status', 'pending')->get();
        return view('admin.orders.index', [
            'orders' => $orders,
            'countPendingOrders' => OrderController::pendingOrders(),
            'pendingOrders' => $pendingOrders
        ]);
    }
    public function userShow()
    {
        // mengambil data dari table orders
        $orders = Order::with(['User'])
            ->where('user_id', Auth::user()->id)
            ->orderBy('updated_at', 'desc')->paginate(10);

        $pendingOrders = DB::table('orders')->where('status', 'pending')->get();
        return view('user.orders.index', [
            'orders' => $orders,
            'pendingOrders' => $pendingOrders
        ]);
    }

    public function orderShow(string $id)
    {
        $orders = Order::with(['User'])
            ->where('id', $id)
            ->where('soft_delete', 0)
            ->first();

        if(!$orders) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->back();
        }

        // tampilkan data item yang dipesan berdasarkan ukuran
        $items = \App\Models\ItemOrder::with('item.variants')
            ->where('order_id', $orders->id)
            ->orderBy('id')
            ->get();

        $totals = 0;
        foreach($items AS $item) {
            $totals += ($item->harga * $item->quantity);
        }
        $review = \App\Models\Review::with('item')->where('order_id', $id)->where('soft_delete',0)->get();

        return view(auth()->user()->role == 'customer' ? 'user.orders.show' : 'admin.orders.show', [
            'orders' => $orders,
            'review' => $review,
            'items' => $items,
            'totals' => $totals
        ]);
    }

    public function changeStatus(string $id, string $status) {
        $orders = Order::findOrFail($id);

        if(auth()->user()->role == 'customer') {
            if(!in_array($status, ['failed','payment'])) {
                session()->flash('error', 'Anda tidak diizinkan mengakses halaman ini!');
                return redirect()->back();
            }

            if($status == 'failed') {
                Order::where('id', $id)->where('user_id', auth()->user()->id)->update([
                    'status' => 9,
                    'updater_id' => auth()->user()->id,
                    'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                ]);
            } else {
                Order::where('id', $id)->where('user_id', auth()->user()->id)->update([
                    'updater_id' => auth()->user()->id,
                    'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                ]);
            }
        } else {
            if($status == 'verif') {
                $items = \App\Models\ItemOrder::where('order_id', $id)->where('soft_delete', 0)->get();

                if($items->count() == 0) {
                    session()->flash('error', 'TIdak Ada Item Yang Ditransaksikan!');
                    return redirect()->back();
                }

                foreach($items AS $item) {
                    $product = \App\Models\Item::findOrFail($item->item_id);
                    $variant = \App\Models\ItemVariant::where('item_id', $item->item_id)->where('name', $item->ukuran)->first();

                    if($variant->stock < $item->quantity) {
                        session()->flash('error', 'Terdapat Item Yang Out Of Stock!');
                        return redirect()->back();
                    }
                }

                foreach($items AS $item) {
                    $product = \App\Models\Item::findOrFail($item->item_id);
                    $product->sold += $item->quantity;
                    $product->save();

                    $variant = \App\Models\ItemVariant::where('item_id', $item->item_id)->where('name', $item->ukuran)->first();
                    $variant->stock -= $item->quantity;
                    $variant->save();
                }

                if($orders->pembayaran == 'cash') {
                    $status = 'payment';
                }
            }

            DB::table('orders')->where('id', $id)->update([
                'status' => $status == 'failed' ? 9 : ($status == 'verif' ? 1 : ($status == 'payment' ? 2 : ($status == 'shipping' ? 3 : 4))),
                'updater_id' => auth()->user()->id,
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]);
        }

        session()->flash('success', 'Status Pesanan Berhasil Diperbaharui!');
        return redirect()->back();
    }

    public function outOfStock(string $id)
    {
        $item = \App\Models\ItemOrder::findOrFail($id);
        if(!$item) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->back();
        }
        $item->soft_delete = 1;
        $item->save();

        session()->flash('success', 'Data Berhasil Diperbaharui!');
        return redirect()->back();
    }

    public function paymentOrder(Request $request, string $id)
    {
        //store image
        $date = Carbon::now()->format('Ymd_His');
        $image = $request->file('payment_photo');
        if(empty($image)) {
            session()->flash('error', 'Bukti transfer tidak ditemukan!');
            return redirect()->back();
        }
        $extension = $image->getClientOriginalExtension();
        $newName = "IMG_$date.$extension";
        $image->storePubliclyAs('images/payment', $newName, 'public');
        $imgUrl = "/storage/images/payment/{$newName}";

        $orders = Order::findOrFail($id);
        if(!$orders) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->back();
        }
        $orders->payment_date = now();
        $orders->payment_photo = $imgUrl;
        $orders->save();

        session()->flash('success', 'Data Berhasil Diperbaharui!');
        return redirect()->back();
    }
}
