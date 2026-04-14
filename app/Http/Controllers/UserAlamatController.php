<?php

namespace App\Http\Controllers;

use App\Models\UserAlamat;
use App\Models\User;
use Illuminate\Http\Request;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;


class UserAlamatController extends Controller
{

   public function __construct()
    {
        $this->middleware(['auth','role:user']);
    }

public function index()
{
    $alamat = UserAlamat::query()
        ->with([
            'province:id,code,name',
            'city:id,code,name',
            'district:id,code,name',
            'village:id,code,name',
        ])
        ->orderBy('ID')
        ->get();

    return view('user_alamat.index', compact('alamat'));
}


public function create(Request $request)
{
    $provinces = Province::orderBy('name')->get();

    // FLAG DARI CHECKOUT
    $fromCheckout = $request->from === 'checkout';

    return view('user_alamat.create', compact(
        'provinces',
        'fromCheckout'
    ));
}




public function store(Request $request)
{
    if ($request->alamat_utama) {
        UserAlamat::where('user_id', auth()->id())
            ->update(['alamat_utama' => 0]);
    }

    $alamat = UserAlamat::create([
        'user_id'        => auth()->id(),
        'province_code'  => $request->province_code,
        'city_code'      => $request->city_code,
        'district_code'  => $request->district_code,
        'village_code'   => $request->village_code,
        'nama_penerima'  => $request->nama_penerima,
        'no_hp'          => $request->no_hp,
        'alamat_lengkap' => $request->alamat_lengkap,
        'kode_pos'       => $request->kode_pos,
        'latitude'       => $request->latitude  ?: null,
        'longitude'      => $request->longitude ?: null,
        'alamat_utama'   => $request->alamat_utama ?? 0,
    ]);

    if ($request->pesanan_id) {
        session(['selected_alamat_' . $request->pesanan_id => $alamat->ID]);
        return redirect()
            ->route('pembayaran.create', $request->pesanan_id)
            ->with('success', 'Alamat baru berhasil ditambahkan!');
    }

    if (session()->has('buy_now')) {
        return redirect()->route('checkout.process', $alamat->ID);
    }

    return redirect()->route('user-alamat.index')
        ->with('success', 'Alamat berhasil disimpan');
}





    public function edit($id)
    {
        $alamat = UserAlamat::findOrFail($id);
        $provinces = Province::all();
        return view('user_alamat.edit', compact('alamat', 'provinces'));
    }

public function update(Request $request, $id)
{
    $alamat = UserAlamat::findOrFail($id);

    $alamat->update([
        'nama_penerima'  => $request->nama_penerima,
        'no_hp'          => $request->no_hp,
        'alamat_lengkap' => $request->alamat_lengkap,
        'province_code'  => $request->province_code,
        'city_code'      => $request->city_code,
        'district_code'  => $request->district_code,
        'village_code'   => $request->village_code,
        'kode_pos'       => $request->kode_pos,
        'latitude'       => $request->latitude  ?: null,
        'longitude'      => $request->longitude ?: null,
        'alamat_utama'   => $request->alamat_utama ?? 0,
    ]);

    return redirect()->route('user-alamat.index')
        ->with('success', 'Alamat berhasil diperbarui');
}


    public function destroy($id)
    {
        UserAlamat::findOrFail($id)->delete();
        return redirect()->route('user-alamat.index')
                         ->with('success', 'Alamat berhasil dihapus');
    }
}
