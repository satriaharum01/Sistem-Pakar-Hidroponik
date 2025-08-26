<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class RulesModel extends Model{
    protected $table = 'rule';
    protected $allowedFields = ['kode','penyakit','gejala'];
}