<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class DetailHasilModel extends Model{
    protected $table = 'detail_hasil';
    protected $primaryKey = 'id_detail';
    protected $allowedFields = ['id_gejala','id_hasil'];
}