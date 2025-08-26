<?php namespace App\Controllers;
 
use CodeIgniter\Controller;
use App\Models\GejalaModel;
use App\Models\PenyakitModel;
use App\Models\RulesModel;
use App\Models\HasilModel;
use App\Models\DetailHasilModel;
use Irsyadulibad\DataTables\DataTables;

class Gejala extends Controller
{   
    function __construct(){
        //Start Controller Function
        $this->data['session'] = session();
        $this->gejala = new GejalaModel();
        $this->rule = new RulesModel();
        $this->penyakit = new PenyakitModel();
        $this->hasil = new HasilModel();
    }

    public function index()
    {   
        $this->data['title'] = "Gejala";
        echo view('submenu/gejala', $this->data);        
    }

    public function getAjax()
    {   
        $data =  DataTables::use('gejala')
		->make(true);
        return print_r($data);
    }

    public function getJson()

    {   
        $data =  $this->gejala->orderby('id', 'ASC')->find();
        $out = json_encode($data);
        $header = '"data":';
        return '{ '.$header.$out.' }';
    }

    public function get_diagnosis_lv1($val)
    {   
        $finder =  $this->rule->orderby('penyakit', 'ASC')->where('gejala', $val)->find();
        $data = array();
        foreach($finder as $f)
        {
            $data[] = $f['penyakit'];
        }
        $newdata = array(array());
        $key = -1;
        $rules = 0;
        $header = '"data":';
        $finder2 = $this->rule->join('gejala','gejala.id = rule.gejala')->whereIn('penyakit',$data)->orderby('gejala','ASC')->find();
       
        foreach($finder2 as $row)
        {
            if($row['id'] == $val)
            {
                goto a;
            }
            if($rules != $row['kode'])
            {
                $key++;
                $rules = $row['kode'];
                $newdata[$key]['id'] =  $row['id'];
                $newdata[$key]['kode'] =  $row['kode'];
                $newdata[$key]['nama'] =  $row['nama'];    
            }    
            a:
        }
    
        $out = json_encode($newdata);
        $header = '"data":';
        return '{ '.$header.$out.' }';
        //return print_r($finder2);
    }

    public function get_diagnosis_lv2($val, $val2)
    {   
        $finder =  $this->rule->orderby('penyakit', 'ASC')->where('gejala', $val)->find();
        $data = array();
        foreach($finder as $f)
        {
            $data[] = $f['penyakit'];
        }
        $newdata = array(array());
        $key = -1;
        $rules = 0;
        $header = '"data":';
        $finder2 = $this->rule->join('gejala','gejala.id = rule.gejala')->whereIn('penyakit',$data)->orderby('penyakit','ASC')->find();
       
        foreach($finder2 as $row)
        {
            if($row['id'] == $val)
            {
                goto a;
            }
            if($rules != $row['kode'])
            {
                $key++;
                $rules = $row['kode'];
                $newdata[$key]['penyakit'] =  $row['penyakit']; 
                $newdata[$key]['id'] =  $row['id'];
                $newdata[$key]['kode'] =  $row['kode'];
                $newdata[$key]['nama'] =  $row['nama'];    
            }    
            a:
        }
        
        $valuabledata = array(array());
        $key = -1;
        $trigger = 0;
        foreach($newdata as $row)
        {
            $key++;
            if($trigger != $row['penyakit'])
            {
                $trigger = $row['penyakit'];   
            }else{
               unset($newdata[$key]);
            }
            
        }
        $data1 = array();
        foreach($newdata as $filter)
        {
            $rules = 0;
            $findingnemo = $this->rule->where('gejala',$val2)->where('penyakit',$filter['penyakit'])->find();
            foreach($findingnemo as $f)
            {
                $findingboni = $this->rule->join('gejala','gejala.id = rule.gejala')->where('gejala',$val)->where('penyakit',$f['penyakit'])->find();
                foreach($findingboni as $roww)
                {
                    $data1[] = $roww['penyakit'];
                }
            }
        }
        $validfinder = $this->rule->join('gejala','gejala.id = rule.gejala')->whereIn('penyakit',$data1)->orderby('gejala','ASC')->find();        
        $key=-1;    
        foreach($validfinder as $row)
            {
            if($row['id'] == $val || $row['id'] == $val2)
            {
                goto bb;
            }
            if($rules != $row['kode'])
            {
            $key++;
            $rules = $row['kode'];
            $valuabledata[$key]['penyakit'] =  $row['penyakit']; 
            $valuabledata[$key]['id'] =  $row['id'];
            $valuabledata[$key]['kode'] =  $row['kode'];
            $valuabledata[$key]['nama'] =  $row['nama'];    
            $valuabledata[$key]['rules'] =  $rules;    
            }    
            bb:
        }
        $out = json_encode($valuabledata);
        $header = '"data":';
        return '{ '.$header.$out.' }';
        //return print_r($valuabledata);
    }


