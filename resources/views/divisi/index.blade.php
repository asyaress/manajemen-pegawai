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
    /* Tambahkan gaya CSS sesuai kebutuhan */
    table {
      table-layout: fixed; /* Memastikan kolom memiliki lebar tetap */
      width: 100%; /* Memastikan tabel menggunakan lebar penuh */
    }
    th, td {
      padding: 15px; /* Menambah padding di dalam sel */
    }
  </style>
</head>
<body>

<h1 class="m-0">Data Divisi</h1>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <!-- Tempat untuk breadcrumb atau header lainnya -->
      </div><!-- /.row -->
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
          <h3 class="card-title">Tabel Divisi</h3> <br>
          <div class="row mt-2 mb-0">
            <div class="col-sm-4">
              <button class="btn btn-primary mb-0" data-toggle="modal" data-target="#addDivisionModal">Tambah Divisi</button>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div>
        
        <!-- /.card-header -->
        <div class="card-body">
        <table id="tabel-divisi" class="table table-striped table-bordered" width="100%" cellspacing="0">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Nama Divisi</th>
            @if (Auth::check() && Auth::user()->role_id == 1)
                <th scope="col">Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @php
            $no = 1;
        @endphp
        @foreach($divisi as $row)
            <tr>
                <th scope="row">{{$no++}}</th>
                <td>{{$row->nama}}</td>
                @if (Auth::check() && Auth::user()->role_id == 1)
                    <td>
                        <a class="btn btn-danger" data-toggle="modal" data-target="#deleteModal{{ $row->id }}">Delete</a>
                        <button class="btn btn-info" data-toggle="modal" data-target="#editDivisionModal{{ $row->id }}" data-nama="{{ $row->nama }}">Edit</button>
                    </td>
                @endif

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
                                <p>Nama: {{ $row->nama }}</p>
                            </div>
                            <div class="modal-footer">
                                <a href="/delete/{{ $row->id }}" class="btn btn-danger">Hapus</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal for Edit -->
                <div class="modal fade" id="editDivisionModal{{ $row->id }}" tabindex="-1" role="dialog" aria-labelledby="editDivisionModalLabel{{ $row->id }}" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editDivisionModalLabel{{ $row->id }}">Edit Data Divisi</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                            <form action="/divisi/edit/{{ $row->id }}" method="POST">
    @csrf
    @method('PUT') <!-- Menambahkan metode PUT -->
    <div class="mb-3">
        <label for="edit-nama{{ $row->id }}" class="form-label">Nama Divisi</label>
        <input type="text" name="nama" class="form-control" id="edit-nama{{ $row->id }}" value="{{ $row->nama }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>



                            </div>
                        </div>
                    </div>
                </div>

            </tr>
        @endforeach
    </tbody>
</table>

          {{ $divisi->links() }}
        </div>
      </div>
    </div>
  </div>

  <!-- Modal for Add Division -->
  <div class="modal fade" id="addDivisionModal" tabindex="-1" role="dialog" aria-labelledby="addDivisionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addDivisionModalLabel">Tambah Data Divisi</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="/insertdivisi" method="POST">
            @csrf
            <div class="mb-3">
              <label for="nama" class="form-label">Nama Divisi</label>
              <input type="text" name="nama" class="form-control" id="nama" required>
            </div>
           
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="{{asset('template/plugins/jquery/jquery.min.js')}}"></script>
  <script src="{{asset('template/plugins/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('template/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
  <script src="{{asset('template/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
  <script src="{{asset('template/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
  <script src="{{asset('template/dist/js/adminlte.min.js')}}"></script>

  <script>
    $(function () {
      $("#tabel-divisi").DataTable({
        "responsive": true,
        "autoWidth": false,
      });
    });
  </script>
</body>
</html>

@endsection
