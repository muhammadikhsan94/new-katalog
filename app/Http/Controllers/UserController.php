<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        // mengambil data dari table users
        $users = DB::table('users')->where('soft_delete',0)->orderByDesc('updated_at')->get();

        // mengirim data dari table users ke view index
        return view('admin.users.index', [
            'users' => $users,
            'countPendingOrders' => OrderController::pendingOrders(),
        ]);
    }

    public function create()
    {
        $unit = Unit::where('soft_delete',0)->orderBy('id')->get();
        return view('admin.users.create',
            [
                'unit' => $unit,
                'countPendingOrders' => OrderController::pendingOrders(),
            ]
        );
    }

    public function store(Request $request) {
        $usernameExist = DB::table('users')->where('username', $request->username)->first();
        $emailExist = DB::table('users')->where('email', $request->email)->first();
        if ($usernameExist) {
            session()->flash('error', 'Username telah digunakan, gunakan username lain!');
            return redirect('/admin/users');
        }
        if ($emailExist) {
            session()->flash('error', 'Email telah digunakan, gunakan email lain!');
            return redirect('/admin/users');
        }

        if(!is_null($request->photo)) {
            $image = $request->photo;
            $namaFile = $image->getClientOriginalName();
            $image->storePubliclyAs('images', $namaFile, 'public');
        }

        if($request->password == $request->confirm_password){
            User::create([
                'photo' => $request->photo ? '/storage/images/'.$namaFile : null,
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'address' => '-',
                'password' => \Hash::make($request->password),
                'role' => $request->role,
                'id_unit' => $request->id_unit,
                'a_koperasi' => is_null($request->id_unit) ? 0 : 1
            ]);
            session()->flash('success', 'Berhasil Membuat Akun!');
            return redirect('/admin/users');
        } else{
            session()->flash('error', 'Konfirmasi password anda berbeda!');
            return redirect('/admin/users');
        }
    }


    public function show(string $id)
    {
        $user = User::with('unit')->where('soft_delete',0)->where('id', $id)->first();
        if(!$user) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->back();
        }
        return view('admin.users.show',
            [
                'user' => $user,
                'countPendingOrders' => OrderController::pendingOrders(),
            ]
        );
    }

    // edit products
    public function edit(string $id) {
        $user = DB::table('users')->where('soft_delete',0)->where('id', $id)->first();
        if(!$user) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->back();
        }
        $unit = Unit::where('soft_delete',0)->orderBy('id')->get();

        return view('admin.users.update', [
            'user' => $user,
            'unit' => $unit,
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
            $newImage->storePubliclyAs('images/users', $newName, 'public');
            $imgUrl = "/storage/images/users/{$newName}";
        }

        if ($request->new_password || $request->confirm_new_password ) {
            if($request->new_password == $request->confirm_new_password){
                DB::table('users')->where('id', $request->id)->update([
                        'name' => $request->name,
                        'photo' => $imgUrl,
                        'email' => $request->email,
                        'address' => $request->address,
                        'password' => \Hash::make($request->new_password),
                        'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                    ]);
                    return redirect('/admin/users');
                } else{
                return redirect("/admin/users/edit/$request->id");
            }
        } else {
            DB::table('users')->where('id', $request->id)->update([
                'name' => $request->name,
                'photo' => $imgUrl,
                'id_unit' => $request->id_unit,
                'email' => $request->email,
                'address' => $request->address,
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]);
            return redirect('/admin/users');
        }
    }

    public function delete(string $id)
	{
		$item = User::where('soft_delete',0)->where('id', $id)->first();
        if(!$item) {
            session()->flash('error', 'Data tidak ditemukan!');
            return redirect()->back();
        }
        $item->soft_delete = 1;
        $item->save();

        session()->flash('success', 'Berhasil menghapus akun!');
        return redirect('/admin/users');
	}

    // user setting

    public function userSetting()
    {
        $unit = Unit::where('soft_delete',0)->orderBy('id')->get();
        return view('user.setting.index', [
            'unit' => $unit,
            'user' => Auth::user(),
        ]);
    }

    public function userUpdate(Request $request) {
        $oldImage = $request->oldPhoto;
        $newImage = $request->file('newPhoto');
        $imgUrl = $oldImage;

        if (!empty($newImage)) {
            $date = Carbon::now()->format('Ymd_His');

            $extension = $newImage->getClientOriginalExtension();
            $newName = "IMG_$date.$extension";
            $newImage->storePubliclyAs('images/users', $newName, 'public');
            $imgUrl = "/storage/images/users/{$newName}";
        }

        if ($request->new_password || $request->confirm_new_password ) {
            if($request->new_password == $request->confirm_new_password){
                DB::table('users')->where('id', $request->id)->update([
                        'name' => $request->name,
                        'photo' => $imgUrl,
                        'email' => $request->email,
                        'address' => $request->address,
                        'password' => \Hash::make($request->new_password),
                        'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                    ]);
                    return redirect('/profile');
                } else{
                return redirect("/edit/$request->id");
            }
        } else {
            DB::table('users')->where('id', $request->id)->update([
                'name' => $request->name,
                'photo' => $imgUrl,
                'email' => $request->email,
                'address' => $request->address,
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]);
            return redirect('/profile');
        }
    }

    public function userProfile() {
        // mengambil data dari table orders
        $orders = Order::with(['Item', 'User'])
        ->where('user_id', Auth::user()->id)->paginate(12);
        $pendingOrders = DB::table('orders')->where('status', 'pending')->get();
        return view('user.profile.index', [
            'orders' => $orders,
            'pendingOrders' => $pendingOrders
        ]);
    }
}
