<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->input('username');

        return redirect()->route('dashboard', ['username' => $username]);
    }

    public function dashboard(Request $request)
    {
        $username = $request->query('username', 'Pengguna');

        $totalPemasukan = 2500000;
        $totalPengeluaran = 1750000;
        $saldo = $totalPemasukan - $totalPengeluaran;
        $jumlahTransaksi = 5;

        $transaksiTerbaru = [
            ['tanggal' => '2025-10-15', 'keterangan' => 'Beli Groceries', 'jenis' => 'Pengeluaran', 'jumlah' => 250000],
            ['tanggal' => '2025-10-14', 'keterangan' => 'Bonus Lembur', 'jenis' => 'Pemasukan', 'jumlah' => 500000],
            ['tanggal' => '2025-10-13', 'keterangan' => 'Bayar Internet', 'jenis' => 'Pengeluaran', 'jumlah' => 150000],
        ];

        return view('dashboard', compact(
            'username', 'totalPemasukan', 'totalPengeluaran', 'saldo', 'jumlahTransaksi', 'transaksiTerbaru'
        ));
    }

    public function pengelolaan()
    {
        $transaksi = [
            ['tanggal' => '2025-10-01', 'keterangan' => 'Gaji Bulanan', 'jenis' => 'Pemasukan', 'jumlah' => 5000000],
            ['tanggal' => '2025-10-02', 'keterangan' => 'Beli Makan Siang', 'jenis' => 'Pengeluaran', 'jumlah' => 50000],
            ['tanggal' => '2025-10-03', 'keterangan' => 'Bayar Listrik', 'jenis' => 'Pengeluaran', 'jumlah' => 300000],
            ['tanggal' => '2025-10-05', 'keterangan' => 'Bonus Project', 'jenis' => 'Pemasukan', 'jumlah' => 1500000],
        ];

        return view('pengelolaan', compact('transaksi'));
    }

    public function profile(Request $request)
    {
        $username = $request->query('username', 'Pengguna');
        $email = strtolower($username) . '@example.com';
        $tanggalBergabung = '2024-05-10';

        return view('profile', compact('username', 'email', 'tanggalBergabung'));
    }
}