    public function get_diagnosis_lv3($val, $val2, $val3)
    {   
        $finder =  json_decode($this->get_diagnosis_lv2($val,$val2));
        $data = array();
        foreach($finder->data as $f)
        {
            $data[] = $f->penyakit;
        }
        $newdata = array(array());
        $key = -1;
        $rules = 0;
        $header = '"data":';
        $finder2 = $this->rule->join('gejala','gejala.id = rule.gejala')->whereIn('penyakit',$data)->orderby('penyakit','ASC')->find();
       
        foreach($finder2 as $row)
        {
            if($row['id'] == $val || $row['id'] == $val2)
            {
                goto a;
            }
            if($rules != $row['kode'])
            {
                $key++;
                $rules = $row['kode'];
                $newdata[$key]['penyakit'] =  $row['penyakit']; 
                $newdata[$key]['id'] =  $row['id'];
                $newdata[$key]['kode'] =  $row['kode'];
                $newdata[$key]['nama'] =  $row['nama'];    
            }    
            a:
        }
        
        $valuabledata = array(array());
        $key = -1;
        $trigger = 0;
        foreach($newdata as $row)
        {
            $key++;
            if($trigger != $row['penyakit'])
            {
                $trigger = $row['penyakit'];   
            }else{
               unset($newdata[$key]);
            }
            
        }
        $data1 = array();
        foreach($newdata as $filter)
        {
            $rules = 0;
            $findingnemo = $this->rule->where('gejala',$val3)->where('penyakit',$filter['penyakit'])->find();
            foreach($findingnemo as $f)
            {
                $findingboni = $this->rule->join('gejala','gejala.id = rule.gejala')->where('gejala',$val)->where('penyakit',$f['penyakit'])->find();
                foreach($findingboni as $roww)
                {
                    $data1[] = $roww['penyakit'];
                }
            }
        }
        $validfinder = $this->rule->join('gejala','gejala.id = rule.gejala')->whereIn('penyakit',$data1)->orderby('gejala','ASC')->find();        
        $key=-1;    
        foreach($validfinder as $row)
            {
            if($row['id'] == $val || $row['id'] == $val2 || $row['id'] == $val3)
            {
                goto bb;
            }
            if($rules != $row['kode'])
            {
            $key++;
            $rules = $row['kode'];
            $valuabledata[$key]['penyakit'] =  $row['penyakit']; 
            $valuabledata[$key]['id'] =  $row['id'];
            $valuabledata[$key]['kode'] =  $row['kode'];
            $valuabledata[$key]['nama'] =  $row['nama'];    
            $valuabledata[$key]['rules'] =  $rules;    
            }    
            bb:
        }
        $out = json_encode($valuabledata);
        $header = '"data":';
        return '{ '.$header.$out.' }';
        //return print_r($valuabledata);
    }

    public function get_diagnosis_lv4($val, $val2, $val3, $val4)
    {   
        $finder =  json_decode($this->get_diagnosis_lv3($val,$val2,$val3));
        $data = array();
        foreach($finder->data as $f)
        {
            $data[] = $f->penyakit;
        }
        $newdata = array(array());
        $key = -1;
        $rules = 0;
        $header = '"data":';
        $finder2 = $this->rule->join('gejala','gejala.id = rule.gejala')->whereIn('penyakit',$data)->orderby('penyakit','ASC')->find();
       
        foreach($finder2 as $row)
        {
            if($row['id'] == $val || $row['id'] == $val2 || $row['id'] == $val3)
            {
                goto a;
            }
            if($rules != $row['kode'])
            {
                $key++;
                $rules = $row['kode'];
                $newdata[$key]['penyakit'] =  $row['penyakit']; 
                $newdata[$key]['id'] =  $row['id'];
                $newdata[$key]['kode'] =  $row['kode'];
                $newdata[$key]['nama'] =  $row['nama'];    
            }    
            a:
        }
        
        $valuabledata = array(array());
        $key = -1;
        $trigger = 0;
        foreach($newdata as $row)
        {
            $key++;
            if($trigger != $row['penyakit'])
            {
                $trigger = $row['penyakit'];   
            }else{
               unset($newdata[$key]);
            }
            
        }
        $data1 = array();
        foreach($newdata as $filter)
        {
            $rules = 0;
            $findingnemo = $this->rule->where('gejala',$val3)->where('penyakit',$filter['penyakit'])->find();
            foreach($findingnemo as $f)
            {
                $findingboni = $this->rule->join('gejala','gejala.id = rule.gejala')->where('gejala',$val)->where('penyakit',$f['penyakit'])->find();
                foreach($findingboni as $roww)
                {
                    $data1[] = $roww['penyakit'];
                }
                $findingboni = $this->rule->join('gejala','gejala.id = rule.gejala')->where('gejala',$val2)->where('penyakit',$f['penyakit'])->find();
                foreach($findingboni as $roww)
                {
                    $data1[] = $roww['penyakit'];
                }
            }
        }
        $validfinder = $this->rule->join('gejala','gejala.id = rule.gejala')->whereIn('penyakit',$data1)->orderby('gejala','ASC')->find();        
        $key=-1;    
        foreach($validfinder as $row)
            {
            if($row['id'] == $val || $row['id'] == $val2 || $row['id'] == $val3 || $row['id'] == $val4)
            {
                goto bb;
            }
            if($rules != $row['kode'])
            {
            $key++;
            $rules = $row['kode'];
            $valuabledata[$key]['penyakit'] =  $row['penyakit']; 
            $valuabledata[$key]['id'] =  $row['id'];
            $valuabledata[$key]['kode'] =  $row['kode'];
            $valuabledata[$key]['nama'] =  $row['nama'];    
            $valuabledata[$key]['rules'] =  $rules;    
            }    
            bb:
        }
        $out = json_encode($valuabledata);
        $header = '"data":';
        return '{ '.$header.$out.' }';
        //return print_r($valuabledata);
    }

