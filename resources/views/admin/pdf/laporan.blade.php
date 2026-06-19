<h2>Data Laporan Jalan Rusak</h2>

<table border="1" width="100%">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Lokasi</th>
    <th>Status</th>
</tr>

@foreach($laporans as $laporan)

<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $laporan->judul }}</td>
    <td>{{ $laporan->lokasi }}</td>
    <td>{{ $laporan->status }}</td>
</tr>

@endforeach

</table>