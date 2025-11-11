<div class="content-wrapper"><br>
    <div class="col-xs-12">
        <div class="box">
            <div class="row">
                <div class="col-md-11">
                    <div class="box-header">
                        <h1 class="box-title"><B>Información EDTH:</B></h1>
                    </div>
                </div>
             </div>
           <div class="box-body">
           <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#home">Información EDTH</a></li>
            <li><a data-toggle="tab" href="#menu1">Parametros Evaluación</a></li>
            <li><a data-toggle="tab" href="#menu2">Logo</a></li>
          </ul>

<div class="tab-content">
  <div id="home" class="tab-pane fade in active">
      <div class="row">
      <div class="col-md-6 col-xs-12">

          <label>Nit:</label>
          <input type="hidden" name="id_plantel" id="id_plantel" name="id_plantel" value="">    
          <input type="number" name="nit_plantel" id="nit_plantel" class="form-control" data-toggle="tooltip" title="Ingrse Nit de la institución" value="">          
      </div>
      
      <div class="col-md-3 col-xs-12">
        <label>Nombre Institución</label>
          <input type="text" name="nombre_plantel" id="nombre_plantel" class="form-control" data-toggle="tooltip" title="Ingrse nombre del plantel"  value="">          
      </div>

       <div class="col-md-3 col-xs-12">
        <label>Nombre Corto</label>
          <input type="text" name="nombre_corto" id="nombre_corto" class="form-control"  data-toggle="tooltip" title="Ingrse nombre corto" value="">          
      </div>

    </div>

    <div class="row">
       <div class="col-md-6 col-xs-12">
          <label>Dirección:</label>
          <input type="text" name="direccion_plantel" id="direccion_plantel" class="form-control" data-toggle="tooltip" title="Dirección de ubicación" value="">          
      </div>

       <div class="col-md-6 col-xs-12">
          <label>Ciudad/municipio:</label>
          <input type="text" name="ciudad_plantel" id="ciudad_plantel" class="form-control" data-toggle="tooltip" title="Ciudad de ubicación" value="">          
       </div>
    </div>   
   
    <div class="row"> 

       <div class="col-md-3 col-xs-12">
          <label>Teléfono 1:</label>
          <input type="text" name="telefono_plantel1" id="telefono_plantel1" class="form-control" data-toggle="tooltip" title="Teléfono"  value="">          
       </div>

        <div class="col-md-3 col-xs-12">
          <label>Teléfono 2:</label>
          <input type="text" name="telefono_plantel2" id="telefono_plantel2" class="form-control" data-toggle="tooltip" title="Telélfono"  value="">          
       </div>

        <div class="col-md-6 col-xs-12">
          <label>Correo eléctronico:</label>
          <input type="text" name="correo_plantel" id="correo_plantel" class="form-control" data-toggle="tooltip" title="Correo electrónico" value="">          
        </div>

      </div>
       
      <div class="row">
       <div class="col-md-3">
          <label>Rector(a):</label>
          <input type="text" name="rector_plantel" id="rector_plantel" class="form-control" data-toggle="tooltip" title="Nombre del rector(a)" value="">          
       </div>
       <div class="col-md-3">
          <label>Coordinador(a):</label>
          <input type="text" name="coordinador_plantel" id="coordinador_plantel" class="form-control" data-toggle="tooltip" title="Nombre coordinador(a)" value="">          
        </div>
         <div class="col-md-6">
          <label>Secretario(a):</label>
          <input type="text" name="secretario_plantel" id="secretario_plantel" class="form-control" data-toggle="tooltip" title="Nombre secretario(a)" value="">          
        </div>
    </div>

    <div class="row">
       <div class="col-md-12 col-xs-12">
       <hr>         
      </div>
    </div>

 <div clas="row">
    <div class="panel-footer">
   <button type="button" class="btn btn-primary" onclick="RegistrarPlantel();">
   Registrar Información</button>
  </div>
   </div>
  </div>

 <div id="menu1" class="tab-pane fade">
 
   <div clas="row">
      <div class="row">
      <div class="col-md-2 col-xs-12">

      <label>Nit:</label><br>
          <span id="Pnit"></span>          
      </div>
      
      <div class="col-md-3 col-xs-12">
        <label>Nombre Institución:</label><br>
          <span id="Pnombre"></span>                
      </div>

       <div class="col-md-3 col-xs-12">
        <label>Nombre Corto:</label><br>
         <span id="Pnombre_corto"></span>          
      </div>

       <div class="col-md-2 col-xs-12">
        <label>Ciudad:</label><br>
         <span id="Pciudad"></span>          
      </div>
   

    </div>
 </div> 

 <div class="row">
     <div class="col-md-12 col-xs-12"><hr></div>
 </div>


      <div class="row"> 
        <div class="col-md-2">
          <label>Nota máxima:</label>
          <input type="text" name="plantel_nota_maxima" id="plantel_nota_maxima" class="form-control" data-toggle="tooltip" title="Nota máxima de evaluación" value="" maxlength="3">          
        </div>

        <div class="col-md-2">
          <label>Nota mínima:</label>
          <input type="text" name="plantel_nota_aprobada" id="plantel_nota_aprobada" class="form-control" data-toggle="tooltip" title="Nota mínima para aprobar" value="" maxlength="3">          
        </div>

        <div class="col-md-1">
          <label>% Nota:</label>
          <input type="text" name="porcentaje_aprobado" id="porcentaje_aprobado" class="form-control" data-toggle="tooltip" title="% nota mínima " value="" maxlength="3" readonly="">          
        </div>

        <div class="col-md-2">
          <label>Minímo estudiantes:</label>
          <input type="text" name="cantidad_minima" id="cantidad_minima" class="form-control" data-toggle="tooltip" title="Cantidad mínima de estudiantes para crear un curso" value="" maxlength="">          
        </div>
    </div>
 
   <div class="row">
    <div class="col-md-12 col-xs-12"><hr></div>
   </div>

    <div class="row">
     <div class="col-md-3 col-xs-12">
         <label>Concepto Evaluación:</label>
         <select name="Desempeno" id="Desempeno" class="form-control" data-toggle="tooltip" title="Seleccione Concepto">
             <option value="">Seleccione..</option>
             <option value="DESEMPEÑO">DESEMPEÑO</option>
          </select>
     </div>
 
     <div class="col-md-1 col-xs-12">
         <label>%:</label>
         <input type="text" name="Pdes" id="Pdes" maxlength="2"  class="form-control" data-toggle="tooltip" title="Ingrese valor">
     </div>

     <div class="col-md-1 col-xs-12">
         <label>Equivalente:</label>
         <input type="text" name="Pdese" id="Pdese" maxlength="2"  class="form-control"  data-toggle="tooltip" title="% Equivalente" readonly="">
     </div>

       <div class="col-md-2 col-xs-12">
         <label>Nota Equivalente:</label>
         <input type="text" name="Dnota" id="Dnota" maxlength="2"  class="form-control"  data-toggle="tooltip" title="Nota Equivalente" readonly="">
     </div>

    </div>


   <div class="row">
     <div class="col-md-3 col-xs-12">
         <label>Concepto Evaluación:</label>
         <select name="Producto" id="Producto" class="form-control" data-toggle="tooltip" title="Seleccione Concepto">
             <option value="">Seleccione..</option>
             <option value="PRODUCTO">PRODUCTO</option>
          </select>
     </div>
 
     <div class="col-md-1 col-xs-12">
         <label>%:</label>
         <input type="text" name="Ppro" id="Ppro" maxlength="2"  class="form-control" data-toggle="tooltip" title="Ingrese valor">
     </div>

     <div class="col-md-1 col-xs-12">
         <label>Equivalente:</label>
         <input type="text" name="Pproe" id="Pproe" maxlength="2"  class="form-control" data-toggle="tooltip" title="% Equivalente" readonly="">
     </div>

      <div class="col-md-2 col-xs-12">
         <label>Nota Equivalente:</label>
         <input type="text" name="Pnota" id="Pnota" maxlength="2"  class="form-control" data-toggle="tooltip" title="Nota Equivalente" readonly="">
     </div>

    </div>

    <div class="row">
     <div class="col-md-3 col-xs-12">
         <label>Concepto Evaluación:</label>
         <select name="Conocimiento" id="Conocimiento" class="form-control" title="Seleccione Concepto">
             <option value="">Seleccione..</option>
             <option value="CONOCIMIENTO">CONOCIMIENTO</option>
          </select>
     </div>
 
     <div class="col-md-1 col-xs-12">
         <label>%:</label>
         <input type="text" name="Pcon" id="Pcon" maxlength="2"  class="form-control" title="Ingrese valor">
     </div>

     <div class="col-md-1 col-xs-12">
         <label>Equivalente:</label>
         <input type="text" name="Pcone" id="Pcone" maxlength="2"  class="form-control" title="% Equivalente" readonly="">
     </div>

      <div class="col-md-2 col-xs-12">
         <label>Nota Equivalente:</label>
         <input type="text" name="Cnota" id="Cnota" maxlength="2"  class="form-control" title="Nota Equivalente" readonly="">
     </div>


    </div>
 
 

  <div class="row">
     <div class="col-md-12 col-xs-12"><hr></div>
  </div>

   <div clas="row">
    <div class="panel-footer">
   <button type="button" class="btn btn-primary" onclick="RegistrarParametros();">
   Registrar Información</button>
  </div>
   </div>
 </div>

