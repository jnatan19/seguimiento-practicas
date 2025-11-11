<input type="hidden" id="identificador_activo">
<input type="hidden" id="codigo_activo">
<input type="hidden" id="fecha_expedicion_translado">
<input type="hidden" id="hora_expedicion_translado">

<div class="col-md-12 hola-nuevo">
    <button title="Volver" type="button" class="btn btn-danger hidden-print" onclick="ir_mantenimiento_elemento();">Volver</button>
    <button title="Historial translados" type="button" class="btn btn-success hidden-print" onclick="historial_mantenimiento();">Historial</button>
    <button title="Guardar translado" type="button" class="btn btn-primary hidden-print" onclick="guardar_mantenimiento();">Guardar registro</button>
</div>

<div class="col-md-12 hidden-print" style="height:40px"></div>

<table class="table table-bordered">
    <tr>
    <td class="col-md-2 text-center" style="vertical-align: middle;width:20%; padding:5px">
            <img src="assets/images/logo-system-07.png" style="width: 90px; height:90px" alt="">
        </td>
        <td class="text-center" style="vertical-align: middle;width:60%">
            <h4 class="modal-title"><B style="vertical-align: middle;">REGISTRO DE MANTENIMIENTO</B></h4>
        </td>
        <td class="text-center" style="vertical-align: middle; width:20%; padding:5px; border-left:solid white !important" >
            
        </td>
    </tr>
</table>

<table class="table table-responsive table-bordered">
    <tr>
        <td class="col-md-3" style="vertical-align: middle;">
            <span><b>Tipo de mantenimiento:</b></span>
        </td>
        <td class="col-md-3">
            <label><input type="radio" name="radio_mantenimiento" value="Preventivo"> <span>Preventivo</span></label><br>
            <label><input type="radio" name="radio_mantenimiento" value="Correctivo"> <span>Correctivo</span></label>
        </td>
        <td class="col-md-3" style="vertical-align: middle;">
            <span><b>¿Cambio de repuesto?:</b></span>
        </td>
        <td class="col-md-3">
            <label><input type="radio" name="radio_repuesto" value="SI"> <span>Si</span></label><br>
            <label><input type="radio" name="radio_repuesto" value="NO"> <span>No</span></label>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <span><b>Fecha del mantenimiento:</b></span>
        </td>
        <td colspan="2">
            <input type="datetime-local" name="fecha_mantenimiento" id="fecha_mantenimiento" style="width: 100%; border: transparent;">
        </td>
    </tr>
    <tr>
        <td colspan="4">
            <span><b>Descripción del repuesto</b></span>
        </td>
    </tr>
    <tr>
        <td colspan="4">
            <textarea class="input-text-customizado-tabla" id="descripcion_repuesto" rows="4" placeholder="Descripción del repuesto" maxlength="290"></textarea>
        </td>
    </tr>
    <tr>
        <td colspan="4">
            <span><b>Descripción de la falla</b></span>
        </td>
    </tr>
    <tr>
        <td colspan="4">
            <textarea class="input-text-customizado-tabla" id="descripcion_falla" rows="4" placeholder="Descripción de la falla" maxlength="290"></textarea>
        </td>
    </tr>
    <tr>
        <td colspan="4">
            <span><b>Observaciones - Trabajo realizado</b></span>
        </td>
    </tr>
    <tr>
        <td colspan="4">
            <textarea class="input-text-customizado-tabla" id="descripcion_trabajo" rows="4" placeholder="Observaciones - Trabajo realizado" maxlength="290"></textarea>
        </td>
    </tr>
</table>
