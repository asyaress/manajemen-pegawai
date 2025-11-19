@extends ('layout.admin')

@section ('content')
<!-- /.card -->
<html>
<head>
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('template/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- DataTables -->
  <link rel="stylesheet" href="{{asset('template/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('template/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('template/plugins/datatables-buttons/css/buttons.bootstrap4.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('template/dist/css/adminlte.min.css')}}">
  <style>
  .foto-container {
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .foto-container img {
    width: 150px; /* Lebar gambar yang diinginkan */
    height: auto; /* Biarkan tinggi otomatis untuk menjaga proporsi */
    max-height: 150px; /* Batasi tinggi maksimum untuk menjaga ukuran */
    object-fit: cover; /* Memastikan gambar terjaga proporsinya */
  }

  /* Tambahan untuk memperbesar kolom tabel */
  table {
    table-layout: fixed; /* Memastikan kolom memiliki lebar tetap */
    width: 100%; /* Memastikan tabel menggunakan lebar penuh */
  }

  th, td {
    padding: 15px; /* Menambah padding di dalam sel */
  }

  .foto-column {
    width: 150px; /* Mengatur lebar kolom foto */
  }
</style>
</head>
<body>

<h1 class="m-0">Data Pegawai</h1>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2"></div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>

  <div class="container">
    @if ($message = Session::get('success'))
      <div class="alert alert-success" role="alert">
        {{$message}}
      </div>
    @endif

    <div class="row">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Tabel Pegawai</h3> <br>
          <div class="row mt-2 mb-0">
            <div class="col-sm-4">
              <button class="btn btn-primary mb-0" data-toggle="modal" data-target="#addEmployeeModal">Tambah Pegawai</button>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div>

        <!-- /.card-header -->
        <div class="card-body">
          <a href="/pegawai-exportexcel" class="btn btn-secondary ">Export: Excel</a>
          <a href="/pegawai-exportpdf" class="btn btn-secondary ">Export: PDF</a>
          <a href="/pegawai-exportword" class="btn btn-secondary ">Export: Word</a>

          <table id="tabel-data" class="table table-striped table-bordered" width="100%" cellspacing="0">
            <thead>
              <tr>
                <th scope="col" style="font-family:'Roboto'">#</th>
                <th scope="col" style="font-family:'Roboto'">Nama</th>
                <th scope="col" style="font-family:'Roboto'">Foto</th>
                <th scope="col" style="font-family:'Roboto'">Jenis Kelamin</th>
                <th scope="col" style="font-family:'Roboto'">Divisi</th>
                <th scope="col" style="font-family:'Roboto'">No Telepon</th>
                <th scope="col" style="font-family:'Roboto'">Dibuat</th>
                @if (Auth::check() && Auth::user()->role_id == 1)
                  <th scope="col" style="font-family:'Roboto'">Aksi</th>
                @endif
              </tr>
            </thead>
            <tbody>
              @php
                $no = 1;
              @endphp
              @foreach($data as $row)
                <tr>
                  <th scope="row">{{$no++}}</th>
                  <td>{{$row->nama}}</td>
                  <td class="foto-container">
                  <img src="{{ asset($row->foto) }}" alt="" class="img-fluid">
                  </td>
                  <td>{{$row->jeniskelamin}}</td>
                  <td>{{ $row->divisi ? $row->divisi->nama : 'Tidak ada divisi' }}</td>
       
        <td>0{{$row->notelepon}}</td>
                  <td>{{$row->created_at->format('D M Y')}}</td>
                  @if (Auth::check() && Auth::user()->role_id == 1)
                    <td>
                      <a class="btn btn-danger" data-toggle="modal" data-target="#deleteModal{{ $row->id }}">Delete</a>
                      <a href="#" class="btn btn-info" data-toggle="modal" data-target="#editEmployeeModal{{ $row->id }}">Edit</a>
                      </td>
                  @endif
<!-- Modal for Edit Employee -->
<div class="modal fade" id="editEmployeeModal{{ $row->id }}" tabindex="-1" role="dialog" aria-labelledby="editEmployeeModalLabel{{ $row->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editEmployeeModalLabel{{ $row->id }}">Edit Data Pegawai</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('updatedata', $row->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" id="nama" value="{{ $row->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="jeniskelamin" class="form-label">Jenis Kelamin</label>
                        <select class="form-select" name="jeniskelamin" id="jeniskelamin">
                            <option value="laki-laki" {{ $row->jeniskelamin == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ $row->jeniskelamin == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
    <label for="divisi" class="form-label">Divisi</label>
    <select name="id_divisi" class="form-control" id="divisi"> <!-- Ubah name menjadi id_divisi -->
        <option selected disabled>Pilih Divisi</option>
        @foreach($divisi as $d)
            <option value="{{ $d->id }}" {{ $row->id_divisi == $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
        @endforeach
    </select>
</div>

                    <div class="mb-3">
                        <label for="notelepon" class="form-label">No Telepon</label>
                        <input type="number" name="notelepon" class="form-control" id="notelepon" value="{{ $row->notelepon }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Masukkan Foto Anda</label>
                        <input type="file" name="foto" class="form-control" id="foto">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>


                  <!-- Modal for Delete -->
                  <div class="modal fade" id="deleteModal{{ $row->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel{{ $row->id }}" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="exampleModalLabel{{ $row->id }}">Apakah data akan dihapus</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <p>Cek Lagi:</p>
                          <p>Nama: {{ $row->nama}}</p>
                          <p>Jenis Kelamin: {{ $row->jeniskelamin}}</p>
                          <p>Divisi: {{ $row->divisi ? $row->divisi->nama : 'Tidak ada divisi' }}
                          </p>
                          <p>Nomor Telepon: {{ $row->notelepon}}</p>
                          <p>Dibuat: {{$row->created_at->format('D M Y')}}</p>
                        </div>
                        <div class="modal-footer">
                          <a href="/delete/{{ $row->id }}" class="btn btn-danger">Hapus</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </tr>
              @endforeach
            </tbody>
          </table>
          {{ $data->links() }}
        </div>
      </div>
    </div>
  </div>

  <!-- Modal for Add Employee -->
  <div class="modal fade" id="addEmployeeModal" tabindex="-1" role="dialog" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addEmployeeModalLabel">Tambah Data Pegawai</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="/insertdata" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label for="nama" class="form-label">Nama Lengkap</label>
              <input type="text" name="nama" class="form-control" id="nama" aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
              <label for="jeniskelamin" class="form-label">Jenis Kelamin</label>
              <select class="form-select" name="jeniskelamin" id="jeniskelamin" aria-label="Default select example">
                <option selected>Pilih Jenis Kelamin</option>
                <option value="laki-laki">Laki-laki</option>
                <option value="perempuan">Perempuan</option>
              </select> 
            </div>
            <div class="mb-3">
    <label for="divisi" class="form-label">Divisi</label>
    <select name="divisi" class="form-control" id="divisi">
        <option selected disabled>Pilih Divisi</option>
        @foreach($divisi as $d)
            <option value="{{ $d->id }}">{{ $d->nama }}</option>
        @endforeach
    </select>
</div>

            <div class="mb-3">
              <label for="notelepon" class="form-label">No Telepon</label>
              <input type="number" name="notelepon" class="form-control" id="notelepon" aria-describedby="emailHelp">
            </div>
            
            <div class="mb-3">
              <label for="foto" class="form-label">Masukkan Foto Anda</label>
              <input type="file" name="foto" class="form-control" id="foto">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal for Import File -->
  <div class="modal fade" id="importFileModal" tabindex="-1" role="dialog" aria-labelledby="importFileModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="importFileModalLabel">Import File Excel</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="/pegawai-import" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label for="import" class="form-label">Masukkan File Excel</label>
              <input type="file" name="file" class="form-control" id="import">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>

@endsection
