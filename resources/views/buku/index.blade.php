<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUKU</title>
</head>
<body>
    <h1>Tampilan buku</h1>
<!-- Form search -->
<form action="{{ route('buku.index') }}" method="GET">
    <div class="input-group mb-3">
        <input type="text" class="form-control" name="search" value="{{ $search_query }}" placeholder="Cari buku" aria-label="Cari buku">
        <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Cari</button>
    </div>
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th>No.</th> 
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Harga</th>
            <th>Tanggal Terbit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <!-- jika data tidak ditemukan -->
    @if($data_buku->isEmpty())
        <tr>
            <td colspan="6" class="text-center">Data tidak ditemukan.</td>
        </tr>
    @else

        {{-- @forelse jika data kosong --}}
        @forelse ($data_buku as $index => $buku)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>{{ "Rp. ".number_format($buku->harga, 0, ',', '.') }}</td>
                <td>{{ \Carbon\Carbon::parse($buku->tgl_terbit)->format('d/m/Y') }}</td>
                <td>
                    {{-- tombol aksi --}}
                    <a href="#" class="btn btn-warning btn-sm">Edit</a>
                    <a href="#" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data buku yang ditemukan.</td>
            </tr>
        @endforelse
        @endif
    </tbody>
</table>




</body>
</html>