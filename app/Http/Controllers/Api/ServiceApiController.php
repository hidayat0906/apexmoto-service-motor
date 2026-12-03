<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Pelanggan, Kendaraan, DaftarService, DataService, Pembayaran};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServiceApiController extends Controller
{
    private function simpan(Request $request, string $model, array $rules)
    {
        $v = Validator::make($request->all(), $rules);
        if ($v->fails()) {
            return response()->json(
                ['status' => 'error', 'errors' => $v->errors()], 422
            );
        }
        $data = $model::create($v->validated());
        return response()->json(['status' => 'created', 'data' => $data], 201);
    }

    private function ambil($query)
    {
        return response()->json(['status' => 'success', 'data' => $query], 200);
    }

    private function ambilSatu($data, string $pesan = 'Data tidak ditemukan')
    {
        if (!$data) {
            return response()->json([
                'status'  => 'not_found',
                'message' => $pesan,
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $data,
        ], 200);
    }

    // ==================== 1. PELANGGAN ====================
    public function storePelanggan(Request $r)
    {
        return $this->simpan($r, Pelanggan::class, [
            'id_pelanggan' => 'required|max:20|unique:pelanggans,id_pelanggan',
            'nama_lengkap' => 'required|max:100',
            'no_hp'        => 'required|max:15',
            'alamat'       => 'required',
            'pekerjaan'    => 'required|max:50',
        ]);
    }

    public function getPelanggan()
    {
        return $this->ambil(Pelanggan::all());
    }

    public function showPelanggan($id)
    {
        $data = Pelanggan::with('daftarServices')->find(urldecode($id));
        return $this->ambilSatu($data, "Pelanggan dengan ID {$id} tidak ditemukan");
    }

    // ==================== 2. KENDARAAN ====================
    public function storeKendaraan(Request $r)
    {
        return $this->simpan($r, Kendaraan::class, [
            'no_plat'         => 'required|max:15|unique:kendaraans,no_plat',
            'jenis_kendaraan' => 'required|in:Matic,Manual Transmisi',
            'no_stnk'         => 'required|max:30',
            'tahun_pembuatan' => 'required|digits:4',
            'nama_pemilik'    => 'required|max:100',
            'warna_kendaraan' => 'required|max:30',
        ]);
    }

    public function getKendaraan()
    {
        return $this->ambil(Kendaraan::all());
    }

    public function showKendaraan($id)
    {
        $noPlat = urldecode($id);
        $data = Kendaraan::with('daftarServices')->find($noPlat);
        return $this->ambilSatu($data, "Kendaraan dengan No Plat {$noPlat} tidak ditemukan");
    }

    // ==================== 3. DAFTAR SERVICE ====================
    public function storeDaftarService(Request $r)
    {
        return $this->simpan($r, DaftarService::class, [
            'id_servis'      => 'required|max:20|unique:daftar_services,id_servis',
            'no_plat'        => 'required|exists:kendaraans,no_plat',
            'id_pelanggan'   => 'required|exists:pelanggans,id_pelanggan',
            'keluhan'        => 'required',
            'tanggal_servis' => 'required|date',
        ]);
    }

    public function getDaftarService()
    {
        return $this->ambil(DaftarService::with(['pelanggan', 'kendaraan'])->get());
    }

    public function showDaftarService($id)
    {
        $data = DaftarService::with(['pelanggan', 'kendaraan', 'dataServices', 'pembayarans'])
            ->find(urldecode($id));
        return $this->ambilSatu($data, "Daftar service dengan ID {$id} tidak ditemukan");
    }

    // ==================== 4. DATA SERVICE ====================
    public function storeDataService(Request $r)
    {
        return $this->simpan($r, DataService::class, [
            'id_servis'           => 'required|exists:daftar_services,id_servis',
            'estimasi_service'    => 'required|max:50',
            'nama_mekanik'        => 'required|max:100',
            'sparepart_pengganti' => 'required',
        ]);
    }

    public function getDataService()
    {
        return $this->ambil(DataService::with('daftarService')->get());
    }

    public function showDataService($id)
    {
        $data = DataService::with('daftarService')->find($id);
        return $this->ambilSatu($data, "Data service dengan ID {$id} tidak ditemukan");
    }

    public function showDataServiceByServis($idServis)
    {
        $data = DataService::with('daftarService')->where('id_servis', urldecode($idServis))->get();
        if ($data->isEmpty()) {
            return $this->ambilSatu(null, "Data service untuk ID servis {$idServis} tidak ditemukan");
        }
        return $this->ambil($data);
    }

    // ==================== 5. PEMBAYARAN ====================
    public function storePembayaran(Request $r)
    {
        return $this->simpan($r, Pembayaran::class, [
            'id_servis'        => 'required|exists:daftar_services,id_servis',
            'jumlah_biaya'     => 'required|integer|min:0',
            'jenis_pembayaran' => 'required|in:Cash / Tunai,Non Tunai',
            'keterangan'       => 'nullable',
        ]);
    }

    public function getPembayaran()
    {
        return $this->ambil(Pembayaran::with('daftarService')->get());
    }

    public function showPembayaran($id)
    {
        $data = Pembayaran::with('daftarService')->find($id);
        return $this->ambilSatu($data, "Data pembayaran dengan ID {$id} tidak ditemukan");
    }

    public function showPembayaranByServis($idServis)
    {
        $data = Pembayaran::with('daftarService')->where('id_servis', urldecode($idServis))->get();
        if ($data->isEmpty()) {
            return $this->ambilSatu(null, "Pembayaran untuk ID servis {$idServis} tidak ditemukan");
        }
        return $this->ambil($data);
    }
}
