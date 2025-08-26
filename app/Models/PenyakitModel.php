<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class PenyakitModel extends Model{
    protected $table = 'penyakit';
    protected $allowedFields = ['kode','nama','fungsi','solusi','foto'];
}