
<div class="content-wrapper">
  <div class="content">

    <div id="contenedor"> 
     <ul class="nav nav-pills">
     <li class="active"><a data-toggle="tab" href="#home">Password Estudiantes <i class="fa fa-lock" style="font-size:24px"></i></a></li>
     <li><a data-toggle="tab"  id="op1" href="#menu1">Password Docentes <i class="fa fa-lock" style="font-size:24px"></i></a></li>
      <li><a data-toggle="tab" id="op2" href="#menu2">Password Usuarios <i class="fa fa-lock" style="font-size:24px"></i></a></li>
  </ul>

<div class="tab-content">
 <div id="home" class="tab-pane fade in active">
    <div class="box">
     <div class="row">
      <div class="col-md-12">
        <label>Restaurar password de estudiantes matriculados</label>
          <p class="help-block">
           Digite identidad o nombre del estudiante a buscar
          </p>
     
      <input type="text" id="estudiante" name="estudiante" class="form-control" placeholder="Buscar Estudiantes...." autocomplete="off" autofocus="" data-toggle="tooltip" title="Ingrese información de búsqueda" onkeyup="BusquedapassEstudiantes()";>
       <div class="input-group-btn">
       
      </div>
</div>

</div>
</div>


<div class="col-md-12" id="resultado_estudiantes">
  
 
</div>
  


</div>

<div id="menu1" class="tab-pane fade"> 
  <div class="box">
     <div class="row">
     <div class="col-md-12">
        <label>Restaurar password de docentes</label>
         <p class="help-block">
           Digite nombre del docente a buscar
         </p>
     
  <input type="text" id="txtdocente" name="txtdocente" class="form-control" placeholder="Buscar Docentes...." autocomplete="off" autofocus="" data-toggle="tooltip" title="Ingrese información de búsqueda" onkeyup="BusquedaDocentes()";>
  
  </div>


</div>
</div>
  

<div class="col-md-12" id="resultado_docentes">
  
 
</div>

  
</div>


<div id="menu2" class="tab-pane fade"> 
   <div class="box">
    <div class="row">
     <div class="col-md-12">
       <label>Restaurar password de usuarios del sistema</label>
         <p class="help-block">
          Digite el nombre del usuario del sistema que desea búscar
         </p>
             <input type="text" id="txtusuario" name="txtusuario" class="form-control" placeholder="Buscar Usuarios...." autocomplete="off" autofocus="" data-toggle="tooltip" title="Ingrese información de búsqueda" onkeyup="BusquedaUsuarios()";>
   
</div>
</div>



</div>
</div>
<div class="col-md-12" id="resultado_usuarios">

</div>
</div>



<!-- Modal para la actualziaciones de password-->
<div id="ModalRestaurarPassword" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Restaurar Password Estudiante</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <input type="hidden" name="txtRegistroPerfil" id="txtRegistroPerfil" value="" >
          <input type="hidden" name="txtRidinscripcion" id="txtRidinscripcion"  value="" >
             <div class="col-md-12">
            <label for="identidad">Identidad:</label> 
            <input type="text" name="txtRegistroIdentidad" id="txtRegistroIdentidad" class="form-control text-uppercase input-sm" readonly="">
          </div>



          <div class="col-md-12">
            <label for="nombre">Nombres:</label> 
            <input type="text" name="txtRegistroNombre" id="txtRegistroNombre" class="form-control text-uppercase input-sm" readonly="">
          </div>

         
          <div class="col-md-12">
            <label for="apellido">Apellidos:</label> 
            <input type="text" name="txtRegistroApellido" id="txtRegistroApellido" class="form-control text-uppercase input-sm" readonly="">
          </div>

          <div class="col-md-12">
            <label for="email">Email:</label> 
            <input type="text" name="txtRegistroEmail" id="txtRegistroEmail" class="form-control text-uppercase input-sm" readonly="">
          </div>
        
         <div class="col-md-12">
            <label for="password">Password:</label> 
            <input type="text" name="txtRegistroPassword"     id="txtRegistroPassword" class="form-control text-uppercase input-sm" readonly="">
          </div>

        </div>
      </div>
      <div class="modal-footer">
       <button type="button" class="btn btn-danger" data-dismiss="modal" >Cancelar</button>
       <button type="button" class="btn btn-primary" onclick="RestaurarpassEstudiante();">Guardar</button>
      </div>
    </div>
  </div>
