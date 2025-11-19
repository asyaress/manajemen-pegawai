<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    protected $table = 'divisi'; // Jika nama tabel adalah 'divisis'
    
    protected $fillable = ['nama']; // Tambahkan kolom yang dapat diisi
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
    }
