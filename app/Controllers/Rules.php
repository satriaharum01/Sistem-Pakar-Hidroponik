<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\GejalaModel;
use App\Models\PenyakitModel;
use App\Models\RulesModel;
use Irsyadulibad\DataTables\DataTables;

class Rules extends Controller
{
    function __construct()
    {
        //Start Controller Function
        $this->data['session'] = session();
        $this->gejala = new GejalaModel();
        $this->penyakit = new PenyakitModel();
        $this->rules = new RulesModel();
    }

    public function index()
    {
        $penyakit = $this->penyakit->orderby('kode', 'ASC')->find();
        $this->data['title'] = "Rules";
        echo view('submenu/rules', $this->data);
    }

    public function getjson($val = 1)
    {
        $data =  DataTables::use('rule')
            ->where(['id' => $val])
            ->make(true);
        return print_r($data);
    }

    public function get_gejala($val = 1)
    {
        $data =  DataTables::use('rule')
            ->select('rule.id as id, rule.gejala as gejala, gejala.id as id_gejala, gejala.kode as kode')
            ->join('gejala', 'rule.gejala = gejala.id', 'left')
            ->where(['rule.penyakit' => $val])
            ->make(TRUE);

        return print_r($data);
    }

    public function getAjax()
    {
        $data = $this->rules->select('rule.kode, rule.id, rule.penyakit, rule.gejala, gejala.kode as kodegejala, penyakit.kode as kodepenyakit')->join('gejala', 'gejala.id = rule.gejala')->join('penyakit', 'penyakit.id = rule.penyakit')->orderby('rule.penyakit', 'ASC')->orderby('rule.gejala', 'ASC')->find();
        $rules = 0;
        $newdata = array(array());
        $key = -1;
        $header = '"data":';
        foreach ($data as $row) {
            if ($rules != $row['kode']) {
                $key++;
                $rules = $row['kode'];
                $newdata[$key]['id'] =  $row['id'];
                $newdata[$key]['kode'] =  $row['kode'];
                $newdata[$key]['penyakit'] =  $row['kodepenyakit'];
                $newdata[$key]['gejala'] =  $row['kodegejala'];
                $newkey = $key + 1;
            } else {
                $newdata[$key]['gejala'] .=  ', ' . $row['kodegejala'];
            }
        }

        $out = json_encode($newdata);
        return '{ ' . $header . $out . ' }';
    }

    public function save()
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'penyakit'  => 'required|max_length[5]',
            'kode'      => 'required|max_length[5]',
            'gejala'    => 'required|max_length[5]'
        ];
        if ($this->request->getPost('penyakit') == 0 || $this->request->getPost('gejala') == 0) {
            $nulity = true;
        } else {
            $nulity = false;
        }
        if ($this->validate($rules) && $nulity == false) {
            $model = new RulesModel();
            $data = [
                'penyakit' => $this->request->getPost('penyakit'),
                'kode'     => $this->request->getPost('kode'),
                'gejala'   => $this->request->getPost('gejala'),

            ];
            $model->save($data);

            return redirect()->to('/rules');
        } else {
            $data['title'] = "Rules";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            $data['error'] = '';
            foreach ($data['validation']->getErrors() as $e) {
                $data['error'] .= $e . '<br>';
            }
            //return print_r($newerror);
            //return print_r ($data['validation']);
            echo view('submenu/rules', $data);
        }
    }

    public function delete_only($val = 1)
    {
        $this->rules->delete($val);
        $newdata = [
            'title' => "success",
        ];
        $out = json_encode($newdata);
        $header = '"data":';

        return print_r($out);
    }

    public function save_only($id = 1, $val = 1)
    {
        $model = new RulesModel();
        $data = [
            'gejala' => $val,
            'id'   => $id,
        ];
        $newdata = [
            'title' => "Data Disimpan !",
            'icon'  => "success",
        ];
        $model->save($data);
        $out = json_encode($newdata);
        $header = '"data":';

        return print_r($out);
    }

    public function delete_all($id = 1)
    {
        $data = $this->rules->find($id);
        $newdata = $this->rules->where('penyakit', $data['penyakit'])->find();
        foreach ($newdata as $del) {
            $this->rules->delete($del['id']);
        }

        return redirect()->to('/rules');
    }
}