</div>




<!-- Modal para la actualziaciones de usuarios-->
<div id="Modalusuario" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Restaurar Password Usuario</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <input type="hidden" name="txtRcodigo" id="txtRcodigo"  value="" >
             <div class="col-md-12">
            <label for="identidad">Identidad:</label> 
            <input type="text" name="txtRidentidad" id="txtRidentidad" class="form-control text-uppercase input-sm" readonly="">
           </div>



          <div class="col-md-12">
            <label for="nombre">Nombres:</label> 
            <input type="text" name="txtRnombre" id="txtRnombre" class="form-control text-uppercase input-sm" readonly="">
          </div>

       
          <div class="col-md-12">
            <label for="email">Email:</label> 
            <input type="text" name="txtRemail" id="txtRemail" class="form-control text-uppercase input-sm" readonly="">
          </div>
        

          <div class="col-md-12">
            <label for="email">Perfil:</label> 
            <input type="text" name="txtRperfil" id="txtRperfil" class="form-control text-uppercase input-sm" readonly="">
          </div>

         <div class="col-md-12">
            <label for="password">Password:</label> 
            <input type="text" name="txtRpassword"     id="txtRpassword" class="form-control text-uppercase input-sm" readonly="">
          </div>

        </div>
      </div>
      <div class="modal-footer">
       <button type="button" class="btn btn-danger" data-dismiss="modal" >Cancelar</button>
       <button type="button" class="btn btn-primary" onclick="RestaurarpassUsuario();">Guardar</button>
      </div>
    </div>
  </div>
</div>




<!-- Modal para la actualziaciones de docente-->
<div id="Modaldocente" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Restaurar password docente</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <input type="hidden" name="txtDcodigo" id="txtDcodigo"  value="" >
             <div class="col-md-12">
            <label for="identidad">Identidad:</label> 
            <input type="text" name="txtDidentidad" id="txtDidentidad" class="form-control text-uppercase input-sm" readonly="">
           </div>



          <div class="col-md-12">
            <label for="nombre">Nombres:</label> 
            <input type="text" name="txtDnombre" id="txtDnombre" class="form-control text-uppercase input-sm" readonly="">
          </div>



          <div class="col-md-12">
            <label for="apellido">Apellidos:</label> 
            <input type="text" name="txtDapellido" id="txtDapellido" class="form-control text-uppercase input-sm" readonly="">
          </div>


       
          <div class="col-md-12">
            <label for="email">Email:</label> 
            <input type="text" name="txtDemail" id="txtDemail" class="form-control text-uppercase input-sm" readonly="">
          </div>
        

          <div class="col-md-12">
            <label for="email">Perfil:</label> 
            <input type="text" name="txtDperfil" id="txtDperfil" class="form-control text-uppercase input-sm" readonly="">
          </div>

         <div class="col-md-12">
            <label for="password">Password:</label> 
            <input type="text" name="txtDpassword" id="txtDpassword" class="form-control input-sm" placeholder="Nueva contraseña">
          </div>

        </div>
      </div>
      <div class="modal-footer">
       <button type="button" class="btn btn-danger" data-dismiss="modal" >Cancelar</button>
       <button type="button" class="btn btn-primary" onclick="RestaurarpassDocente();">Guardar</button>
      </div>
    </div>
  </div>
</div>


</div>

<script src="javascripts/gestionarinarestaurarpassword.js"></script>

