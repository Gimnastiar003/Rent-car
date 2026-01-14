<div>
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    @if (session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    <h6 class="mb-4">Data Laporan Transaksi</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <input type="date" wire:model="tanggal1" class="form-control" placeholder="Tanggal">
                        </div>
                        <div class="col-md-1">
                            S/D
                        </div>
                        <div class="col-md-4">
                            <input type="date" wire:model="tanggal2" class="form-control" placeholder="S/d Tanggal">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-sm btn-primary" wire:click="cari">Filter</button>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">No Polisi</th>
                                    <th scope="col">Nama Pemesan</th>
                                    <th scope="col">Alamat Pemesan</th>
                                    <th>Lama</th>
                                    <th>Tanggal Pesan</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transaksi as $data)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td>{{ $data->mobil->nopolisi }}</td>
                                        <td>{{ $data->nama }}</td>
                                        <td>{{ $data->alamat }}</td>
                                        <td>{{ $data->lama }}</td>
                                        <td class="text-nowrap">
                                            {{ \Carbon\Carbon::parse($data->tanggal_pesan)->format('d/m/Y') }}
                                        </td>
                                        <td>{{ $data->total }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">Data Laporan Belum Ada!</td>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $transaksi->links() }}
                        <div class="col-md-12">
                            <button class="btn btn-primary" wire:click="exportpdf">Export PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
