# Proyecto Veterinaria-CRUD
Aplicación crud para gestión de animales en una veterinaria.    
## Requisitos para abrir el proyecto
-[Laragon]
-[Composer]
-[Git]
-[Visual studio Code]
-[HeidiSQL(opcional ya que viene en laragon)]
## PASOS PARA SU INSTALACIÓN

1. Primero a la carpeta de laragon, hacemos click derecho y seleccionamos git bash here.
2. Luego dentro de git ingresamos el siguiente codigo: git clone (Url del proyecto(github))
3. Al haber clonado el repositorio dentro de nuestra carpeta procedemos a abrir la apk laragon
4. abrimos la terminal e ingresamos a la terminal de laragon, para eso nos ubicamos dentro de nuestro proyecto e ingresamos el siguiente codigo: composer install.
5. Todo ello para instalar als dependencias, crear la carpeta vendor y preparar el autoload.
6. luego abrimos nuestro proyecto con el siguiente codigo: code .
7. se abrira automaticamente nuestro proyecto dentro de visual studio a lo cual ingresaremos a nuestra carpeta database, si se tiene una extension de database oracle podemos ejecutar el script sql alli mismo, en todo caso si no, se abre la base de datos dentro de laragon la cual nos llevara a una ventana de heidiSQL donde crearemos nuestra conexión y crearemos nuestra base de datos con nuestra respectiva tabla y le ingresaremos un registro.
8. luego de ello pasamos a revisar el archivo "env" el cual debe ser renombrado a ".env" para que pueda acceder a nuestra abse de datos.

## USO 
9. Por ultimo, abrimos nuestro navegador e inresamos la siguiente URL: "https://veterinaria.test/animales" para ingresar al listar, de igual manera dara acceso a las demas funciones, crear, editar, eliminar como tambien a visualizar el catalogo de pdf.

