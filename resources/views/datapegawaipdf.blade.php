<!DOCTYPE html>
<html>
<head>
    <title>Data Pegawai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
            background-color: #800000; /* Warna latar belakang merah marun */
            color: #ffffff; /* Warna teks putih */
        }
        th {
            background-color: #4b0000; /* Warna latar belakang merah marun yang lebih gelap untuk header */
        }
        img {
            width: 40px;
            height: 100px;
        }
    </style>
</head>
<body>
    <h1>Data Pegawai</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Foto</th>
                <th>Jenis Kelamin</th>
                <th>Nomor Telepon</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 1;
            @endphp
            @foreach($data as $row)
                <tr>
                    <th scope="row">{{ $no++ }}</th>
                    <td>{{ $row->nama }}</td>
                    <td>
                        @if($row->foto)
                            <img src="{{ url('fotopegawai/'.$row->foto) }}" alt="Foto Pegawai">
                        @else
                            No Image
                        @endif
                    </td>
                    <td>{{ $row->jeniskelamin }}</td>
                    <td>0{{ $row->notelepon }}</td>
                    <td>{{ $row->created_at->format('D M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
