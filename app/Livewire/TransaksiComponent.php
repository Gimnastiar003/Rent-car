<?php

namespace App\Livewire;

use App\Models\Mobil;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Features\SupportPagination\WithoutUrlPagination;

class TransaksiComponent extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $addPage = false;
    public $lihatPage = false;
    public $nama, $ponsel, $alamat, $lama, $tanggal_pesan, $mobil_id, $harga, $total;
    public $dataTransaksi = array();

    public function render()
    {
        return view('livewire.transaksi-component', [
            'mobil' => Mobil::paginate(5),
        ]);
    }

    public function create($id, $harga)
    {
        $this->reset(['nama', 'ponsel', 'alamat', 'lama', 'tanggal_pesan', 'total']);
        $this->mobil_id = $id;
        $this->harga = $harga;
        $this->addPage = true;
    }

    public function hitung()
    {
        $this->total = (int) $this->lama * (int) $this->harga;
    }

    public function store()
    {
        $this->validate([
            'mobil_id' => 'required',
            'nama' => 'required',
            'ponsel' => 'required',
            'alamat' => 'required',
            'lama' => 'required|numeric|min:1',
            'tanggal_pesan' => 'required|date',
        ], [
            'mobil_id.required' => 'Mobil wajib dipilih',
            'nama.required' => 'Nama wajib diisi',
            'ponsel.required' => 'Nomor ponsel wajib diisi',
            'alamat.required' => 'Alamat wajib diisi',
            'lama.required' => 'Lama pemesanan wajib diisi',
            'lama.numeric' => 'Lama pemesanan harus angka',
            'lama.min' => 'Minimal 1 hari',
            'tanggal_pesan.required' => 'Tanggal wajib diisi',
            'tanggal_pesan.date' => 'Format tanggal tidak valid',
        ]);

        // cek bentrok (mobil + tanggal sama, status bukan PROSES)
        $bentrok = Transaksi::where('mobil_id', $this->mobil_id)
            ->where('tanggal_pesan', $this->tanggal_pesan)
            ->where('status', '<>', 'SELESAI')
            ->exists();

        if ($bentrok) {
            session()->flash('error', 'Mobil sudah ada yang memesan di tanggal itu!');
            return;
        }

        // hitung total kalau belum dihitung
        if (empty($this->total)) {
            $this->hitung();
        } else {


            Transaksi::create([
                'user_id' => Auth::id(),
                'mobil_id' => $this->mobil_id,
                'nama' => $this->nama,
                'ponsel' => $this->ponsel,
                'alamat' => $this->alamat,
                'lama' => $this->lama,
                'tanggal_pesan' => $this->tanggal_pesan,
                'total' => $this->total,
                'status' => 'WAIT',
            ]);

            session()->flash('success', 'Transaksi berhasil disimpan!');
        }
        $this->reset();
        $this->addPage = false;
        $this->resetPage();

        $this->dispatch('lihat-transaksi');
    }
    public function lihat()
    {
        $data['transaksi'] = Transaksi::paginate(10);
    }
}