    public function get_progress($val1, $val2, $val3, $val4=0, $val5=0, $val6=0, $val7=0)
    {
        $basicdata = array();
        $valid = array();
        $spk = $this->DS($val1, $val2, $val3, $val4, $val5, $val6, $val7);
        $valid['penyakit'] = 0;
        $valid['nilai'] = 0.0001;
        $gejala = array(
            $val1, $val2, $val3, $val4, $val5, $val6, $val7
        );
        foreach($spk as $f)
        {
           if($f['nilai'] > $valid['nilai'])
           {
              $valid['nilai'] = $f['nilai'];
              $valid['penyakit'] = $f['penyakit'];
           } 
        }
        $spk = $this->to_hasil($valid['nilai'],$valid['penyakit'],$gejala);
        $basicdata = $this->penyakit->where('id',$valid['penyakit'])->find();
        $basicdata[0]['nilai'] = round($valid['nilai']*100,3);
        $basicdata[0]['id_hasil'] = $spk;
        $out = json_encode($basicdata);
        $header = '"data":';
        return '{ '.$header.$out.' }';
        //return print_r($gejala[0]);
    }

    

    public function DS($val1, $val2, $val3, $val4=0, $val5=0, $val6=0, $val7=0)
    {
        if($val7!=0)
        {
            $j=7;
        }elseif($val6!=0)
        {
            $j=6;
        }elseif($val5!=0)
        {
            $j=5;
        }elseif($val4!=0){
            $j=4;
        }else{
            $j=3;
        }
        for($i=1; $i<=$j;$i++)
        {
            ${'f'.$i} = $this->gejala->find(${'val'.$i});
            ${'p'.$i} = $this->rule->where('gejala', ${'val'.$i})->find();
            ${'data'.$i} = array(array());
            $length = 0;
            foreach(${'p'.$i} as $a)
            {
                $length++; 
                ${'data'.$i}[0]['penyakit'][] = $a['penyakit']; 
                ${'data'.$i}[0]['length'] = $length;

            }
            ${'data'.$i}[1]['penyakit'] = 0;
            ${'data'.$i}[0]['nilai'] = ${'f'.$i}['nilai'];
            ${'data'.$i}[1]['nilai'] = 1 - ${'f'.$i}['nilai'];
        }

        if($val7!=0)
        {
            $out1 = $this->hitung2($data1,$data2);
            $out2 = $this->hitung2($out1,$data3);
            $out3 = $this->hitung2($out2,$data4);
            $out4 = $this->hitung2($out3,$data5);
            $out5 = $this->hitung2($out4,$data6);
            $out6 = $this->hitung2($out5,$data7);
            return ($out6);
            
        }elseif($val6!=0)
        {
            $out1 = $this->hitung2($data1,$data2);
            $out2 = $this->hitung2($out1,$data3);
            $out3 = $this->hitung2($out2,$data4);
            $out4 = $this->hitung2($out3,$data5);
            $out5 = $this->hitung2($out4,$data6);
            return ($out5);
        }elseif($val5!=0)
        {
            $out1 = $this->hitung2($data1,$data2);
            $out2 = $this->hitung2($out1,$data3);
            $out3 = $this->hitung2($out2,$data4);
            $out4 = $this->hitung2($out3,$data5);
            return ($out4);
        }elseif($val4!=0){
            $out1 = $this->hitung2($data1,$data2);
            $out2 = $this->hitung2($out1,$data3);
            $out3 = $this->hitung2($out2,$data4);
            return ($out3);
        }else{
            $out1 = $this->hitung2($data1,$data2);
            $out2 = $this->hitung2($out1,$data3);
            return ($out2);
        }
        
    }

