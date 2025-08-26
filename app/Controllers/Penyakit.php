<?php namespace App\Controllers;
 
use CodeIgniter\Controller;
use App\Models\PenyakitModel;
use Irsyadulibad\DataTables\DataTables;
use CodeIgniter\Files\File;

class Penyakit extends Controller
{   
    function __construct(){
        //Start Controller Function
        $this->data['session'] = session();
        $this->penyakit = new PenyakitModel();
    }

    public function index()
    {   
        $this->data['title'] = "Penyakit";
        echo view('submenu/penyakit', $this->data);        
    }

    public function getAjax()

    {   $data =  DataTables::use('penyakit')
		->make(true);
        return print_r($data);
    }
    
    public function save()
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'nama'        => 'required|max_length[50]',
            'kode'        => 'required|max_length[5]',
            'solusi'      => 'required|max_length[250]',
            'fungsi'      => 'required|max_length[250]',
        ];
         
        if($this->validate($rules)){
            if(empty($this->request->getFile('userfile')))
            {
                $name = '0.jpg';
            }else{
                $file = $this->request->getFile('userfile');
                $name = $file->getName();// Mengetahui Nama File
                $originalName = $file->getClientName();// Mengetahui Nama Asli
                $tempfile = $file->getTempName();// Mengetahui Nama TMP File name
                $ext = $file->getClientExtension();// Mengetahui extensi File
                $type = $file->getClientMimeType();// Mengetahui Mime File
                $size_kb = $file->getSize('kb'); // Mengetahui Ukuran File dalam kb
                $size_mb = $file->getSize('mb');// Mengetahui Ukuran File dalam mb
               
                helper('filesystem'); // Load Helper File System
                $direktori = '../../public/assets/img/';
                helper("file");
                $path = $direktori.$name;
                $this->delete_files($name);
                $path = $file->store($direktori, $name);
            }
            $model = new PenyakitModel();
            $data = [
                'nama'  => $this->request->getPost('nama'),
                'kode'  => $this->request->getPost('kode'),
                'solusi'  => $this->request->getPost('solusi'),
                'fungsi'  => $this->request->getPost('fungsi'),
                'foto'  => $name,
            ];
            $model->save($data);
            return redirect()->to('/penyakit');
        }else{
            $data['title'] = "Penyakit";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            $data['error'] = '';
            foreach($data['validation']->getErrors() as $e)
            {
                $data['error'] .= $e.'<br>';
            }
            echo view('submenu/penyakit', $data); 
        }
    }

    public function update($id)
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'nama'        => 'required|max_length[50]',
            'kode'      => 'required|max_length[5]'
        ];
         
        if($this->validate($rules)){
            if(empty($this->request->getFile('userfile')))
            {
                $name = '0.jpg';
            }else{
                
                $file = $this->request->getFile('userfile');
                $name = $file->getName();// Mengetahui Nama File
                $originalName = $file->getClientName();// Mengetahui Nama Asli
                $tempfile = $file->getTempName();// Mengetahui Nama TMP File name
                $ext = $file->getClientExtension();// Mengetahui extensi File
                $type = $file->getClientMimeType();// Mengetahui Mime File
                $size_kb = $file->getSize('kb'); // Mengetahui Ukuran File dalam kb
                $size_mb = $file->getSize('mb');// Mengetahui Ukuran File dalam mb
                
                helper('filesystem'); // Load Helper File System
                $direktori = '../../public/assets/img/';
                helper("file");
                $path = $direktori.$name;
                $this->delete_files($name);
                $path = $file->store($direktori, $name, true);
            }
            $model = new PenyakitModel();
            $data = [
                'nama'  => $this->request->getPost('nama'),
                'kode'  => $this->request->getPost('kode'),
                'solusi'  => $this->request->getPost('solusi'),
                'fungsi'  => $this->request->getPost('fungsi'),
                'foto'  => $name,
                'id' => $id,
            ];
            
            $model->save($data);

            return redirect()->to('/penyakit');
        }else{
            $data['title'] = "Penyakit";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            $data['error'] = '';
            foreach($data['validation']->getErrors() as $e)
            {
                $data['error'] .= $e.'<br>';
            }
            echo view('submenu/penyakit', $data);
        }
    }

    public function delete($id)
    {
        $this->penyakit->delete($id);

        return redirect()->to('/penyakit');;
    }

    public function json_update($val)
    {
        $data = DataTables::use('penyakit')
        ->where(['id' => $val])
        ->make(TRUE);
        return print_r($data);
    }

    
    public function getjson($val=1)
    {   $data =  DataTables::use('penyakit')
        ->where(['id' => $val])
		->make(true);
        return print_r($data);
    }

    public function delete_files($file)
    {
        # code...
        $direktori = 'assets/img/';
        $path = $direktori.$file;
        if(file_exists($path))
        {
            unlink($path);
        }
    }
}