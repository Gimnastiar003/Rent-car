<?php

namespace App\Livewire;

use App\Models\Mobil;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class MobilComponent extends Component
{
    use WithPagination, WithoutUrlPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    public $addPage = false;
    public $editPage = false;

    public $id, $nopolisi, $merk, $jenis, $harga, $foto;

    public function render()
    {
        return view('livewire.mobil-component', [
            'mobil' => Mobil::paginate(10),
        ]);
    }

    public function create()
    {
        $this->reset(['id', 'nopolisi', 'merk', 'jenis', 'harga', 'foto']);
        $this->addPage = true;
        $this->editPage = false;
    }

    public function store()
    {
        $this->validate([
            'nopolisi' => 'required',
            'merk'     => 'required',
            'jenis'    => 'required',
            'harga'    => 'required|numeric',
            'foto'     => 'required|image|max:2048',
        ], [
            'nopolisi.required' => 'Nomor polisi tidak boleh kosong!',
            'merk.required' => 'Merek tidak boleh kosong!',
            'jenis.required' => 'Jenis tidak boleh kosong!',
            'harga.required' => 'Harga tidak boleh kosong!',
            'foto.required' => 'Foto tidak boleh kosong!',
            'foto.image' => 'Foto dalam format image!'
        ]);

        $this->foto->storeAs('mobil', $this->foto->hashName(), 'public');

        Mobil::create([
            'user_id'  => Auth::id(),
            'nopolisi' => $this->nopolisi,
            'merk'     => $this->merk,
            'jenis'    => $this->jenis,
            'harga'    => $this->harga,
            'foto'     => $this->foto->hashName(),
        ]);

        session()->flash('success', 'Berhasil Simpan Data');
        $this->addPage = false;
        $this->resetPage();
    }

    public function edit($id)
    {
        $mobil = Mobil::findOrFail($id);

        $this->id       = $mobil->id;
        $this->nopolisi = $mobil->nopolisi;
        $this->merk     = $mobil->merk;
        $this->jenis    = $mobil->jenis;
        $this->harga    = $mobil->harga;

        $this->editPage = true;
        $this->addPage  = false;
    }

    public function update()
    {
        $mobil = Mobil::findOrFail($this->id);

        $this->validate([
            'nopolisi' => 'required',
            'merk'     => 'required',
            'jenis'    => 'required',
            'harga'    => 'required|numeric',
            'foto'     => 'nullable|image|max:2048',
        ]);

        $data = [
            'nopolisi' => $this->nopolisi,
            'merk'     => $this->merk,
            'jenis'    => $this->jenis,
            'harga'    => $this->harga,
        ];

        if ($this->foto) {
            if ($mobil->foto && Storage::disk('public')->exists('mobil/' . $mobil->foto)) {
                Storage::disk('public')->delete('mobil/' . $mobil->foto);
            }

            $this->foto->storeAs('mobil', $this->foto->hashName(), 'public');
            $data['foto'] = $this->foto->hashName();
        }

        $mobil->update($data);

        session()->flash('success', 'Berhasil Diubah');
        $this->editPage = false;
        $this->resetPage();
    }

    public function destroy($id)
    {
        $mobil = Mobil::findOrFail($id);

        if ($mobil->foto && Storage::disk('public')->exists('mobil/' . $mobil->foto)) {
            Storage::disk('public')->delete('mobil/' . $mobil->foto);
        }

        $mobil->delete(); // 🔥 BENAR-BENAR HAPUS DB

        session()->flash('success', 'Berhasil Dihapus');
        $this->resetPage();
    }
}
