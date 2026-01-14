<?php

namespace App\Livewire;

use App\Models\Transaksi;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanComponent extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $tanggal1;
    public $tanggal2;

    public function render()
    {
        $query = Transaksi::with('mobil')
            ->where('status', 'SELESAI');

        if (!empty($this->tanggal1) && !empty($this->tanggal2)) {
            $query->whereBetween('tanggal_pesan', [$this->tanggal1, $this->tanggal2]);
        } elseif (!empty($this->tanggal1)) {
            $query->whereDate('tanggal_pesan', '>=', $this->tanggal1);
        } elseif (!empty($this->tanggal2)) {
            $query->whereDate('tanggal_pesan', '<=', $this->tanggal2);
        }

        return view('livewire.laporan-component', [
            'transaksi' => $query->latest()->paginate(10),
        ]);
    }

    // ⬇️ INI YANG DIPANGGIL OLEH wire:click="exportpdf"
    public function exportpdf()
    {
        $query = Transaksi::with('mobil')
            ->where('status', 'SELESAI');

        if (!empty($this->tanggal1) && !empty($this->tanggal2)) {
            $query->whereBetween('tanggal_pesan', [$this->tanggal1, $this->tanggal2]);
        } elseif (!empty($this->tanggal1)) {
            $query->whereDate('tanggal_pesan', '>=', $this->tanggal1);
        } elseif (!empty($this->tanggal2)) {
            $query->whereDate('tanggal_pesan', '<=', $this->tanggal2);
        }

        $transaksi = $query->latest()->get();

        $pdf = Pdf::loadView('laporan.exportpdf', [
            'transaksi' => $transaksi,
            'tanggal1' => $this->tanggal1,
            'tanggal2' => $this->tanggal2,
        ])->setPaper('A4', 'landscape');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'laporan-transaksi.pdf');
    }
}
