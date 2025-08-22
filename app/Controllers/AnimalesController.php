<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\Animales;

class AnimalesController extends BaseController
{
    public function index()
    {
        $animal = new Animales();
        $datos['animales']=$animal->orderBy('id','ASC')->findAll();
        $datos['header']=view('layouts/header');
        $datos['sidebar']=view('layouts/sidebar');
        $datos['footer'] =view('layouts/footer');
        return view('animales/listar', $datos);
    }

    public function crear()
    {
        $datos['header']=view('layouts/header');
        $datos['sidebar']=view('layouts/sidebar');
        $datos['footer'] =view('layouts/footer');
        return view('animales/crear', $datos);
    }
    public function guardar(){
        $animal=new animales();
        $nombre=$this->request->getVar('nombre');
        $tipo=$this->request->getVar('tipo');
        $color=$this->request->getVar('color');
        $genero=$this->request->getVar('genero');
        if($expediente=$this->request->getFile('expediente')){
            $expediente->move('../public/uploads',$expediente->getName());
            $registro=[
            'nombre'=>$nombre,
            'tipo'=>$tipo,
            'color'=>$color,
            'genero'=>$genero,
            'expediente'=>$expediente->getName()
        ];
        $animal->insert($registro);
        return redirect()->to(base_url('animales'));
        }
    }
}