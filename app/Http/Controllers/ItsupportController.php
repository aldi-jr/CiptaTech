<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItsupportController extends Controller
{
    // Halaman Dashboard IT Support
    public function index()
    {
        $struktur = [
            ['id' => 1, 'nama' => 'Kepala IT', 'jabatan' => 'Manager IT'],
            ['id' => 2, 'nama' => 'Wakil IT', 'jabatan' => 'Assistant Manager'],
            ['id' => 3, 'nama' => 'Tim Jaringan', 'jabatan' => 'Network Engineer'],
            ['id' => 4, 'nama' => 'Tim Hardware', 'jabatan' => 'Technician'],
            ['id' => 5, 'nama' => 'Tim Software', 'jabatan' => 'Programmer'],
        ];

        $tugas = [
            ['id' => 1, 'nama' => 'Mengatur jaringan komputer'],
            ['id' => 2, 'nama' => 'Memperbaiki komputer / laptop'],
            ['id' => 3, 'nama' => 'Instalasi software dan sistem'],
            ['id' => 4, 'nama' => 'Maintenance server dan database'],
            ['id' => 5, 'nama' => 'Monitoring keamanan jaringan'],
        ];

        return view('it_support.index', compact('struktur', 'tugas'));
    }


    // ============================
    // HALAMAN TUGAS (YANG KAMU MINTA)
    // ============================
    public function tugas()
    {
        return view('it_support.tugas');
    }


    // ============================
    // HALAMAN DAILY
    // ============================
    public function daily()
    {
        $dailyReports = [
            [
                'no' => 1,
                'date' => '06 - November',
                'start' => '08.00',
                'end' => '10.00',
                'name' => 'Mita',
                'description' => '',
                'dokumentasi' => '',
                'komentar' => '',
                'aksi' => 'YES',
            ],
            [
                'no' => 2,
                'date' => '06 - November',
                'start' => '08.00',
                'end' => '10.00',
                'name' => 'Muti',
                'description' => '',
                'dokumentasi' => '',
                'komentar' => '',
                'aksi' => 'NO',
            ],
        ];

        return view('it_support.daily', compact('dailyReports'));
    }


    // ============================
    // CRUD ANGGOTA IT SUPPORT
    // ============================

    public function showAnggota()
    {
        $struktur = [
            ['id' => 1, 'nama' => 'Kepala IT', 'jabatan' => 'Manager IT'],
            ['id' => 2, 'nama' => 'Wakil IT', 'jabatan' => 'Assistant Manager'],
            ['id' => 3, 'nama' => 'Tim Jaringan', 'jabatan' => 'Network Engineer'],
            ['id' => 4, 'nama' => 'Tim Hardware', 'jabatan' => 'Technician'],
            ['id' => 5, 'nama' => 'Tim Software', 'jabatan' => 'Programmer'],
        ];

        return view('it_support.anggota', compact('struktur'));
    }


    public function tambahAnggota()
    {
        return view('it_support.tambah');
    }


    public function simpanAnggota(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kelas' => 'required',
            'divisi' => 'required',
            'no_telp' => 'required'
        ]);

        return redirect()->route('anggota')->with('success', 'Anggota baru berhasil ditambahkan!');
    }


    public function hapusAnggota($id)
    {
        return redirect()->back()->with('success', 'Anggota berhasil dihapus!');
    }


    public function editAnggota($id)
    {
        $data = [
            'id' => $id,
            'nama' => 'Contoh Nama',
            'jabatan' => 'Contoh Jabatan'
        ];

        return view('it_support.edit_anggota', compact('data'));
    }


    public function updateAnggota(Request $request, $id)
    {
        return redirect()->route('anggota')->with('success', 'Data anggota berhasil diperbarui!');
    }


    // ============================
    // UPDATE STATUS TUGAS (CHECKLIST)
    // ============================
    public function updateTugas(Request $request)
    {
        return response()->json([
            'status' => true,
            'pesan' => 'Tugas berhasil diperbarui!'
        ]);
    }

    // ============================
    // HALAMAN 5S
    public function fiveS()
{
    return view('it_support.5s');
}

}
