<?php

namespace App\Http\Controllers;

use App\Models\MadrasahSetting;
use App\Models\SiswaRaport;
use Illuminate\Http\Request;

class RaportController extends Controller
{
    public function index()
    {
        $setting = MadrasahSetting::firstOrFail();
        $allSiswas = SiswaRaport::orderBy('no_urut')->get();

        $totalSiswa = $allSiswas->count();
        $sudahKumpul = $allSiswas->where('status_pengumpulan', 'Sudah Dikumpulkan')->count();
        $belumKumpul = $allSiswas->where('status_pengumpulan', 'Belum Dikumpulkan')->count();

        $tagihanPerSiswa = $setting->nominal_tagihan;
        $totalTagihan = $totalSiswa * $tagihanPerSiswa;
        $totalDibayar = $allSiswas->sum('jumlah_dibayar');
        $totalKurang = $allSiswas->sum(fn ($s) => max(0, $tagihanPerSiswa - $s->jumlah_dibayar));
        $totalLebih = $allSiswas->sum(fn ($s) => max(0, $s->jumlah_dibayar - $tagihanPerSiswa));

        $countLunas = $allSiswas->filter(fn ($s) => $s->jumlah_dibayar === $tagihanPerSiswa)->count();
        $countLebih = $allSiswas->filter(fn ($s) => $s->jumlah_dibayar > $tagihanPerSiswa)->count();
        $countKurang = $allSiswas->filter(fn ($s) => $s->jumlah_dibayar < $tagihanPerSiswa)->count();

        return view('raport.dashboard', compact(
            'setting', 'allSiswas', 'totalSiswa', 'sudahKumpul', 'belumKumpul',
            'totalTagihan', 'totalDibayar', 'totalKurang', 'totalLebih',
            'countLunas', 'countLebih', 'countKurang'
        ));
    }

    public function siswa(Request $request)
    {
        $setting = MadrasahSetting::firstOrFail();
        $query = SiswaRaport::orderBy('no_urut');

        if ($request->filled('q')) {
            $query->where('nama_siswa', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('status')) {
            $siswas = $query->get()->filter(fn ($s) => strtolower($s->status_pembayaran) === strtolower($request->status));
        } else {
            $siswas = $query->get();
        }

        return view('raport.siswa', compact('setting', 'siswas'));
    }

    public function storeSiswa(Request $request)
    {
        $data = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'status_pengumpulan' => 'required|in:Sudah Dikumpulkan,Belum Dikumpulkan',
            'tanggal_kumpul' => 'nullable|date',
            'jumlah_dibayar' => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $data['no_urut'] = (SiswaRaport::max('no_urut') ?? 0) + 1;
        $data['nama_siswa'] = strtoupper($data['nama_siswa']);

        SiswaRaport::create($data);

        return redirect()->route('raport.siswa')->with('success', 'Data siswa baru berhasil ditambahkan.');
    }

    public function updateSiswa(Request $request, SiswaRaport $siswa)
    {
        $data = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'status_pengumpulan' => 'required|in:Sudah Dikumpulkan,Belum Dikumpulkan',
            'tanggal_kumpul' => 'nullable|date',
            'jumlah_dibayar' => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $data['nama_siswa'] = strtoupper($data['nama_siswa']);
        $siswa->update($data);

        return back()->with('success', 'Data pembayaran ' . $siswa->nama_siswa . ' berhasil diperbarui.');
    }

    public function destroySiswa(SiswaRaport $siswa)
    {
        $nama = $siswa->nama_siswa;
        $siswa->delete();

        return back()->with('success', 'Data siswa ' . $nama . ' berhasil dihapus.');
    }

    public function pengaturan()
    {
        $setting = MadrasahSetting::firstOrFail();
        return view('raport.pengaturan', compact('setting'));
    }

    public function updateSetting(Request $request)
    {
        $setting = MadrasahSetting::firstOrFail();

        $data = $request->validate([
            'kementerian' => 'required|string|max:255',
            'nama_madrasah' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'kota_tanggal' => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
            'semester' => 'required|string|max:100',
            'tahun_pelajaran' => 'required|string|max:100',
            'wali_kelas' => 'required|string|max:255',
            'nominal_tagihan' => 'required|integer|min:0',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'logo_madrasah_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['logo_path'] = 'images/' . $filename;
        }

        unset($data['logo']);
        $setting->update($data);

        return redirect()->route('raport.pengaturan')->with('success', 'Pengaturan identitas & alamat madrasah berhasil diperbarui dan otomatis tersinkron ke Nota.');
    }

    public function cetakNota(Request $request, ?SiswaRaport $siswa = null)
    {
        $setting = MadrasahSetting::firstOrFail();
        $allSiswas = SiswaRaport::orderBy('no_urut')->get();

        if (!$siswa && $request->filled('siswa_id')) {
            $siswa = SiswaRaport::find($request->siswa_id);
        }

        if (!$siswa) {
            $siswa = $allSiswas->where('jumlah_dibayar', '>', 0)->first() ?? $allSiswas->firstOrFail();
        }

        return view('raport.nota', compact('setting', 'siswa', 'allSiswas'));
    }
}
