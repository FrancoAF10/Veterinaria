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
        $animal=new Animales();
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

    public function editar($id=null){
        $animal= new Animales();

        $datos['header']=view('layouts/header');
        $datos['sidebar']=view('layouts/sidebar');
        $datos['footer']=view('layouts/footer');
        $result=$animal->where('id',$id)->first();

        if(!$result){
            return $this->response->redirect(base_url('animales'));
        }else{
            $datos['animal']=$result;
            return view ('animales/editar',$datos);
        }
    }

    public function actualizar(){
        $animal=new Animales();

        $datos=[
            'nombre'=>$this->request->getVar('nombre'),
            'tipo'=>$this->request->getVar('tipo'),
            'color'=>$this->request->getVar('color'),
            'genero'=>$this->request->getVar('genero')
        ];
            $id=$this->request->getVar('id');
            $animal->update($id,$datos);

            $validacion=$this->validate([
                'expediente'=>[
                    'uploaded[expediente]',
                    'mime_in[expediente,application/pdf]',
                    'max_size[expediente,1024]'
                ]
                ]);
            if($validacion){
                if($pdf=$this->request->getFile('expediente')){
                    if($pdf->isValid()&& !$pdf->hasMoved()){
                        $datosAnimal=$animal->find($id);
                        $rutaAnterior='../public/uploads/' . $datosAnimal['expediente'];
                        if(file_exists($rutaAnterior)){
                            unlink($rutaAnterior);
                        }
                        $nuevoNombre=$pdf->getName();
                        $pdf->move('../public/uploads/',$nuevoNombre);
                        $animal->update($id,['expediente'=>$nuevoNombre]);
                    }
                }
            }
        return $this->response->redirect(base_url('animales'));
    }

    public function eliminar($id=null){
        $animal=new Animales();
        $datoVeterinaria=$animal->where('id',$id)->first();
        $rutapdf='../public/uploads/' .$datoVeterinaria['expediente'];

        if(file_exists($rutapdf)){unlink($rutapdf);}

        $animal->where('id',$id)->delete($id);
        return $this->response->redirect(base_url('animales'));
    }

    public function listarcatalogo(){
        $animal=new Animales();
        $datos['animales']=$animal->findAll();
        $datos['header']=view('layouts/header');
        $datos['sidebar']=view('layouts/sidebar');
        $datos['footer']=view('layouts/footer');
        return view('animales/catalogo', $datos);
    }
}