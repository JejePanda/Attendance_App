<h2>Data Absensi</h2>

<table border="1" width="100%" cellpadding="5">
    <tr>
        <th>User</th>
        <th>Tanggal</th>
        <th>Waktu</th>
    </tr>

    @foreach($data as $item)
    <tr>
        <td>{{ $item->user_id }}</td>
        <td>{{ $item->date }}</td>
        <td>{{ $item->time }}</td>
    </tr>
    @endforeach

</table>