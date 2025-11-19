<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Divisi;
use App\Models\Employee;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use App\Exports\EmployeeExport;
use Barryvdh\DomPDF\Facade\PDF;
use PhpOffice\PhpWord\IOFactory;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EmployeesWordExport; // Import the Word export class

class EmployeeController extends Controller
{
    // Method untuk menampilkan halaman data pegawai
  
    public function index() {
        $data = Employee::with('divisi')->paginate(2);
        $divisi = Divisi::all(); // Ambil semua divisi
    
        return view('datapegawai', compact('data', 'divisi')); // Kirim $data dan $divisi
    }
    
    
    
    

    // Method untuk menampilkan form tambah data pegawai
    public function tambahpegawai() {
        $divisi = Divisi::all(); // Mengambil semua data divisi
        return view('tambahdata', compact('divisi')); // Mengirim data divisi ke view
    }

    // Method untuk menyimpan data pegawai baru
    public function insertdata(Request $request) {
        // Validasi input
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'jeniskelamin' => 'required|string',
            'divisi' => 'required|exists:divisi,id',
            'notelepon' => 'required|string|max:15',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validasi foto
        ]);
    
        // Mengambil nilai id_divisi dari input
        $id_divisi = $validatedData['divisi'];
    
        // Persiapkan nama foto
        $fotoName = null;
        if ($request->hasFile('foto')) {
            $fotoName = $request->file('foto')->getClientOriginalName();
            $request->file('foto')->move('fotopegawai/', $fotoName);
        }
    
        // Simpan data pegawai, sertakan id_divisi dan nama foto
        $data = Employee::create([
            'nama' => $validatedData['nama'],
            'jeniskelamin' => $validatedData['jeniskelamin'],
            'id_divisi' => $id_divisi, // Menambahkan id_divisi
            'notelepon' => $validatedData['notelepon'],
            'foto' => $fotoName // Set foto jika ada
        ]);
    
        return redirect()->route('pegawai')->with('success', 'Data Berhasil di Tambahkan');
    }
    
    

    // Method untuk menampilkan data pegawai yang akan diedit
    public function tampilkandata($id) {
        $data = Employee::find($id);
        $divisi = Divisi::all(); // Mengambil semua data divisi untuk edit
        return view('tampildata', compact('data', 'divisi')); // Mengirim data pegawai dan divisi ke view
    }

    // Method untuk mengupdate data pegawai
    public function updatedata(Request $request, $id) {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jeniskelamin' => 'required|string',
            'id_divisi' => 'required|exists:divisi,id',
            'notelepon' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    
        // Temukan data pegawai berdasarkan ID
        $data = Employee::find($id);
    
        // Cek apakah ada file foto yang diupload
        if ($request->hasFile('foto')) {
            // Dapatkan nama file foto baru
            $fotoName = $request->file('foto')->getClientOriginalName();
    
            // Tentukan path di mana foto akan disimpan
            $fotoPath = 'fotopegawai/' . $fotoName;
    
            // Simpan file foto ke folder 'fotopegawai'
            $request->file('foto')->move('fotopegawai/', $fotoName);
    
            // Hapus foto lama jika ada (opsional)
            if ($data->foto && file_exists(public_path($data->foto))) {
                unlink(public_path($data->foto)); // Hapus file foto lama
            }
    
            // Update kolom 'foto' di database dengan path foto baru
            $data->foto = $fotoPath;
        }
    
        // Update data lainnya
        $data->update([
            'nama' => $request->nama,
            'jeniskelamin' => $request->jeniskelamin,
            'id_divisi' => $request->id_divisi,
            'notelepon' => $request->notelepon,
            'foto' => $data->foto, // Perbarui foto jika ada
        ]);
    
        return redirect()->route('pegawai')->with('success', 'Data Berhasil di Ubah');
    }
    
    
    // Method untuk menghapus data pegawai
    public function delete($id) {
        $data = Employee::find($id);
        $data->delete();
        return redirect()->route('pegawai')->with('success', 'Data Berhasil di Hapus');
    }

    // Method untuk export data pegawai ke file Excel
    public function export() {
        return Excel::download(new EmployeeExport, 'pegawai-' . Carbon::now()->timestamp . '.xlsx');
    }

    // Method untuk export data pegawai ke file PDF
    public function exportpdf() {
        $data = Employee::all();
        view()->share('data', $data);
        $pdf = PDF::loadView('datapegawaipdf')->setOptions(['defaultFont' => 'sans-serif']);
        return $pdf->download('datapegawai.pdf');
    }

    // Method untuk export data pegawai ke file Word
    public function exportWord() {
        $employees = Employee::all();

        // Buat dokumen Word baru
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $table = $section->addTable();

        // Tambahkan header ke tabel
        $headers = ['Nama', 'Foto', 'Jenis Kelamin', 'No Telepon', 'Dibuat'];
        $table->addRow();
        foreach ($headers as $header) {
            $table->addCell(2000)->addText($header);
        }

        // Tambahkan baris data ke tabel
        foreach ($employees as $employee) {
            $table->addRow();
            $table->addCell(2000)->addText($employee->nama);
            $table->addCell(2000)->addText(asset('fotopegawai/' . $employee->foto)); // Menampilkan path gambar
            $table->addCell(2000)->addText($employee->jeniskelamin);
            $table->addCell(2000)->addText('0' . $employee->notelepon);
            $table->addCell(2000)->addText($employee->created_at->format('D M Y'));
        }

        // Tentukan nama dan path file
        $fileName = 'data-pegawai.docx';
        $filePath = storage_path('app/' . $fileName);

        // Simpan file Word
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($filePath);

        // Download file dan hapus setelah diunduh
        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}