    public function hasil($val1, $val2, $val3)
    {
        for($i=1; $i<=3;$i++)
        {
            ${'f'.$i} = $this->gejala->find(${'val'.$i});
            ${'p'.$i} = $this->rule->where('gejala', ${'val'.$i})->find();
            ${'data'.$i} = array(array());
            $length = 0;
            foreach(${'p'.$i} as $a)
            {
                $length++; 
                ${'data'.$i}[0]['penyakit'][] = $a['penyakit']; 
                ${'data'.$i}[0]['length'] = $length;

            }
            ${'data'.$i}[0]['nilai'] = ${'f'.$i}['nilai'];
            ${'data'.$i}[1]['nilai'] = 1 - ${'f'.$i}['nilai'];
            ${'data'.$i}[1]['penyakit'] = 0;
        }

        $out1 = $this->hitung2($data1,$data2);
        $out2 = $this->hitung3($out1,$data3);
        $value = $this->to_progress($out2[0]['penyakit']);
        
        //For Data Out
        $value[0]['nilai'] = round($out2[0]['nilai']*100,2).'%';

        $out = json_encode($value);
        $header = '"data":';
        return '{ '.$header.$out.' }';
        //return print_r($value);
    }

    public function to_progress($val1)
    {   
        $data = array();
        $key = 0;
        foreach($val1 as $f)
        {
            $data = $this->penyakit->where('id',$f[0])->find();
            $key++;
        }

        $out = json_encode($data);
        $header = '"data":';
        //return '{ '.$header.$out.' }';
        return ($data);
    }

    public function hitung($data1, $data2)
    {
        
        $calc = array(array());
        
        $no = 0;
        $col = 0;
        $length = 0;
        foreach ($data1 as $p) {
            
            //penyakit Segment
            if($p['penyakit'] != 0)
            {
                $row = 0;
                for($i=0;$i<$p['length'];$i++)
                {
                    foreach($data2[0]['penyakit'] as $z)
                    {
                        if($z==$p['penyakit'][$i])
                        {
                            $calc[$no]['penyakit'][] = $z;
                            $row++;
                        }
                    }
                    
                }
                if(is_null($calc[$col]['penyakit']))
                {
                    $calc[$no]['penyakit'][] = $z;
                    $calc[$no]['length'] = 1;
                }
                
                $a = $p['nilai']*$data2[0]['nilai'];
                $b = $p['nilai']*$data2[1]['nilai'];
                $calc[$no]['nilai'] = $a+$b; 
                $calc[$no]['length'] = $row;
                $no+=1;
                $length++;

            }else{
                foreach($data2[0]['penyakit'] as $z)
                {
                   $calc[$no]['penyakit'][] = $z;
                }
        
                $c = $p['nilai']*$data2[1]['nilai'];
                $calc[$no]['nilai'] = $c; 
                $calc[$no]['length'] = $data2[0]['length'];
                $no+=1;
                $length++;

                $calc[$no]['penyakit'] = 0;
                $d = $p['nilai']*$data2[1]['nilai'];
                $calc[$no]['nilai'] = $d; 
                $calc[$no]['length'] = 1;
                
                $no+=1;
                $length++;
            }
            $trigger = $length;
            $col++;
            //End Calculate
        }   

        $hasil = array(array());
        $no = 0;
        
        foreach ($calc as $e) {
    
            for($i=1;$i<$trigger;$i++)
            {
                if($no==$i){}
                else{
                    if($e['penyakit'] == $calc[$i]['penyakit'])
                    {
                        $unset = array();
                        $calc[$no]['nilai'] = $calc[$no]['nilai'] + $calc[$i]['nilai'];
                        $unset[] = $i;
                    }
                }
            }
            $no++;
        }
        if(isset($unset))
        {
            foreach($unset as $a)
            {
                unset($calc[$a]);
            }
        }

        return $calc;
    }

