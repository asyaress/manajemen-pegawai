@extends('layout.admin')

@section('content')

<body>
    <h1 class="text-center mb-4">Tambah Data Pegawai</h1>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-8">
       
            <div class="card">
                <div class="card-body">
                <form action="/insertdata" method="POST" enctype="multipart/form-data">
                    @csrf
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Nama Lengkap</label>
    <input type="text" name="nama" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Jenis Kelamin</label>
    <select class="form-select" name="jeniskelamin" aria-label="Default select example">
        <option selected>Pilih Jenis Kelamin</option>
        <option value="laki-laki">Laki-laki</option>
        <option value="perempuan">Perempuan</option>
      </select> 
     </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">No Telepon</label>
    <input type="number" name="notelepon" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Masukkkan Foto Anda</label>
    <input type="file" name="foto" class="form-control">
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
  </form>
                </div>
            </div>
            </div>
        </div>
    </div>
   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
@endsection