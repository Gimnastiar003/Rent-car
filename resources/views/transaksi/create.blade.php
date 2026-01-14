<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Tambah Transaksi</h6>
                <form>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Pemesan</label>
                        <input type="text" class="form-control" wire:model="nama" id="nama"
                            value="{{ @old('nama') }}">
                        @error('nama')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="ponsel" class="form-label">Nomor Ponsel</label>
                        <input type="text" class="form-control" wire:model="ponsel" id="ponsel"
                            value="{{ @old('ponsel') }}">
                        @error('ponsel')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat Pemesan</label>
                        <input type="text" class="form-control" wire:model="alamat" id="alamat"
                            value="{{ @old('alamat') }}">
                        @error('alamat')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="lama" class="form-label">Lama Pemesanan</label>
                        <input type="number" class="form-control" wire:change="hitung" wire:model="lama" id="lama"
                            value="{{ @old('lama') }}">
                        @error('lama')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_pesan" class="form-label">Tanggal Pemesanan</label>
                        <input type="date" class="form-control" wire:model="tanggal_pesan" id="tanggal_pesan"
                            value="{{ @old('tanggal_pesan') }}">
                        @error('tanggal_pesan')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        Total : {{ $total }}
                    </div>

                    <button type="button" wire:click="store" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
