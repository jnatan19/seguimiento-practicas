
<div class="col-md-12 hola-nuevo">
    <button title="Volver" type="button" class="btn btn-danger hidden-print" onclick="cancelarTranslado();">Volver</button>
    <button title="Historial translados" type="button" class="btn btn-success hidden-print" onclick="historial_translados();">Historial translados</button>
    <button title="Guardar translado" type="button" class="btn btn-primary hidden-print" onclick="confirmarTranslado();">Guardar translado</button>
</div>

<div class="col-md-12 hidden-print" style="height:40px"></div>

<center class="col-md-12 hidden-print">
    <span class="opaco">Puedes imprimir presionando Ctrl + p</span>
</center>
<input type="hidden" id="identificador_activo">
<input type="hidden" id="codigo_activo">
<input type="hidden" id="fecha_expedicion_translado">
<input type="hidden" id="hora_expedicion_translado">

<table class="table table-bordered">
    <tr>
        <td class="col-md-2 text-center" style="vertical-align: middle;width:20%; padding:5px">
            <img src="assets/images/logo-system-07.png" style="width: 90px; height:90px" alt="">
        </td>
        <td class="text-center" style="vertical-align: middle;width:60%">
            <h4 class="modal-title"><B style="vertical-align: middle;">SALIDA Y ENTRADA DE ACTIVOS</B></h4>
        </td>
        <td class="text-center" style="vertical-align: middle;width:20%">
            Código: FO-IN-002
            <hr style="margin: 2px !important;padding:0px">
            Fecha de Vigencia:<br> 09-11-2016
            <hr style="margin: 2px !important;padding:0px">
            Versión: 2
        </td>
    </tr>
</table>

<!--Titulo-->
<div class="col-md-12 hola-nuevo">
    <span><b id="label_tipo">Tipo de salida:</b></span>
    <label><input type="radio" name="radio_translado" value="Temporal"> <span>Temporal</span></label>
    <label><input type="radio" name="radio_translado" value="Translado entre sedes"> <span>Translado entre sedes</span></label>
    <label><input type="radio" name="radio_translado" value="Baja de inventario"> <span>Baja de inventario</span></label>
</div>
<!--Titulo-->

<!--cuerpo-->
<br>

<div class="col-md-12">
    <table class="table table-condensed table-bordered">
        <tr>
            <td>Fecha salida:</td>
            <td><input type="date" class="input-text-customizado-tabla" id="fecha_salida"></td>
            <td>Fecha entrada:</td>
            <td><input type="date" class="input-text-customizado-tabla" id="fecha_entrada"></td>
        </tr>
        <tr>
            <td>Hora salida:</td>
            <td><input type="time" class="input-text-customizado-tabla" id="hora_salida"></td>
            <td>Hora entrada:</td>
            <td><input type="time" class="input-text-customizado-tabla" id="hora_entrada"></td>
        </tr>
    </table>
</div>
<div class="col-md-12">
    <table class="table table-condensed table-bordered">
        <tr>
            <td>Responsable (Solicitante):</td>
            <td><input type="text" class="input-text-customizado-tabla" id="responsable_activo_translado" maxlength="50" id="responsable_activo_translado"></td>
        </tr>
        <tr>
            <td>Area solicitante:</td>
            <td><input type="text" class="input-text-customizado-tabla" id="area_solicitante_activo_translado" maxlength="50" id="area_solicitante_activo_translado"></td>
        </tr>
        <tr>
            <td>Motivo:</td>
            <td><input type="text" class="input-text-customizado-tabla" id="motivo_activo_translado" maxlength="50" id="motivo_activo_translado"></td>
        </tr>
    </table>
</div>
<div class="col-md-12">
    <table class="table table-condensed table-bordered">
        <tr>
            <td><textarea class="input-text-customizado-tabla" id="descripcion_activo_translado" rows="4" placeholder="Descripción del activo" maxlength="290"></textarea></td>
        </tr>
        <tr>
            <td><textarea class="input-text-customizado-tabla" id="observaciones_activo_translado" rows="4" placeholder="Observaciones" maxlength="290"></textarea></td>
        </tr>
    </table>
</div>
<div class="col-md-12 text-center">
    <span><b>Nota:</b> Si la salida del activo es por baja del activo, debe tener autorización de la Dirección Administrativa.</span>
</div><br>
<div class="col-md-12">
    <table class="table table-condensed table-bordered">
        <tr>
            <td style="vertical-align: middle;">Autorizado por:</td>
            <td>
                <input type="text" class="input-text-customizado-tabla" id="" disabled>
            </td>
            <td style="vertical-align: middle;">Verificación de portería:</td>
            <td>
                <input type="text" class="input-text-customizado-tabla" id="" disabled>
            </td>
        </tr>
        <tr>
            <td style="vertical-align: middle;">Quien recibe:</td>
            <td>
                <input type="text" class="input-text-customizado-tabla" id="" disabled>
            </td>
            <td style="vertical-align: middle;">Quien entrega:</td>
            <td>
                <input type="text" class="input-text-customizado-tabla" id="" disabled>
            </td>
        </tr>
    </table>
</div>
<br><br>

<!--cuerpo-->


<script>
    $("#descripcion_activo_translado").keyup(function() {
        var palabra = $("#descripcion_activo_translado").val();
        palabra = palabra.replace("\n", "");
        palabra = palabra.replace("\'", "");
        palabra = palabra.replace("\"", "");
        palabra = palabra.replace("\<", "");
        palabra = palabra.replace("\>", "");
        palabra = palabra.replace("\/", "");
        palabra = palabra.replace("\\", "");
        $("#descripcion_activo_translado").val(palabra);
    });
    $("#observaciones_activo_translado").keyup(function() {
        var palabra = $("#observaciones_activo_translado").val();
        palabra = palabra.replace("\n", "");
        palabra = palabra.replace("\'", "");
        palabra = palabra.replace("\"", "");
        palabra = palabra.replace("\<", "");
        palabra = palabra.replace("\>", "");
        palabra = palabra.replace("\/", "");
        palabra = palabra.replace("\\", "");
        $("#observaciones_activo_translado").val(palabra);
    });
    $("#fecha_salida").change(function() {
        //console.log($("#fecha_salida").val());
    })
    $("#fecha_entrada").change(function() {
        //console.log($("#fecha_entrada").val());
    })
    $("#hora_salida").change(function() {
        //console.log($("#hora_salida").val());
    })
    $("#hora_entrada").change(function() {
        //console.log($("#hora_entrada").val());
    })
</script>