    public function hitung2($data1, $data2)
    {
        
        $calc = array(array());
        
        $no = 0;
        $col = 0;
        $length = 0;
        $teta = 0;

        foreach($data1 as $p)
        {
                $row = 0;
                if($p['penyakit'] != 0)
                {
                    for($j=0;$j<=1;$j++)
                    {
                        foreach($data1[$col]['penyakit'] as $z)
                        {
                            for($i=0;$i<$data2[0]['length'];$i++)
                            {
                                if($z == $data2[0]['penyakit'][$i])
                                {
                                    $calc[$no]['penyakit'][] = $data2[0]['penyakit'][$i];
                                    $row++;
                                    $calc[$no]['length'] = 1;
                                }
                            }
                        }
                        if(!isset($calc[$no]['penyakit']))
                        {
                            //$calc[$no]['penyakit'] = 1000;
                            //$calc[$no]['length'] = 1;
                        }
                        if($j==0)
                        {
                            if(!isset($calc[$no]['penyakit']))
                            {
                                $nilai = $p['nilai']*$data2[$j]['nilai'];
                              //  $calc[$no]['nilai'] = $nilai;
                                $teta = $teta + $nilai;
                            }else{
                                $nilai = $p['nilai']*$data2[$j]['nilai'];
                                $calc[$no]['nilai'] = $nilai;
                                $no++;
                            }
                        }else{
                            $nilai = $p['nilai']*$data2[$j]['nilai'];
                            $calc[$no]['penyakit'] = $p['penyakit'];
                            $calc[$no]['nilai'] = $nilai;
                            $no++;
                        }
                    }
                //For TETA
                }else{
                    for($j=0;$j<=1;$j++)
                    {
                        if($j==0)
                        {
                            $calc[$no]['penyakit'] = $data2[0]['penyakit'];
                            $nilai = $p['nilai']*$data2[$j]['nilai'];
                            $calc[$no]['nilai'] = $nilai;
                            $calc[$no]['length'] = $data2[0]['length'];
                            $no++;
                        }else{
                            $nilai = $p['nilai']*$data2[$j]['nilai'];
                            $calc[$no]['penyakit'] = 0;
                            $calc[$no]['nilai'] = $nilai;
                            $no++;
                        }
                    }
                }
                
            $col++;
        }
        $faktor = 1 - $teta;
        $counter = count($calc);
        $tmparray = array(array());
        $no = 0;
        $row = 0;
        $j=1;
        $unset = array();
        foreach ($calc as $e) {
            # code...
            $match = 1;
            $skip = 0;
            $j = $row +1;
            if(isset($unset))
            {
                foreach($unset as $a)
                {
                    if($row == $a)
                    {
                        $skip = 1;
                        goto skip;
                    }
                }
            }
            
            for($i=$j;$i<$counter;$i++)
            {
                if($e['penyakit'] != 0)
                {
                        if($calc[$i]['penyakit'] == $e['penyakit'])
                        {
                            $a = $calc[$i]['nilai']/$faktor;
                            $b = $e['nilai'] /$faktor;
                            $tmparray[$no]['penyakit'] = $e['penyakit'];
                            if(!isset($tmparray[$no]['nilai']))
                            {
                                $tmparray[$no]['nilai'] = round($b+$a,3);
                            }else{
                                $tmparray[$no]['nilai'] = round($tmparray[$no]['nilai']+$a,3);
                            }
                            //$tmparray[$no]['length'] = $e['length'];
                            //$tmparray[$no]['benar'] = 'benar';
                            $match = 0;
                            $unset[] = $i;
                        }
                    if($i == $counter-1)
                    {
                        if($match!=0)
                        {
                            $tmparray[$no]['penyakit'] = $e['penyakit'];
                            $tmparray[$no]['nilai'] = round($e['nilai']/$faktor,3);
                            //$tmparray[$no]['length'] = $e['length'];
                            $no++;
                            $row++;
                        }   
                    }
                }else{
                    if($p['penyakit'] == 1000)
                    {
                        goto skip;
                    }else{
                        $tmparray[$no]['penyakit'] = $e['penyakit'];
                        $tmparray[$no]['nilai'] = round($e['nilai']/$faktor,3);
                        $no++;
                        $row++;
                    }
                    
                }
            }
            
            
            skip:
            if($match == 0)
            {
                $no++;
                $row++;
            }
            if($skip == 1)
            {
                $row++;
            }
            if($row+1 == $counter)
            {
                $tmparray[$no]['penyakit'] = $e['penyakit'];
                $tmparray[$no]['nilai'] = round($e['nilai']/$faktor,3);
            }
        }

        return $tmparray;
    }

