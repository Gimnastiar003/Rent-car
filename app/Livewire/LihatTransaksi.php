<?php

namespace App\Livewire;

use App\Models\Transaksi;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Livewire\Attributes\On;

class LihatTransaksi extends Component
{
    use WithPagination, WithoutUrlPagination;

    #[On('lihat-transaksi')]
    public function render()
    {
        return view('livewire.lihat-transaksi', [
            'transaksi' => Transaksi::latest()->paginate(10),
        ]);
    }
    public function proses($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $transaksi->update([
            'status' => 'PROSES'
        ]);

        session()->flash('success', 'Berhasil Proses Data');
        $this->dispatch('lihat-transaksi');
    }
    public function selesai($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'status' => 'SELESAI'
        ]);
        session()->flash('success', 'Berhasil Proses Data');
        $this->dispatch('lihat-transaksi');
    }
}
