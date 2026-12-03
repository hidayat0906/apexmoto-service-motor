<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Kendaraan;
use App\Models\DaftarService;
use App\Models\DataService;
use App\Models\Pembayaran;

class ServiceMotorController extends Controller
{
    public function index()
    {
        return view('service_motor', [
            'pelanggans' => Pelanggan::all(),
            'kendaraans' => Kendaraan::all(),
            'daftar_services' => DaftarService::with(['pelanggan', 'kendaraan'])->get(),
            'data_services' => DataService::with('daftarService')->get(),
            'pembayarans' => Pembayaran::with('daftarService')->get(),
        ]);
    }

    public function storePelanggan(Request $request)
    {
        Pelanggan::create($request->all());
        return back()->with('success', 'Data Pelanggan berhasil disimpan!');
    }

    public function storeKendaraan(Request $request)
    {
        Kendaraan::create($request->all());
        return back()->with('success', 'Data Kendaraan berhasil disimpan!');
    }

    public function storeDaftarService(Request $request)
    {
        DaftarService::create($request->all());
        return back()->with('success', 'Daftar Service berhasil disimpan!');
    }

    public function storeDataService(Request $request)
    {
        DataService::create($request->all());
        return back()->with('success', 'Data Service berhasil disimpan!');
    }

    public function storePembayaran(Request $request)
    {
        Pembayaran::create($request->all());
        return back()->with('success', 'Pembayaran Service berhasil disimpan!');
    }

    // ==================== DETAIL (SHOW) ====================
    private function tampil(string $judul, string $tab, array $rows, array $relasi = [])
    {
        return view('detail', [
            'judul'  => $judul,
            'tab'    => $tab,
            'rows'   => $rows,
            'relasi' => $relasi,
        ]);
    }

    private function rupiah($angka): string
    {
        return 'Rp ' . number_format((int) $angka, 0, ',', '.');
    }

    public function showPelanggan($id)
    {
        $p = Pelanggan::with('daftarServices')->findOrFail($id);

        return $this->tampil('Detail Pelanggan', 'nav-pelanggan', [
            'ID Pelanggan' => $p->id_pelanggan,
            'Nama Lengkap' => $p->nama_lengkap,
            'No HP'        => $p->no_hp,
            'Alamat'       => $p->alamat,
            'Pekerjaan'    => $p->pekerjaan,
        ], [[
            'judul'  => 'Riwayat Service Pelanggan',
            'header' => ['ID Servis', 'No Plat', 'Keluhan', 'Tanggal'],
            'baris'  => $p->daftarServices->map(fn ($d) => [
                $d->id_servis, $d->no_plat, $d->keluhan, $d->tanggal_servis,
            ])->all(),
        ]]);
    }

    public function showKendaraan($noPlat)
    {
        $k = Kendaraan::with('daftarServices')->findOrFail($noPlat);

        return $this->tampil('Detail Kendaraan', 'nav-kendaraan', [
            'No Plat Kendaraan' => $k->no_plat,
            'Jenis Kendaraan'   => $k->jenis_kendaraan,
            'No STNK'           => $k->no_stnk,
            'Tahun Pembuatan'   => $k->tahun_pembuatan,
            'Nama Pemilik'      => $k->nama_pemilik,
            'Warna Kendaraan'   => $k->warna_kendaraan,
        ], [[
            'judul'  => 'Riwayat Service Kendaraan',
            'header' => ['ID Servis', 'ID Pelanggan', 'Keluhan', 'Tanggal'],
            'baris'  => $k->daftarServices->map(fn ($d) => [
                $d->id_servis, $d->id_pelanggan, $d->keluhan, $d->tanggal_servis,
            ])->all(),
        ]]);
    }

    public function showDaftarService($id)
    {
        $d = DaftarService::with(['pelanggan', 'kendaraan', 'dataServices', 'pembayarans'])->findOrFail($id);

        return $this->tampil('Detail Daftar Service', 'nav-daftar', [
            'ID Servis'        => $d->id_servis,
            'Tanggal Servis'   => $d->tanggal_servis,
            'No Plat'          => $d->no_plat,
            'Jenis Kendaraan'  => $d->kendaraan->jenis_kendaraan ?? '-',
            'ID Pelanggan'     => $d->id_pelanggan,
            'Nama Pelanggan'   => $d->pelanggan->nama_lengkap ?? '-',
            'No HP Pelanggan'  => $d->pelanggan->no_hp ?? '-',
            'Keluhan'          => $d->keluhan,
        ], [
            [
                'judul'  => 'Data Service (Pengerjaan)',
                'header' => ['Estimasi', 'Mekanik', 'Sparepart Pengganti'],
                'baris'  => $d->dataServices->map(fn ($x) => [
                    $x->estimasi_service, $x->nama_mekanik, $x->sparepart_pengganti,
                ])->all(),
            ],
            [
                'judul'  => 'Pembayaran',
                'header' => ['Jumlah Biaya', 'Jenis Pembayaran', 'Keterangan'],
                'baris'  => $d->pembayarans->map(fn ($x) => [
                    $this->rupiah($x->jumlah_biaya), $x->jenis_pembayaran, $x->keterangan ?? '-',
                ])->all(),
            ],
        ]);
    }

    public function showDataService($id)
    {
        $x = DataService::with('daftarService.pelanggan')->findOrFail($id);

        return $this->tampil('Detail Data Service', 'nav-data', [
            'ID Data Service'    => $x->id,
            'ID Servis'          => $x->id_servis,
            'Nama Pelanggan'     => $x->daftarService->pelanggan->nama_lengkap ?? '-',
            'No Plat'            => $x->daftarService->no_plat ?? '-',
            'Keluhan Kendaraan'  => $x->daftarService->keluhan ?? '-',
            'Estimasi Service'   => $x->estimasi_service,
            'Nama Mekanik'       => $x->nama_mekanik,
            'Sparepart Pengganti'=> $x->sparepart_pengganti,
        ]);
    }

    public function showPembayaran($id)
    {
        $x = Pembayaran::with('daftarService.pelanggan')->findOrFail($id);

        return $this->tampil('Detail Pembayaran Service', 'nav-pembayaran', [
            'ID Pembayaran'    => $x->id,
            'ID Servis'        => $x->id_servis,
            'Nama Pelanggan'   => $x->daftarService->pelanggan->nama_lengkap ?? '-',
            'No Plat'          => $x->daftarService->no_plat ?? '-',
            'Jumlah Biaya'     => $this->rupiah($x->jumlah_biaya),
            'Jenis Pembayaran' => $x->jenis_pembayaran,
            'Keterangan'       => $x->keterangan ?? '-',
        ]);
    }
}
