<?= $header; ?>
<div class="d-flex">
  <?= $sidebar?>
<div class="container">
  <div class="my-2">
    <h4>Animales registrados</h4>
    <a href="<?= base_url("animales/crear");?>">Registrar</a>
    </div>
<div class="table-responsive">
<table class="table table-sm table-bordered">
  <colgroup>
<col width="10%">
<col width="20%">
<col width="10%">
<col width="10%">
<col width="10%">
<col width="30%">
<col width="10%">
</colgroup>
  <thead>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Tipo</th>
      <th>Color</th>
      <th>Genero</th>
      <th colspan="2" class="text-center">Expediente</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($animales as $animal): ?>
    <tr class="align-middle">
      <td><?=$animal['id']?></td>
      <td><?=$animal['nombre']?></td>
      <td><?=$animal['tipo']?></td>
      <td><?=$animal['color']?></td>
      <td><?=$animal['genero']?></td>
      <td><?=$animal['expediente']?></td>
      <td>
        
        <a href="<?= base_url('uploads/') . $animal['expediente']?>" target="_blank" class="btn btn-sm btn-primary" >VER PDF</a>
      </td>
      <td class="text-center"> 
        <a href="<?= base_url('animales/eliminar/').$animal['id']?>" class="btn btn-sm btn-danger">Eliminar</a>
        <a href="<?= base_url('animales/editar/')  .$animal['id']?>" class="btn btn-sm btn-info">Editar</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
</div>
</div>
<?=$footer; ?>