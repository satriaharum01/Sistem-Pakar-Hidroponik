<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $this->data['title'] = "Home Page";
        $this->data['session'] = session();
        echo view('public/index', $this->data);        
        //return view('welcome_message');
    }

    public function gejala()
    {
        $this->data['title'] = "Daftar Gejala";
        echo view('public/gejala', $this->data);      
    }

    public function diagnosis()
    {
        $this->data['title'] = "Diagnosis Penyakit Hidroponik";
        echo view('public/diagnosis_baru', $this->data);  
    }

    public function penyakit()
    {
        $this->data['title'] = "Diagnosis Penyakit Hidroponik";
        echo view('public/caripenyakit', $this->data);  
    }

    public function cek()
    {
        $this->data['title'] = "Diagnosis Penyakit Hidroponik";
        echo view('public/penyakitfinder', $this->data);  
    }
    
    public function cekandinvalid()
    {
        $this->data['title'] = "Diagnosis Penyakit Hidroponik";
        echo view('public/penyakitinvalid', $this->data);  
    }
}
