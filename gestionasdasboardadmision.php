<script>
  /* var arr = [1, 2, 3, 4, 1, 2, 3, 1, 2, 3, "3", "3"]

  var uniqueArr = [...new Set(arr)]

  console.log(uniqueArr) */

  /* var arrTwo = ["Hello 1 ", " Hello 2 ", "Hello 1 ", " Hello 2 ", "Hello 1 again", 1, 1]
  var filteredArray = arrTwo.filter(function(ele, pos) {
    return arrTwo.indexOf(ele) == pos;
  }) 
  console.log("The filtered array ", filteredArray);*/

  /* var arrThree = ["Hello 1 ", " Hello 2 ", " Hello 2 ", "Welcome", "Hello 1 again", "Welcome", "Goodbye", 1, 1]
  function filterArray(inputArr) {
    var found = {};
    var out = inputArr.filter(function(element) {
      return found.hasOwnProperty(element) ? false : (found[element] = true);
    });
    return out;
  }
  var outputArray = filterArray(arrThree);
  console.log("Original Array", arrThree);
  console.log("Filtered Array", outputArray); */
</script>
<div class="content-wrapper">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-body">
        <div class="row">
          <div class="col-md-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3>
                  <span id="Totalinscritos"></span>
                </h3>
                <input type="hidden" name="fecha" id="fecha" value="<?php echo date('Y-m-d'); ?>">

                <p>Nuevas Inscripciónes</p>
                <p>Hoy(<?php echo date('Y-m-d') ?>)</p>
              </div>
              <div class="icon">
                <i class="fa fa-address-card-o"></i>
              </div>

            </div>
          </div>
          <!-- ./col -->
          <div class="col-md-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3>
                  <span id="Totalmatricula"></span>
                </h3>
                <p>Nuevas Matriculas</p>
                <p>Hoy(<?php echo date('Y-m-d') ?>)</p>
              </div>
              <div class="icon">
                <i class="fa fa-legal"></i>
              </div>

            </div>
          </div>
          <!-- ./col -->
          <div class="col-md-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3>
                  <span id="TotalM"></span>
                </h3>
                <p>Todas las</p>
                <p> Matriculas</p>
                <p>
              </div>
              <div class="icon">
                <i class="fa fa-handshake-o"></i>
              </div>

            </div>
          </div>
          <!-- ./col -->
          <div class="col-md-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3>
                  <span id="TotalI"></span>
                </h3>
                <p>Todas las</p>
                <p> Inscripciones</p>

              </div>
              <div class="icon">
                <i class=" 	fa fa-group"></i>
              </div>

            </div>
          </div>
          <!-- ./col -->
        </div>
      </div>
    </div>
  </div>

  <div class="col-xs-12">
    <div class="col-xs-6">
      <div class="box">
        <div class="box-body">
          <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#op1">Matriculas Agrupadas</a></li>
            <li><a data-toggle="tab" href="#op2">Población por Sede</a></li>

          </ul>

          <div class="tab-content">
            <div id="op1" class="tab-pane fade in active">
              <div class=" col-xs-12 col-md-12">

                <div class="card">
                  <div class="card-header border-0">
                    <h4 class="card-title">Matriculas Agrupadas</h4>

                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <label>Filtrar por périodo</label>
                      <select id="filtroperiodo" name="filtroperiodo" class="form-control">

                      </select>
                    </div>
                    <div class="col-md-6">
                      <div style="margin-top: 25px;">
                        <button id="btnfiltroperiodo" class="btn btn-primary btn-block" onclick="MatriculasAgrupadaSede();">Todos los périodos</button>
                      </div>
                    </div>
                  </div>
                  <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle" id="tbl_matricula_agrupadas">
                      <thead>
                        <tr>
                          <th class="no">No</th>
                          <th class="sede">Sede</th>
                          <th class="programa">Programa</th>
                          <th class="periodo">Périodo</th>
                          <th class="total">Total</th>
                        </tr>
                      </thead>
                      <tbody>

                      </tbody>
                      <tfoot class="bg-primary">
                        <td colspan="4">Total:</td>
                        <td id="tot"></td>
                      </tfoot>
                    </table>
                  </div>
                </div>
              </div>
            </div>


            <div id="op2" class="tab-pane fade">

              <div class=" col-xs-12 col-md-12">

                <div class="card">
                  <div class="card-header border-0">
                    <h4 class="card-title">Problación Estudiantes </h4>

                  </div>
                  <div class="card-body table-responsive p-0">
                    <table id="tbl_poblacion_sede" class="table table-striped table-valign-middle">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Sede</th>
                          <th>Total</th>
                        </tr>
                      </thead>
                      <tbody>

                      </tbody>
                      <tfoot class="bg-primary">
                        <td colspan="2">Total:</td>
                        <td id="totsede"></td>
                      </tfoot>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>

    <div class="col-xs-6">
      <div class="box">
        <div class="box-body">
          <div id="aqui-entrada2"></div><br><br>
          <div id="aqui-entrada"></div>
          
        </div>
      </div>
    </div>
  </div>
</div>
<script src="javascripts/gestionardasboardadmision.js"></script>