<div id="menu2" class="tab-pane fade"> 
   <div clas="row">
   </div>
 </div>








 </div>
 </div>
</div>



<div id="Modalparametros" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Adicionar conceptos</h4>
      </div>
      <div class="modal-body">
      <form id="Registra-Concepto" method="POST">
        <div class="row">
            <div class="col-md-12">
           <label for="concepto">Nombre Concepto:</label> 
            <select name="Pconcepto" id="Pconcepto" class="form-control">
             <option value="">Seleccione..</option>
             <option value="DESEMPEÑO">DESEMPEÑO</option>
             <option value="CONOCIMIENTO">CONOCIMIENTO</option>
             <option value="PRODUCTO">PRODUCTO</option>
             
           </select>
          </div>

           <div class="col-md-12">
           <label for="porcentaje">Porcentaje:</label> 
           <input type="hidden" name="sumpor" id="sumpor">
           <input type="hidden" name="cancon" id="cancon">
           <input type="text" name="Pporcentaje" id="Pporcentaje" class="form-control text-uppercase" autofocus="">
          </div>

        </div>
      </form>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger pull-left" data-dismiss="modal" >Cancelar</button>
                <button type="button"  class="btn btn-primary" onclick="RegistrarConcepto();">Guardar</button>
            </div>
      </div>
    </div>
  </div>
</div>

<script src="javascripts/gestionarplantel.js"></script>