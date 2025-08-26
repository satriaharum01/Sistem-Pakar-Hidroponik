<?php namespace App\Controllers;
 
use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\GejalaModel;
use App\Models\PenyakitModel;
use App\Models\HasilModel;
use App\Models\DetailHasilModel;
use Irsyadulibad\DataTables\DataTables;

class Dashboard extends Controller
{   
    function __construct(){
        //Start Controller Function
        $this->data['session'] = session();
        $this->user = new UserModel();
        $this->gejala = new GejalaModel();
        $this->penyakit = new PenyakitModel();
        $this->hasil = new HasilModel();
        $this->detail = new DetailHasilModel();
    }

    public function index()
    {   
        $this->data['title'] = "Dashboard";
        $this->data['gejala'] = $this->gejala->countAllResults();
        $this->data['penyakit'] = $this->penyakit->countAllResults();
        $this->data['fpenyakit'] = $this->get_frequenly_penyakit();
        $this->data['fgejala'] = $this->get_frequenly_gejala();

        //Chart
        $this->data['LGejala'] = $this->label_gejala();
        $this->data['LPenyakit'] = $this->label_penyakit();
        $this->data['valpenyakit'] = $this->value_penyakit();
        $this->data['valgejala'] = $this->value_gejala();
        
        echo view('dashboard/index', $this->data);        
    }

    public function get_frequenly_penyakit()
    {
        $val = 0;
        $query = $this->penyakit->find();
        $data = array();
        foreach($query as $penyakit)
        {
            $newval = $this->hasil->where('id_penyakit', $penyakit['id'])->countAllResults();
            if($newval > $val)
            {
                $val = $newval;
                $data[0] = $this->penyakit->find($penyakit['id']);
            }
        }

        if(empty($data[0]))
        {
            return 'Kosong';
        }else{
            return $data[0]['kode'];
        }

    }
    
    public function get_frequenly_gejala()
    {
        $val = 0;
        $query = $this->gejala->find();
        $data = array();
        foreach($query as $gejala)
        {
            $newval = $this->detail->where('id_gejala', $gejala['id'])->countAllResults();
            if($newval > $val)
            {
                $val = $newval;
                $data[0] = $this->gejala->find($gejala['id']);
            }
        }

        if(empty($data[0]))
        {
            return 'Kosong';
        }else{
            return $data[0]['kode'];
        }
    }

    public function label_penyakit()
    {
        $query = $this->penyakit->find();
        $data = '';
        foreach($query as $penyakit)
        {
            $data .= '"'.$penyakit['kode'].'",';
        }
        $out = substr_replace($data ,"",-1);
        return $out;
    }

    public function label_gejala()
    {
        $query = $this->gejala->find();
        $data = '';
        foreach($query as $gejala)
        {
            $data .= '"'.$gejala['kode'].'",';
        }
        $out = substr_replace($data ,"",-1);
        return $out;
    }
    
    public function value_penyakit()
    {
        $query = $this->penyakit->find();
        $data = '';
        foreach($query as $penyakit)
        {
            $newval = $this->hasil->where('id_penyakit', $penyakit['id'])->countAllResults();
            $data .= ''.$newval.',';
        }
        $out = substr_replace($data ,"",-1);
        return $out;
    }

    public function value_gejala()
    {
        $query = $this->gejala->find();
        $data = '';
        foreach($query as $gejala)
        {
            $newval = $this->detail->where('id_gejala', $gejala['id'])->countAllResults();
            $data .= ''.$newval.',';
        }
        $out = substr_replace($data ,"",-1);
        return $out;
    }
}