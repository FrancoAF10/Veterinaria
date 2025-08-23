
<aside class="sidebar bg-light p-3">
    <ul class="nav flex-column">
<div class="accordion" id="accordionSidebar">
  <!-- Grupo 1 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button collapsed w-100" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
        Animales
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse"aria-labelledby="headingOne" data-bs-parent="#accordionSidebar">
      <div class="accordion-body p-0">
        <ul class="list-group list-group-flush">
          <li class="list-group-item"><a href="<?= base_url("animales");?>" class="d-block text-decoration-none">📋 listado</a></li>
        </ul>
      </div>
    </div>
    <div id="collapseOne" class="accordion-collapse collapse"aria-labelledby="headingOne" data-bs-parent="#accordionSidebar">
      <div class="accordion-body p-0">
        <ul class="list-group list-group-flush">
          <li class="list-group-item"><a href="<?= base_url("animales/listarcatalogo");?>" class="d-block text-decoration-none">📋 Catalogo PDF</a></li>
        </ul>
      </div>
    </div>
  </div>
    </ul>
</aside>