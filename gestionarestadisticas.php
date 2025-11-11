<div class="content-wrapper">
  <div class="col-xs-12 col-md-12">
    <div class="box">
      <div class="row">
        <div class="col-md-11">
          <div class="box-header">
            <h3 class="box-title"><B>Ingreso de Estudiantes:</B></h3>
          </div>
        </div>

      </div>

      <div class="box-body">



        <ul class="nav nav-tabs">
          <li class="active"><a data-toggle="tab" href="#op1">Matriculas <i class="fa fa-address-card" style="font-size:24px"></i></a></li>
          <li><a data-toggle="tab" href="#op2">Inscripciones <i class="fa fa-calendar-check-o" style="font-size:24px"></i></a></li>
          <li><a data-toggle="tab" href="#c2">Listado Matriculas <i class="fa fa-list-alt" style="font-size:24px"></i></a></li>
          <li><a data-toggle="tab" href="#c3">Inscripciones/Matriculas Asesores <i class="fa fa-street-view" style="font-size:24px"></i></a></li>
          <li><a data-toggle="tab" href="#c4">Inscripciones/Matriculas otros medios <i class="fa fa-handshake-o" style="font-size:24px"></i></a></li>

        </ul>
        <div class="tab-content">
          <div id="op1" class="tab-pane fade in active">
                <div class="row">
                  <div class="col-md-3 col-xs-12">
                    <label for="txtRPeriodo">Périodo:</label>
                    <select class="form-control" name="txtperiodomariculaagrupada" id="txtperiodomariculaagrupada">
                    </select>
                  </div>
                  <div class="col-md-3" style="top:25px; padding-bottom:10px ;">
                    <button class="btn btn-primary" id="btn_todas_matricula" onclick="ListaMatriculaAgrupada();">Todas las Matriculas</button>
                  </div>
                </div>
                <br>
                <table class="table table-hover table-striped table-condesed table-sm" id="tbl_ListaMatriculaAgrupada" width="100%">
                  <thead class="titulo">
                    <tr>
                      <th>No</th>
                      <th>Périodo</th>
                      <th>Programa</th>
                      <th>Sede/Horario</th>
                      <th>Total</th>

                    </tr>
                  </thead>
                  <tbody>
                  </tbody>         
                  <tfoot>
                   
                  </tfoot>
                  </tfoot>
                </table>
            
       
              </div>
          <div id="op2" class="tab-pane fade">
                <div class="row">
                  <div class="col-md-3 col-xs-12">
                    <label for="txtRPeriodo">Périodo:</label>
                    <select class="form-control" name="txtperiodoinscripcionagrupada" id="txtperiodoinscripcionagrupada">
                    </select>

                  </div>
                  <div class="col-md-3" style="top:25px; padding-bottom:10px ;">
                    <button class="btn btn-primary" id="btn_todas_inscripcion" onclick="ListaInscripcionAgrupada();">Todas las Inscripciones</button>
                  </div>
                </div>
                <br>
                <table class="table table-hover table-striped table-condesed table-sm" id="tbl_ListaInscripcionAgrupada" style="width: 100%">
                  <thead class="titulo">
                    <tr>
                      <th>No</th>
                      <th>Périodo</th>
                      <th>Programa</th>
                      <th>Sede/Horario</th>
                      <th>Total</th>

                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                  <tfoot>
                    <th colspan="3">Total Matriculas</th>
                    <th id="TotalSuma"></th>
                  </tfoot>
                  </tfoot>
                </table>
           
              </div>

        
        
          <div id="c2" class="tab-pane fade">

            <div class="box-body">
              <div class="row">
                <div class="col-md-2 col-xs-12">
                  <label for="txtRSede">Sede:<span class="required">*</span></label>
                  <select class="form-control" name="txtsede" id="txtsede">
                  </select>

                </div>
                <div class="col-md-2 col-xs-12">
                  <label for="txtRPeriodo">Périodo:<span class="required">*</span></label>
                  <select class="form-control" name="txtperiodo" id="txtperiodo">
                  </select>

                </div>

                <div class="col-md-6 col-xs-12">
                  <label for="blp2" id="lbl2">Horario:<span class="required">*</span></label>
                  <select class="form-control" name="txthorariomatricula" id="txthorariomatricula">
                  </select>

                </div>

                <div class="col-md-2" style="top:25px; padding-bottom:10px ;">
                  <button type="button" id="btnConsultar" class="btn btn-block btn-primary" onclick="listarmatriculados()">Consultar</button>
                </div>
              </div>

            </div>
            <div class="row" id="resultado" style="display: none;">

              <div class="col-md-12 col-xs-12">
                <div class="box">

                  <!-- /.box-header -->
                  <div class="box-body">
                    <table id="tbl_matricula" class="table table-hover table-striped table-condesed table-sm" width="100%">
                      <thead class="titulo">
                        <th>No</th>
                        <th>identidad</th>
                        <th>Apellidos - Nombre</th>
                        <th>Programa</th>
                        <th>Sede/Horario</th>
                        <th>Périodo</th>

                      </thead>
                      <tbody>
                      </tbody>

                    </table>
                  </div>
                  <!-- /.box-body -->
                </div>
                <!-- /.box -->
                <!-- /.box -->
              </div>
              <!-- /.col -->

              <!-- /.row -->

            </div>




          </div>
          <div id="c3" class="tab-pane fade">
            <div class="box-body">
              <div class="row">
                <div class="col-md-2 col-xs-12">
                  <label for="txtRSedeA">Sede:<span class="required">*</span></label>
                  <select class="form-control" name="txtsedeA" id="txtsedeA">
                  </select>

                </div>
                <div class="col-md-2 col-xs-12-7">
                  <label for="txtRPeriodoA">Périodo:<span class="required">*</span></label>
                  <select class="form-control" name="txtperiodoA" id="txtperiodoA">
                  </select>

                </div>

                <div class="col-md-5 col-xs-12">
                  <label for="txtRPeriodoA">Asesor:<span class="required">*</span></label>
                  <select class="form-control" name="txtasesor" id="txtasesor">
                  </select>

                </div>
                <div class="col-md-3 col-xs-12" style="top:25px;">
                  <button type="button" id="btnConsultar" class="btn btn-block btn-primary" onclick="ListarInscritosPorAsesor()">Consultar</button>
                </div>
              </div>
            </div>

            <div class="row" id="resultadoAsesor" style="display:none">

              <div class="col-md-12 col-xs-12">
                <div class="box">

                  <!-- /.box-header -->
                  <div class="box-body">
                    <table id="tbl_inscripciones_asesor" class="table table-hover table-striped table-condesed table-sm" width="100%">
                      <thead class="titulo">
                        <th>No</th>
                        <th>identidad</th>
                        <th>Apellidos nombres</th>
                        <th>Programa</th>
                        <th>Sede/Horario/dia</th>
                        <th>Périodo</th>
                        <th>Estado</th>
                        <th>Asesor</th>

                      </thead>
                      <tbody>
                      </tbody>

                    </table>
                  </div>
                  <!-- /.box-body -->
                </div>
                <!-- /.box -->
                <!-- /.box -->
              </div>
              <!-- /.col -->

              <!-- /.row -->

            </div>
          </div>



          <div id="c4" class="tab-pane fade">
            <div class="box-body">
              <div class="row">
                <div class="col-md-2 col-xs-12">
                  <label for="txtRSedeA">Sede:<span class="required">*</span></label>
                  <select class="form-control" name="txtsedem" id="txtsedem">
                  </select>

                </div>
                <div class="col-md-2 col-xs-12-7">
                  <label for="txtRPeriodoA">Périodo:<span class="required">*</span></label>
                  <select class="form-control" name="txtperiodom" id="txtperiodom">
                  </select>

                </div>

                <div class="col-md-6 col-xs-12">
                  <label for="txtRotro">Medio entrada:<span class="required">*</span></label>
                  <select class="form-control" name="txtotromedio" id="txtotromedio">
                  </select>

                </div>
                <div class="col-md-2 col-xs-12" style="top:25px;">
                  <button type="button" id="btnConsultar" class="btn btn-block btn-primary" onclick="listarInscripcionesOtros()">Consultar</button>
                </div>
              </div>
            </div>

            <div class="row" id="resultadoMedio" style="display:none">

              <div class="col-md-12 col-xs-12">
                <div class="box">

                  <!-- /.box-header -->
                  <div class="box-body">
                    <table id="tbl_inscripciones_otros" class="table table-hover table-striped table-condesed table-sm" width="100%">
                      <thead class="titulo">
                        <th>No</th>
                        <th>identidad</th>
                        <th>Apellidos - Nombres</th>
                        <th>Programa</th>
                        <th>Sede/Horario</th>
                        <th>Périodo</th>
                        <th>Estado</th>
                        <th>Medio entrada</th>

                      </thead>
                      <tbody>
                      </tbody>

                    </table>
                  </div>
                  <!-- /.box-body -->
                </div>
                <!-- /.box -->
                <!-- /.box -->
              </div>
              <!-- /.col -->

              <!-- /.row -->

            </div>
          </div>


        </div>
      </div>
    </div>
    <!-- /.content -->
  </div>
</div>
<!--modal editar modulos-->

<script src="javascripts/gestionarestadisticas.js"></script>