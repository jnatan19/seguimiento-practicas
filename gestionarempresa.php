<?php session_start()?>

<div class="content-wrapper">
  <div class="col-xs-12">
    <div class="box">
      <div class="row">
        <div class="col-md-12">
          <div class="box-header">
              <h1 class="box-title"><B>Gestionar Empresa: </B></h1>
          </div><!--1-->
        </div><!--2-->
      </div> <!--3-->
      <div class="box-body">
          <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#home">Información de la empresa</a></li>
            <li class=""><a data-toggle="tab" href="#docu_reque">Documentos requeridos</a></li>
          </ul>

        <div class="tab-content">
          <div id="home" class="tab-pane fade in active">
            <form id="Modificar-Empresa" method="POST">
              <input type="hidden" name="hola" id="hola">
              <div class="row">
                <div class="col-md-6 col-sx-12">
                  <label for="nit_empresa">Nit</label>
                    <input type="number" name="nit_empresa" id="nit_empresa" class="form-control" value="<?php echo ucwords(strtolower($_SESSION['IN_usuario']))?>"  readonly>  
                </div><!--4-->
                <div class="col-md-6 col-sx-12">
                  <label>Nombre</label>
                    <input type="text" name="nombre_empresa" id="nombre_empresa" class="form-control" value="<?php echo ucwords(strtolower($_SESSION['nombres']))?>"  disabled>  
                </div><!--5-->
              </div><!--6-->
                <div class="row">
                <div class="col-md-6 col-sx-12">
                    <label for="id_sectorfk">Sector Empresarial:</label>
                      <select name="id_sectorfk" id="id_sectorfk" class="form-control"></select>
                  </div> <!--7-->
                  <div class="col-md-6 col-sx-12">
                        <label>Correo Empresa</label>
                          <input type="text" name="correo_empresa" id="correo_empresa" class="form-control" value="<?php echo ucwords(strtolower($_SESSION['IN_nombre']))?>"  disabled>  
                    </div><!--10-->
                </div><!--8-->
                <div class="row">
                <div class="col-md-6 col-sx-12">
                        <label>Teléfono:</label>
                          <input type="number" name="telefono_empresa" id="telefono_empresa" class="form-control"  value="" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"> 
                    </div><!--9-->
                    <div class="col-md-6 col-sx-12">
                          <label>Representante legal:</label>
                              <input type="text" name="representante_empresa" id="representante_empresa" class="form-control"  value="">
                    </div><!--17-->
                </div><!--11-->
                <div class="row">
                <div class="col-md-6 col-sx-12">
                        <label>Persona de contacto:</label>
                          <input type="text" name="personacontacto" id="personacontacto" class="form-control"  value=""> 
                    </div><!--9-->
                    <div class="col-md-6 col-sx-12">
                          <label>Telefono/Celular:</label>
                              <input type="number" name="telefono_persona" id="telefono_persona" class="form-control"  value="" maxlength="10" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" >
                    </div><!--17-->
                </div><!--11-->
      
                <div class="row">
                <div class="col-md-6 col-sx-12">
                        <label>Departamento:</label> 
                       <select name="departamentoe" id="departamentoe" class="form-control"></select>
                  </div><!--15-->
                 <div class="col-md-6 col-sx-12">
                        <label>Municipio:</label>
                        <select name="ciudad_empresa" id="ciudad_empresa" class="form-control"></select> 
                  </div><!--15-->
                </div><!--16-->
                <div clas="row">
                <div class="col-md-2 col-sx-12">
                        <label>Dirección / Tipo de via:</label>
                            <Select name="tipo_via" id="tipo_via" class="form-control" onchange="DireccionEmpresa()">
                              <option value="">Ninguna</option>
                              <option value="Calle">Calle</option>
                              <option value="Carrera">Carrera</option>
                              <option value="Diagonal">Diagonal</option>
                              <option value="Transversal">Transversal</option>
                              <option value="Avenida calle">Avenida calle</option>
                              <option value="Avenida carrera">Avenida carrera</option>
                            </Select>  
                  </div><!--12-->
                  <div class="col-md-1 col-sx-12">
                      <label>N°:</label>
                          <input type="number" name="numero_dir1" id="numero_dir1" class="form-control" value="" onkeyup="DireccionEmpresa()" maxlength="4" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);">  
                  </div><!--13-->
                  <div class="col-md-1 col-sx-12">
                      <label>Letra:</label>
                      <Select name="letra_dir1" id="letra_dir1"  class="form-control" onchange="DireccionEmpresa()">
                              <option value="">Ning.</option><option value="A">A</option> <option value="B">B</option><option value="C">C</option>
                              <option value="D">D</option><option value="E">E</option><option value="F">F</option> <option value="G">G</option><option value="H">H</option>
                              <option value="I">I</option><option value="J">J</option> <option value="K">K</option><option value="L">L</option>
                              <option value="M">M</option><option value="N">N</option> <option value="O">O</option><option value="P">P</option>
                              <option value="R">R</option><option value="S">S</option> <option value="T">T</option><option value="U">U</option>
                              <option value="V">V</option><option value="W">W</option> <option value="X">X</option><option value="Y">Y</option><option value="Z">Z</option>                        
                      </Select>     
                                             
                    </div><!--14-->
                    <div class="col-md-2 col-sx-12">
                      <label>Zona:</label>
                      <Select class="form-control" name="zona_dir1" id="zona_dir1" onchange="DireccionEmpresa()">
                              <option value="">Ning.</option>
                              <option value="Norte">Norte</option>
                              <option value="Sur">Sur</option>
                              <option value="Este">Este</option>
                              <option value="Oeste">Oeste</option>
                      </Select>     
                             
                    </div><!--14-->
                  </div>
                  <div class="col-md-6 col-sx-12">
                       <p>Aqui aparece tu dirección mientras llenas los campos, verifica que sea correcta:</p>
                      <input type="text" name="direccion_final" id="direccion_final" class="form-control" value="" disabled>  
                      </div>   
                  <div class="row">
                  <div class="col-md-12"> &nbsp;&nbsp;&nbsp;&nbsp;#</div>
                  </div>

                  <div clas="row">
                  <div class="col-md-1 col-sx-12">
                      <label></br>N°:</label>
                          <input type="number" name="numero_dir2" id="numero_dir2" class="form-control" value="" onkeyup="DireccionEmpresa()" maxlength="4" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);">  
                  </div><!--13-->
                  <div class="col-md-1 col-sx-12">
                      <label></br>Letra:</label>
                      <Select class="form-control" name="letra_dir2" id="letra_dir2" onchange="DireccionEmpresa()">
                              <option value="">Ning.</option><option value="A">A</option> <option value="B">B</option><option value="C">C</option>
                              <option value="D">D</option><option value="E">E</option><option value="F">F</option> <option value="G">G</option><option value="H">H</option>
                              <option value="I">I</option><option value="J">J</option> <option value="K">K</option><option value="L">L</option>
                              <option value="M">M</option><option value="N">N</option> <option value="O">O</option><option value="P">P</option>
                              <option value="R">R</option><option value="S">S</option> <option value="T">T</option><option value="U">U</option>
                              <option value="V">V</option><option value="W">W</option> <option value="X">X</option><option value="Y">Y</option><option value="Z">Z</option>                        
                      </Select>     
                                             
                    </div><!--14-->
                    <div class="col-md-1 col-sx-12">
                      <label></br>Zona:</label>
                      <Select name="zona_dir2" id="zona_dir2"  class="form-control" onchange="DireccionEmpresa()">
                              <option value="">Ning.</option>
                              <option value="Norte">Norte</option>
                              <option value="Sur">Sur</option>
                              <option value="Este">Este</option>
                              <option value="Oeste">Oeste</option>
                      </Select>     
                      </div><!--14-->
                      <div class="col-md-1 col-sx-12">
                      <label></br>N°:</label>
                          <input type="number" name="numero_dir3" id="numero_dir3" class="form-control" value="" onkeyup="DireccionEmpresa()" maxlength="4" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);">  
                  </div><!--13-->
                  </div>

               
              <div clas="row">
                    <div class="col-md-12">
                        <div class="panel-heading">
                           <br> <button type="button" class="btn btn-primary" onclick="ModificarEmpresa();">Actualizar</button>
                        </div><!--19-->
                    </div>
              </div><!--21-->
            </form> <!--FORM 1-->
          </div><!--22-->

          <div id="docu_reque" class="tab-pane fade">
            <div class="row">
              <div class="col-md-12">
                  <form id="formulario_documento" name="formulario_documento" method="POST" >
                        <div class="row">
                            <div class="col-md-6">
                                <label>Documento:</label>
                                    <select name="documento" id="documento" class="form-control">
                                        <option value="">Seleccione documento</option>
                                        <option value="CAMARA DE COMERCIO">CAMARA DE COMERCIO</option>
                                        <option value="CED REP LEGAL">CEDULA DEL REPRESENTANTE LEGAL</option>
                                        <option value="RESOLUCION">RESOLUCION</option>
                                        <option value="RUT">RUT</option>
                                    </select>
                            </div><!--23-->
                       
                            <div class="col-md-4">
                            <label>Seleccione documentos:</label>
                               <input  type="file" accept="application/pdf" name="doc" id="doc"  placeholder="Seleccione documento" class="form-control" required="" title="Seleccione documento" enctype="multipart/form-data"><br>
                            </div><!--24-->
                      
                        <div class="col-md-2" style="margin-top: 25px;">
                             <button type="button" class="btn btn-primary" onclick="SubirArchivo();"> Subir archivo </button>
                        </div><!--26-->
                            </div>
            
                        <input type="hidden" name="codi" id="codi">
                        </form>  <!--FORM 2-->
                        <div class="row"></div>
                        <div class="box-body table-responsive ">
                                        <table id="tabladocument" class="table table-hover table-striped table-condesed" width="100%">
                                            <thead class="titulo">
                                            <th>N°</th>
                                            <th>Documento</th>
                                            <th style="width: 50px;">Acciones</th>
                                            </thead> 
                                            <tbody>
                                            </tbody>
                                        </table>
                              </div> <!--27-->
              </div><!--28-->
          </div>
          </div>
        </div><!--29-->
    </div><!--30--> 
  </div><!--31-->
</div> <!--32-->


<div class="modal fade" id="modalconfirmar">
    <div class="modal-dialog" style="width:38vw">
        <div class="modal-content">
          <div class="modal-header bg-primary">
             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title"><B>Confirmar</B></h4>
          </div><!--36-->
           <div class="modal-body">
               <div class="row">
                    <section>
                            <p class="mensajeconfirm" style="text-align:center"><B>¿Está seguro de eliminar este archivo
                                  documento?</B></p>
                    </section>
               </div><!--37-->
           </div><!--38-->
          <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmar-ok" onclick="acceptConfirm()">OK</button>
        </div><!--39-->
    </div><!--40-->
</div><!--41-->
<!-- Button trigger modal -->



<script src="javascripts/gestionarempresa.js"></script>

