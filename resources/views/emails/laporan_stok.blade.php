<h2>Laporan Stok Inventaris</h2>

<p>Total Barang : {{ $total_barang }}</p>
<p>Total Stok : {{ $total_stok }}</p>

<hr>

<table border="1" cellpadding="5" cellspacing="0">

    <tr>
        <th>Kode</th>
        <th>Nama Barang</th>
        <th>Stok</th>
    </tr>

    @foreach($barang as $b)

    <tr>
        <td>{{ $b->kode_barang }}</td>
        <td>{{ $b->nama_barang }}</td>
        <td>{{ $b->stok }}</td>
    </tr>

    @endforeach

</table>