    public function hitung3($data1, $data2)
    {
        
        
        
        $calc = array(array());
        
        $no = 0;
        $col = 0;
        $length = 0;
        $teta = 0;

        foreach($data1 as $p)
        {
                $row = 0;
                if($p['penyakit'] != 0)
                {
                    for($j=0;$j<=1;$j++)
                    {
                        foreach($data1[$col]['penyakit'] as $z)
                        {
                            for($i=0;$i<$data2[0]['length'];$i++)
                            {
                                if($z == $data2[0]['penyakit'][$i])
                                {
                                    $calc[$no]['penyakit'][] = $data2[0]['penyakit'][$i];
                                    $row++;
                                    $calc[$no]['length'] = 1;
                                }
                            }
                        }
                        if(!isset($calc[$no]['penyakit']))
                        {
                            //$calc[$no]['penyakit'] = 1000;
                            //$calc[$no]['length'] = 1;
                        }
                        if($j==0)
                        {
                            if(!isset($calc[$no]['penyakit']))
                            {
                                $nilai = $p['nilai']*$data2[$j]['nilai'];
                              //  $calc[$no]['nilai'] = $nilai;
                                $teta = $teta + $nilai;
                            }else{
                                $nilai = $p['nilai']*$data2[$j]['nilai'];
                                $calc[$no]['nilai'] = $nilai;
                                $no++;
                            }
                        }else{
                            $nilai = $p['nilai']*$data2[$j]['nilai'];
                            $calc[$no]['penyakit'] = $p['penyakit'];
                            $calc[$no]['nilai'] = $nilai;
                            $no++;
                        }
                    }
                //For TETA
                }else{
                    for($j=0;$j<=1;$j++)
                    {
                        if($j==0)
                        {
                            $calc[$no]['penyakit'] = $data2[0]['penyakit'];
                            $nilai = $p['nilai']*$data2[$j]['nilai'];
                            $calc[$no]['nilai'] = $nilai;
                            $calc[$no]['length'] = $data2[0]['length'];
                            $no++;
                        }else{
                            $nilai = $p['nilai']*$data2[$j]['nilai'];
                            $calc[$no]['penyakit'] = 0;
                            $calc[$no]['nilai'] = $nilai;
                            $no++;
                        }
                    }
                }
                
            $col++;
        }
        $faktor = 1 - $teta;
        $counter = count($calc);
        $tmparray = array(array());
        $no = 0;
        $row = 0;
        $j=1;
        $unset = array();
        foreach ($calc as $e) {
            # code...
            $match = 1;
            $skip = 0;
            $j = $row +1;
            if(isset($unset))
            {
                foreach($unset as $a)
                {
                    if($row == $a)
                    {
                        $skip = 1;
                        goto skip;
                    }
                }
            }
            
            for($i=$j;$i<$counter;$i++)
            {
                if($e['penyakit'] != 0)
                {
                        if($calc[$i]['penyakit'] == $e['penyakit'])
                        {
                            $a = $calc[$i]['nilai']/$faktor;
                            $b = $e['nilai'] /$faktor;
                            $tmparray[$no]['penyakit'] = $e['penyakit'];
                            if(!isset($tmparray[$no]['nilai']))
                            {
                                $tmparray[$no]['nilai'] = round($b+$a,3);
                            }else{
                                $tmparray[$no]['nilai'] = round($tmparray[$no]['nilai']+$a,3);
                            }
                            //$tmparray[$no]['length'] = $e['length'];
                            //$tmparray[$no]['benar'] = 'benar';
                            $match = 0;
                            $unset[] = $i;
                        }
                    if($i == $counter-1)
                    {
                        if($match!=0)
                        {
                            $tmparray[$no]['penyakit'] = $e['penyakit'];
                            $tmparray[$no]['nilai'] = round($e['nilai']/$faktor,3);
                            //$tmparray[$no]['length'] = $e['length'];
                            $no++;
                            $row++;
                        }   
                    }
                }else{
                    if($p['penyakit'] == 1000)
                    {
                        goto skip;
                    }else{
                        $tmparray[$no]['penyakit'] = $e['penyakit'];
                        $tmparray[$no]['nilai'] = round($e['nilai']/$faktor,3);
                        $no++;
                        $row++;
                    }
                    
                }
            }
            
            
            skip:
            if($match == 0)
            {
                $no++;
                $row++;
            }
            if($skip == 1)
            {
                $row++;
            }
            if($row+1 == $counter)
            {
                $tmparray[$no]['penyakit'] = $e['penyakit'];
                $tmparray[$no]['nilai'] = round($e['nilai']/$faktor,3);
            }
        }

        return $tmparray;
    }
    public function hitung4($data1, $data2)
    {
        
        $calc = array(array());
        
        $no = 0;
        $col = 0;
        $length = 0;

        foreach($data1 as $p)
        {
                $row = 0;
                if($p['penyakit'] != 0)
                {
                    for($j=0;$j<=1;$j++)
                    {
                        foreach($data1[$col]['penyakit'] as $z)
                        {
                            for($i=0;$i<$data2[0]['length'];$i++)
                            {
                                if($z == $data2[0]['penyakit'][$i])
                                {
                                    $calc[$no]['penyakit'][] = $data2[0]['penyakit'][$i];
                                    $row++;
                                    $calc[$no]['length'] = 1;
                                }
                            }
                        }
                        if(!isset($calc[$no]['penyakit']))
                        {
                            $calc[$no]['penyakit'] = 0;
                            $calc[$no]['length'] = 1;
                        }
                        if($j==0)
                        {
                            $nilai = $p['nilai']*$data2[$j]['nilai'];
                            $calc[$no]['nilai'] = $nilai;
                            $no++;
                        }else{
                            $nilai = $p['nilai']*$data2[$j]['nilai'];
                            $calc[$no]['penyakit'] = $p['penyakit'];
                            $calc[$no]['nilai'] = $nilai;
                            $no++;
                        }
                    }
                //For TETA
                }else{
                    for($j=0;$j<=1;$j++)
                    {
                        if($j==0)
                        {
                            $calc[$no]['penyakit'] = $data2[0]['penyakit'];
                            $nilai = $p['nilai']*$data2[$j]['nilai'];
                            $calc[$no]['nilai'] = $nilai;
                            $calc[$no]['length'] = $data2[0]['length'];
                            $no++;
                        }else{
                            $nilai = $p['nilai']*$data2[$j]['nilai'];
                            $calc[$no]['penyakit'] = 0;
                            $calc[$no]['nilai'] = $nilai;
                            $no++;
                        }
                    }
                }
                
            $col++;
        }
        
        $counter = count($calc);
        $tmparray = array(array());
        $no = 0;
        $row = 0;
        $j=1;
        $unset = array();
        foreach ($calc as $e) {
            # code...
            $match = 1;
            $skip = 0;
            $j = $row +1;
            if(isset($unset))
            {
                foreach($unset as $a)
                {
                    if($row == $a)
                    {
                        $skip = 1;
                        goto skip;
                    }
                }
            }
            for($i=$j;$i<$counter;$i++)
            {
                if($e['penyakit'] != 0 )
                {
                        if($calc[$i]['penyakit'] == $e['penyakit'])
                        {
                            $a = $calc[$i]['nilai'];
                            $tmparray[$no]['penyakit'] = $e['penyakit'];
                            if(!isset($tmparray[$no]['nilai']))
                            {
                                $tmparray[$no]['nilai'] = $e['nilai']+$a;
                            }else{
                                $tmparray[$no]['nilai'] = $tmparray[$no]['nilai']+$a;
                            }
                            $tmparray[$no]['length'] = $e['length'];
                            $match = 0;
                            $unset[] = $i;
                        }
                    if($i == $counter-1)
                    {
                        if($match!=0)
                        {
                            $tmparray[$no]['penyakit'] = $e['penyakit'];
                            $tmparray[$no]['nilai'] = $e['nilai'];
                            $tmparray[$no]['length'] = $e['length'];
                            $no++;
                            $row++;
                        }   
                    }
                }else{
                    $tmparray[$no]['penyakit'] = $e['penyakit'];
                    $tmparray[$no]['nilai'] = $e['nilai'];
                    $no++;
                    $row++;
                }
            }
            skip:
            if($match == 0)
            {
                $no++;
                $row++;
            }
            if($skip == 1)
            {
                $row++;
            }
            if($row+1 == $counter)
            {
                $tmparray[$no]['penyakit'] = $e['penyakit'];
                $tmparray[$no]['nilai'] = $e['nilai'];
            }
        }

        return $tmparray;
    }

