<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalonMahasiswa;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function checkout($id)
    {
        $calon = CalonMahasiswa::findOrFail($id);

        if (!$calon->nomor_hp) {
            return redirect()->back()->with('error', 'Nomor HP calon mahasiswa kosong, tidak bisa melakukan pembayaran.');
        }

        if (!$calon->order_id) {
            $calon->order_id = 'ORDER-' . $calon->id . '-' . time();
            $calon->status_pembayaran = 'pending';
            $calon->save();
        }

        return view('pembayaran.checkout', compact('calon'));
    }

    //status pembayaran kalo udh di acc admin
    public function pay($id)
    {
        $calon = CalonMahasiswa::findOrFail($id);
        $calon->status_pembayaran = 'paid';
        $calon->save();

        return redirect()->route('user.dashboard')->with('success', 'Pembayaran berhasil.');
    }

    //upload bukti pembayaean
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $calon = CalonMahasiswa::findOrFail($id);

        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $filename = 'bukti_'.$calon->id.'_'.time().'.'.$file->getClientOriginalExtension();
            $file->storeAs('public/bukti_pembayaran', $filename);

            $calon->bukti_pembayaran = $filename;
            $calon->status_pembayaran = 'pending';
            $calon->save();
        }

        return redirect()->route('user.dashboard')->with('success', 'Bukti pembayaran berhasil dikirim. Tunggu konfirmasi admin.');
    }

    // nampilin bukti pembayaran (admin)
    public function lihatBukti($id)
    {
        $calon = CalonMahasiswa::findOrFail($id);
        return view('admin.bukti_pembayaran', compact('calon'));
    }

    public function userDashboard()
    {
        $user = auth()->user();
        $calon = CalonMahasiswa::where('user_id', $user->id)->first();

        return view('user.dashboard', compact('user', 'calon'));
    }
    
}
