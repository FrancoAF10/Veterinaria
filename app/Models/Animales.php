<?php

namespace App\Models;
use CodeIgniter\Model;

class animales extends Model{
  protected $table = "ANIMALES";
  protected $primaryKey = "id";
  protected $allowedFields = ['nombre','tipo','color','genero','expediente'];
}