    public function save()
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'nama'        => 'required|max_length[50]',
            'kode'      => 'required|max_length[5]',
            'nilai'    => 'required|max_length[25]'
        ];
         
        if($this->validate($rules)){
            $model = new GejalaModel();
            $data = [
                'nama'         => $this->request->getPost('nama'),
                'kode'     => $this->request->getPost('kode'),
                'nilai' => $this->request->getPost('nilai'),

            ];
            $model->save($data);

            return redirect()->to('/gejala');
        }else{
            $data['title'] = "Gejala";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            $data['error'] = '';
            foreach($data['validation']->getErrors() as $e)
            {
                $data['error'] .= $e.'<br>';
            }
            echo view('submenu/gejala', $data); 
        }
    }

    public function update($id)
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'nama'        => 'required|max_length[50]',
            'kode'      => 'required|max_length[5]',
            'nilai'    => 'required|max_length[25]'
        ];
         
        if($this->validate($rules)){
            $model = new GejalaModel();
            $data = [
                'nama'  => $this->request->getPost('nama'),
                'kode'  => $this->request->getPost('kode'),
                'nilai' => $this->request->getPost('nilai'),
                'id' => $id,
            ];
            
            $model->save($data);

            return redirect()->to('/gejala');
        }else{
            $data['title'] = "Gejala";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            $data['error'] = '';
            foreach($data['validation']->getErrors() as $e)
            {
                $data['error'] .= $e.'<br>';
            }
            echo view('submenu/gejala', $data); 
        }
    }

    public function delete($id)
    {
        $this->gejala->delete($id);

        return redirect()->to('/gejala');;
    }

    public function json_update($val)
    {
        $data = DataTables::use('gejala')
        ->where(['id' => $val])
        ->make(TRUE);
        return print_r($data);
    }

    public function to_hasil($nilai, $penyakit, $gejala = array())
    {
        $query = $this->hasil->select('MAX(id_hasil) AS MAX')->first();
        if($query['MAX']>0)
        {
            $max = $query['MAX'] + 1;
        }else{
            $max = 1;
        }

        $data = [
            'nilai'  => $nilai,
            'id_penyakit' => $penyakit,
            'id_hasil' => $max,
        ];
        
        $model = new HasilModel();
        $model->insert($data);
        
        $model = new DetailHasilModel();
        foreach ($gejala as $f)
        {
            $data = [
                'id_gejala'  => $f,
                'id_hasil' => $max,
            ];
            $model->save($data);
        }

        return $max;
    }

    public function print($id)
    {
        $finder = $this->hasil->find($id);
        $key = $this->penyakit->find($finder['id_penyakit']);
        
        $this->data['penyakit'] = "Kekurangan ".$key['nama'];
        $this->data['foto'] = $key['foto'];
        $this->data['solusi'] = $key['solusi'];
        $this->data['fungsi'] = $key['fungsi'];
        $this->data['kode'] = $key['kode'];
        $this->data['title'] = "Cetak Hasil";
        echo view('public/print', $this->data);   
    }

    public function cari_penyakit($val1, $val2=0, $val3=0, $val4=0, $val5=0, $val6=0, $val7=0)
    {   
        if($val7!=0)
        {
            $j=7;
        }elseif($val6!=0)
        {
            $j=6;
        }elseif($val5!=0)
        {
            $j=5;
        }elseif($val4!=0){
            $j=4;
        }elseif($val3!=0){
            $j=3;
        }elseif($val2!=0){
            $j=2;
        }else{
            $j=1;
        }
        $gejala = array();
        for($i=1; $i<=$j;$i++)
        {
            $gejala[$i] = ${'val'.$i};
        }

        for($i=1; $i<=$j;$i++)
        {
            if($i==1)
            {
                ${'newdata'.$i} = array(array());
                $finder =  $this->rule->orderby('penyakit', 'ASC')->where('gejala', ${'val'.$i})->find();
                $data = array();
                foreach($finder as $f)
                {
                    ${'penyakit'.$i}[] = $f['penyakit'];
                }
                $key = -1;
                $rules = 0;
                $header = '"data":';
                $finder2 = $this->rule->join('gejala','gejala.id = rule.gejala')->whereIn('penyakit',${'penyakit'.($i)})->orderby('gejala','ASC')->find();
            
                foreach($finder2 as $row)
                {
                    if($row['id'] == ${'val'.$i})
                    {
                        goto a;
                    }
                    if($rules != $row['kode'])
                    {
                        $key++;
                        $rules = $row['kode'];
                        ${'newdata'.$i}[$key]['id'] =  $row['id'];
                        ${'newdata'.$i}[$key]['kode'] =  $row['kode'];
                        ${'newdata'.$i}[$key]['nama'] =  $row['nama'];    
                    }    
                    a:
                }
            }else{
                ${'newdata'.$i} = array(array());
                $finder =  $this->rule->orderby('penyakit', 'ASC')->whereIn('penyakit',${'penyakit'.($i-1)})->where('gejala', ${'val'.$i})->find();
                $data = array();
                foreach($finder as $f)
                {
                    ${'penyakit'.$i}[] = $f['penyakit'];
                }
                $key = -1;
                $rules = 0;
                $header = '"data":';
                $finder2 = $this->rule->join('gejala','gejala.id = rule.gejala')->whereIn('penyakit',${'penyakit'.($i)})->orderby('gejala','ASC')->find();
            
                foreach($finder2 as $row)
                {
                    for($k=1;$k<=$j;$k++)
                    {
                        if($row['id'] == ${'val'.$k})
                        {
                            goto b;
                        }
                    }
                    if($rules != $row['kode'])
                    {
                        $key++;
                        $rules = $row['kode'];
                        ${'newdata'.$i}[$key]['id'] =  $row['id'];
                        ${'newdata'.$i}[$key]['kode'] =  $row['kode'];
                        ${'newdata'.$i}[$key]['nama'] =  $row['nama'];    
                    }    
                    b:
                }
                if(empty(${'newdata'.$i}[0]))
                {
                    ${'newdata'.$i}[0]['id'] = "0";
                }
            }
        }
        
        
        $out = json_encode(${'newdata'.$i-1});
        $header = '"data":';
        return '{ '.$header.$out.' }';
        //return print_r(${'newdata'.$i-1});
    }
}

