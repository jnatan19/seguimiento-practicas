<style>
    table,
    td,
    h2,
    label {
        vertical-align: middle !important;
    }

    .la-negra {
        font-weight: bold;
    }

    textarea {
        width: 100%;
        height: max-content;
        border: transparent;
        resize: vertical;
    }

    input[type="text"] {
        width: 100%;
        height: 100%;
        margin: 0px;
        border: transparent;
    }

    .el-pointer {
        display: block;
        cursor: pointer;
    }

    .el-pointer input[type='radio'] {
        cursor: pointer;
    }

    .el-pointer:hover {
        color: #005cc8;
    }

    /*  */

    #toast-container2 {
        position: fixed;
        z-index: 999999;
        pointer-events: none;
    }

    #toast-container2 * {
        -moz-box-sizing: border-box;
        -webkit-box-sizing: border-box;
        box-sizing: border-box;
    }

    #toast-container2>div {
        position: relative;
        pointer-events: auto;
        overflow: hidden;
        margin: 0 0 6px;
        padding: 15px 15px 15px 50px;
        width: 600px;
        -moz-border-radius: 3px;
        -webkit-border-radius: 3px;
        border-radius: 3px;
        background-position: 15px center;
        background-repeat: no-repeat;
        -moz-box-shadow: 0 0 12px #999;
        -webkit-box-shadow: 0 0 12px #999;
        box-shadow: 0 0 12px #999;
        color: #fff;
        opacity: 0.8;
        -ms-filter: progid:DXImageTransform.Microsoft.Alpha(Opacity=80);
        filter: alpha(opacity=80);
    }

    #toast-container2>div.rtl {
        direction: rtl;
        padding: 15px 50px 15px 15px;
        background-position: right 15px center;
    }

    #toast-container2>div:hover {
        -moz-box-shadow: 0 0 12px #000;
        -webkit-box-shadow: 0 0 12px #000;
        box-shadow: 0 0 12px #000;
        opacity: 1;
        -ms-filter: progid:DXImageTransform.Microsoft.Alpha(Opacity=100);
        filter: alpha(opacity=100);
        cursor: pointer;
    }

    #toast-container2>.toast-info {
        background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAAGwSURBVEhLtZa9SgNBEMc9sUxxRcoUKSzSWIhXpFMhhYWFhaBg4yPYiWCXZxBLERsLRS3EQkEfwCKdjWJAwSKCgoKCcudv4O5YLrt7EzgXhiU3/4+b2ckmwVjJSpKkQ6wAi4gwhT+z3wRBcEz0yjSseUTrcRyfsHsXmD0AmbHOC9Ii8VImnuXBPglHpQ5wwSVM7sNnTG7Za4JwDdCjxyAiH3nyA2mtaTJufiDZ5dCaqlItILh1NHatfN5skvjx9Z38m69CgzuXmZgVrPIGE763Jx9qKsRozWYw6xOHdER+nn2KkO+Bb+UV5CBN6WC6QtBgbRVozrahAbmm6HtUsgtPC19tFdxXZYBOfkbmFJ1VaHA1VAHjd0pp70oTZzvR+EVrx2Ygfdsq6eu55BHYR8hlcki+n+kERUFG8BrA0BwjeAv2M8WLQBtcy+SD6fNsmnB3AlBLrgTtVW1c2QN4bVWLATaIS60J2Du5y1TiJgjSBvFVZgTmwCU+dAZFoPxGEEs8nyHC9Bwe2GvEJv2WXZb0vjdyFT4Cxk3e/kIqlOGoVLwwPevpYHT+00T+hWwXDf4AJAOUqWcDhbwAAAAASUVORK5CYII=) !important;
    }

    #toast-container2>.toast-error {
        background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAAHOSURBVEhLrZa/SgNBEMZzh0WKCClSCKaIYOED+AAKeQQLG8HWztLCImBrYadgIdY+gIKNYkBFSwu7CAoqCgkkoGBI/E28PdbLZmeDLgzZzcx83/zZ2SSXC1j9fr+I1Hq93g2yxH4iwM1vkoBWAdxCmpzTxfkN2RcyZNaHFIkSo10+8kgxkXIURV5HGxTmFuc75B2RfQkpxHG8aAgaAFa0tAHqYFfQ7Iwe2yhODk8+J4C7yAoRTWI3w/4klGRgR4lO7Rpn9+gvMyWp+uxFh8+H+ARlgN1nJuJuQAYvNkEnwGFck18Er4q3egEc/oO+mhLdKgRyhdNFiacC0rlOCbhNVz4H9FnAYgDBvU3QIioZlJFLJtsoHYRDfiZoUyIxqCtRpVlANq0EU4dApjrtgezPFad5S19Wgjkc0hNVnuF4HjVA6C7QrSIbylB+oZe3aHgBsqlNqKYH48jXyJKMuAbiyVJ8KzaB3eRc0pg9VwQ4niFryI68qiOi3AbjwdsfnAtk0bCjTLJKr6mrD9g8iq/S/B81hguOMlQTnVyG40wAcjnmgsCNESDrjme7wfftP4P7SP4N3CJZdvzoNyGq2c/HWOXJGsvVg+RA/k2MC/wN6I2YA2Pt8GkAAAAASUVORK5CYII=) !important;
    }

    #toast-container2>.toast-success {
        background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAADsSURBVEhLY2AYBfQMgf///3P8+/evAIgvA/FsIF+BavYDDWMBGroaSMMBiE8VC7AZDrIFaMFnii3AZTjUgsUUWUDA8OdAH6iQbQEhw4HyGsPEcKBXBIC4ARhex4G4BsjmweU1soIFaGg/WtoFZRIZdEvIMhxkCCjXIVsATV6gFGACs4Rsw0EGgIIH3QJYJgHSARQZDrWAB+jawzgs+Q2UO49D7jnRSRGoEFRILcdmEMWGI0cm0JJ2QpYA1RDvcmzJEWhABhD/pqrL0S0CWuABKgnRki9lLseS7g2AlqwHWQSKH4oKLrILpRGhEQCw2LiRUIa4lwAAAABJRU5ErkJggg==) !important;
    }

    #toast-container2>.toast-warning {
        background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAAGYSURBVEhL5ZSvTsNQFMbXZGICMYGYmJhAQIJAICYQPAACiSDB8AiICQQJT4CqQEwgJvYASAQCiZiYmJhAIBATCARJy+9rTsldd8sKu1M0+dLb057v6/lbq/2rK0mS/TRNj9cWNAKPYIJII7gIxCcQ51cvqID+GIEX8ASG4B1bK5gIZFeQfoJdEXOfgX4QAQg7kH2A65yQ87lyxb27sggkAzAuFhbbg1K2kgCkB1bVwyIR9m2L7PRPIhDUIXgGtyKw575yz3lTNs6X4JXnjV+LKM/m3MydnTbtOKIjtz6VhCBq4vSm3ncdrD2lk0VgUXSVKjVDJXJzijW1RQdsU7F77He8u68koNZTz8Oz5yGa6J3H3lZ0xYgXBK2QymlWWA+RWnYhskLBv2vmE+hBMCtbA7KX5drWyRT/2JsqZ2IvfB9Y4bWDNMFbJRFmC9E74SoS0CqulwjkC0+5bpcV1CZ8NMej4pjy0U+doDQsGyo1hzVJttIjhQ7GnBtRFN1UarUlH8F3xict+HY07rEzoUGPlWcjRFRr4/gChZgc3ZL2d8oAAAAASUVORK5CYII=) !important;
    }

    #toast-container2.toast-bottom-center>div,
    #toast-container2.toast-top-center>div {
        width: 300px;
        margin-left: auto;
        margin-right: auto;
    }

    #toast-container2.toast-bottom-full-width>div,
    #toast-container2.toast-top-full-width>div {
        width: 96%;
        margin-left: auto;
        margin-right: auto;
    }

    .toast {
        background-color: #030303;
    }

    .toast-success {
        background-color: #51a351;
    }

    .toast-error {
        background-color: #bd362f;
    }

    .toast-info {
        background-color: #2f96b4;
    }

    .toast-warning {
        background-color: #f89406;
    }

    .toast-progress {
        position: absolute;
        left: 0;
        bottom: 0;
        height: 4px;
        background-color: #000;
        opacity: 0.4;
        -ms-filter: progid:DXImageTransform.Microsoft.Alpha(Opacity=40);
        filter: alpha(opacity=40);
    }

    @media all and (max-width: 240px) {
        #toast-container2>div {
            padding: 8px 8px 8px 50px;
            width: 11em;
        }

        #toast-container2>div.rtl {
            padding: 8px 50px 8px 8px;
        }

        #toast-container2 .toast-close-button {
            right: -0.2em;
            top: -0.2em;
        }

        #toast-container2 .rtl .toast-close-button {
            left: -0.2em;
            right: 0.2em;
        }
    }

    @media all and (min-width: 241px) and (max-width: 480px) {
        #toast-container2>div {
            padding: 8px 8px 8px 50px;
            width: 18em;
        }

        #toast-container2>div.rtl {
            padding: 8px 50px 8px 8px;
        }

        #toast-container2 .toast-close-button {
            right: -0.2em;
            top: -0.2em;
        }

        #toast-container2 .rtl .toast-close-button {
            left: -0.2em;
            right: 0.2em;
        }
    }

    @media all and (min-width: 481px) and (max-width: 768px) {
        #toast-container2>div {
            padding: 15px 15px 15px 50px;
            width: 25em;
        }

        #toast-container2>div.rtl {
            padding: 15px 50px 15px 15px;
        }
    }

    .blanco * {
        background-color: #fff;
    }
</style>

<div class="content-wrapper blanco">
    <div class="col-md-12">
        <div class="box-header">
            <h1 class="box-title"></h1>
        </div>
        <div class="">
            <table class="table table-bordered table-hover table-sm">
                <tbody>
                    <tr>
                        <td colspan="4" style="vertical-align: middle;">
                            <center>
                                <h2>Diagnóstico de necesidades empresariales</h2>
                            </center>
                        </td>
                        <td colspan="2" style="padding: 0px;">
                            <table class="table table-bordered" style="margin: 0px;">
                                <tbody>
                                    <tr>
                                        <td class="la-negra">Realizó:</td>
                                        <td>Oscar Ramces</td>
                                    </tr>
                                    <tr>
                                        <td class="la-negra">Revisó:</td>
                                        <td>Oscar Miguel</td>
                                    </tr>
                                    <tr>
                                        <td class="la-negra">Fecha:</td>
                                        <td>20-07-2021</td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 16.67%;" class="la-negra">Tecnica:</td>
                        <td style="width: 16.67%;">Pregunta</td>
                        <td style="width: 16.67%;" class="la-negra">Instrumento:</td>
                        <td style="width: 16.67%;">Cuestionario</td>
                        <td style="width: 16.65%;" class="la-negra">Programa:</td>
                        <td style="width: 16.67%;">Contabilidad sistematizada</td>
                    </tr>
                    <tr>
                        <td class="la-negra">Estudiantes</td>
                        <td colspan="2"></td>
                        <td class="la-negra">Asesores</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <center>
                                <h4>1. INFORMACIÓN GENERAL UNIDAD PRODUCTIVA</h4>
                            </center>
                        </td>
                    </tr>
                    <tr id="l1">
                        <td colspan="2" class="la-negra">
                            CLASIFICACIÓN:
                        </td>
                        <td>
                            <label class="el-pointer">Micro empresa <input data-title="Clasificación" type="radio" name="l1" value="Micro empresa"></label>
                        </td>
                        <td>
                            <label class="el-pointer">Pequeña empresa <input data-title="Clasificación" type="radio" name="l1" value="Pequeña empresa"></label>
                        </td>
                        <td>
                            <label class="el-pointer">Mediana empresa <input data-title="Clasificación" type="radio" name="l1" value="Mediana empresa"></label>
                        </td>
                        <td>
                            <label class="el-pointer">Grande empresa <input data-title="Clasificación" type="radio" name="l1" value="Grande empresa"></label>
                        </td>
                    </tr>
                    <tr>
                        <td class="la-negra">Sector:</td>
                        <td colspan="2">
                            <!-- <textarea data-title="Sector" name="l2" id="l2"></textarea> -->
                            <input type="text" data-title="Sector" name="l2" id="l2">
                        </td>
                        <td class="la-negra">Subsector:</td>
                        <td colspan="2">
                            <!-- <textarea data-title="Subsector" name="l3" id="l3"></textarea> -->
                            <input type="text" data-title="Subsector" name="l3" id="l3">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <center>Con el fin de brindarle un acompañamiento empresarial, nos gustaría conocer aspectos que necesita fortalecer en su empresa.</center>
                        </td>
                    </tr>
                    <tr>
                        <td>1.1 nombre de la empresa</td>
                        <td colspan="5">
                            <!-- <textarea data-title="1.1 Nombre de la empresa" name="l4" id="l4"></textarea> -->
                            <input type="text" data-title="1.1 Nombre de la empresa" name="l4" id="l4">
                        </td>
                    </tr>
                    <tr>
                        <td>1.2 actividad que desempeña</td>
                        <td colspan="5">
                            <!-- <textarea data-title="1.2 Actividad que desempeña" name="l5" id="l5"></textarea> -->
                            <input type="text" data-title="1.2 Actividad que desempeña" name="l5" id="l5">
                        </td>
                    </tr>
                    <tr>
                        <td>1.3 tipos de productos</td>
                        <td colspan="5">
                            <textarea data-title="1.3 Tipos de productos" name="l6" id="l6"></textarea>
                            <!-- <input type="text" data-title="1.3 Tipos de productos" name="l6" id="l6"> -->
                        </td>
                    </tr>
                    <tr>
                        <td>1.4 representante legal</td>
                        <td colspan="5">
                            <!-- <textarea data-title="1.4 Representante legal" name="l7" id="l7"></textarea> -->
                            <input type="text" data-title="1.4 Representante legal" name="l7" id="l7">
                        </td>
                    </tr>
                    <tr>
                        <td>1.5 direccion</td>
                        <td colspan="5">
                            <textarea data-title="1.5 Direccion de la empresa" name="l8" id="l8"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>1.6 nombre del encuestado</td>
                        <td colspan="5">
                            <!-- <textarea data-title="1.6 Nombre del encuestado" name="l9" id="l9"></textarea> -->
                            <input type="text" data-title="1.6 Nombre del encuestado" name="l9" id="l9">
                        </td>
                    </tr>
                    <tr>
                        <td>1.7 cargo</td>
                        <td colspan="5">
                            <!-- <textarea data-title="1.7 Cargo del encuestado" name="l10" id="l10"></textarea> -->
                            <input type="text" data-title="1.7 Cargo del encuestado" name="l10" id="l10">
                        </td>
                    </tr>
                    <tr>
                        <td>1.8 telefono</td>
                        <td colspan="5">
                            <!-- <textarea data-title="1.8 Telefono" name="l11" id="l11"></textarea> -->
                            <input type="text" data-title="1.8 Telefono" name="l11" id="l11">
                        </td>
                    </tr>
                    <tr>
                        <td>1.9 correo electrónico</td>
                        <td colspan="5">
                            <!-- <textarea data-title="1.9 Correo electrónico" name="l12" id="l12"></textarea> -->
                            <input type="text" data-title="1.9 Correo electrónico" name="l12" id="l12">
                        </td>
                    </tr>
                    <tr>
                        <td>1.10 n° empleados</td>
                        <td colspan="1">
                            <!-- <textarea data-title="1.10 Cantidad de empleados" name="l13" id="l13"></textarea> -->
                            <input type="text" data-title="1.10 Cantidad de empleados" name="l13" id="l13">
                        </td>
                        <td colspan="2">1.11 tiempo de creación</td>
                        <td colspan="2">
                            <!-- <textarea data-title="1.11 Tiempo de creación" name="l14" id="l14"></textarea> -->
                            <input type="text" data-title="1.11 Tiempo de creación" name="l14" id="l14">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <center>
                                <h4>2. NECESIDADES DE AREAS FUNCIONALES</h4>
                            </center>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <center>
                                <h5>2.1 AREA ADMINISTRATIVA</h5>
                            </center>
                        </td>
                    </tr>
                    <tr class="la-negra">
                        <td>
                            2.1.1 aspectos legales
                        </td>
                        <td>
                            <center>Si</center>
                        </td>
                        <td>
                            <center>No</center>
                        </td>
                        <td>
                            <center>En tramite</center>
                        </td>
                        <td>
                            <center>Le gustaria implementarlo</center>
                        </td>
                        <td>
                            <center>Comentarios</center>
                        </td>
                    </tr>
                    <tr>
                        <td>camara de comercio</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Camara de comercio" type="radio" name="l15" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Camara de comercio" type="radio" name="l15" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Camara de comercio" type="radio" name="l15" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Camara de comercio" type="radio" name="l15" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios sobre camara de comercio" id="l16" name="l16"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>rut</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Rut" type="radio" name="l17" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Rut" type="radio" name="l17" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Rut" type="radio" name="l17" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Rut" type="radio" name="l17" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios sobre el Rut" id="l18" name="l18"></textarea>
                        </td>
                    </tr>
                    <tr class="la-negra">
                        <td>
                            2.1.2 Aspectos organizacionales
                        </td>
                        <td>
                            <center>Si</center>
                        </td>
                        <td>
                            <center>No</center>
                        </td>
                        <td>
                            <center>En tramite</center>
                        </td>
                        <td>
                            <center>Le gustaria implementarlo</center>
                        </td>
                        <td>
                            <center>Comentarios</center>
                        </td>
                    </tr>
                    <tr>
                        <td>Realiza planeación estratégica anual</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza planeación estrategica anual" type="radio" name="l19" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza planeación estrategica anual" type="radio" name="l19" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza planeación estrategica anual" type="radio" name="l19" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza planeación estrategica anual" type="radio" name="l19" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Realiza planeación estrategica anual" id="l20" name="l20"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>El Organigrama está publicado en un lugar visible</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="El Organigrama está publicado en un lugar visible" type="radio" name="l21" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="El Organigrama está publicado en un lugar visible" type="radio" name="l21" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="El Organigrama está publicado en un lugar visible" type="radio" name="l21" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="El Organigrama está publicado en un lugar visible" type="radio" name="l21" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios El Organigrama está publicado en un lugar visible" id="l22" name="l22"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Realiza anualmente la matriz DOFA de su empresa</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza anualmente la matriz DOFA de su empresa" type="radio" name="l23" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza anualmente la matriz DOFA de su empresa" type="radio" name="l23" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza anualmente la matriz DOFA de su empresa" type="radio" name="l23" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza anualmente la matriz DOFA de su empresa" type="radio" name="l23" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Realiza anualmente la matriz DOFA de su empresa" id="l24" name="l24"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Tiene su empresa establecidos los formatos a utilizar para las diferentes procesos en el desarrollo de sus actividades</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene su empresa establecidos los formatos a utilizar para las diferentes procesos en el desarrollo de sus actividades" type="radio" name="l25" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene su empresa establecidos los formatos a utilizar para las diferentes procesos en el desarrollo de sus actividades" type="radio" name="l25" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene su empresa establecidos los formatos a utilizar para las diferentes procesos en el desarrollo de sus actividades" type="radio" name="l25" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene su empresa establecidos los formatos a utilizar para las diferentes procesos en el desarrollo de sus actividades" type="radio" name="l25" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Tiene su empresa establecidos los formatos a utilizar para las diferentes procesos en el desarrollo de sus actividades" id="l26" name="l26"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Tiene establecida un área especifica para el Archivo</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene establecida un área especifica para el Archivo" type="radio" name="l27" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene establecida un área especifica para el Archivo" type="radio" name="l27" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene establecida un área especifica para el Archivo" type="radio" name="l27" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene establecida un área especifica para el Archivo" type="radio" name="l27" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Tiene establecida un área especifica para el Archivo" id="l28" name="l28"></textarea>
                        </td>
                    </tr>
                    <tr class="la-negra">
                        <td>
                            2.1.3 Recursos humanos
                        </td>
                        <td>
                            <center>Si</center>
                        </td>
                        <td>
                            <center>No</center>
                        </td>
                        <td>
                            <center>En tramite</center>
                        </td>
                        <td>
                            <center>Le gustaria implementarlo</center>
                        </td>
                        <td>
                            <center>Comentarios</center>
                        </td>
                    </tr>
                    <tr>
                        <td>Tiene un manual de procedimientos</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un manual de procedimientos" type="radio" name="l29" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un manual de procedimientos" type="radio" name="l29" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un manual de procedimientos" type="radio" name="l29" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un manual de procedimientos" type="radio" name="l29" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Tiene un manual de procedimientos" id="l30" name="l30"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Tiene un manual de funciones</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un manual de funciones" type="radio" name="l31" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un manual de funciones" type="radio" name="l31" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un manual de funciones" type="radio" name="l31" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un manual de funciones" type="radio" name="l31" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Tiene un manual de funciones" id="l32" name="l32"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Tiene un reglamento interno de trabajo</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un reglamento interno de trabajo" type="radio" name="l33" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un reglamento interno de trabajo" type="radio" name="l33" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un reglamento interno de trabajo" type="radio" name="l33" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un reglamento interno de trabajo" type="radio" name="l33" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Tiene un reglamento interno de trabajo" id="l34" name="l34"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Realiza contrato laboral con el trabajador</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza contrato laboral con el trabajador" type="radio" name="l35" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza contrato laboral con el trabajador" type="radio" name="l35" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza contrato laboral con el trabajador" type="radio" name="l35" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza contrato laboral con el trabajador" type="radio" name="l35" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Realiza contrato laboral con el trabajador" id="l36" name="l36"></textarea>
                        </td>
                    </tr>
                    <tr class="la-negra">
                        <td>
                            2.1.4 Aspectos ambientales y seguridad industrial
                        </td>
                        <td>
                            <center>Si</center>
                        </td>
                        <td>
                            <center>No</center>
                        </td>
                        <td>
                            <center>En tramite</center>
                        </td>
                        <td>
                            <center>Le gustaria implementarlo</center>
                        </td>
                        <td>
                            <center>Comentarios</center>
                        </td>
                    </tr>
                    <tr>
                        <td>Tiene un programa de salud ocupacional</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un programa de salud ocupacional" type="radio" name="l37" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un programa de salud ocupacional" type="radio" name="l37" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un programa de salud ocupacional" type="radio" name="l37" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene un programa de salud ocupacional" type="radio" name="l37" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Tiene un programa de salud ocupacional" id="l38" name="l38"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <center>
                                <h5>2.2 AREA COMERCIAL</h5>
                            </center>
                        </td>
                    </tr>
                    <tr class="la-negra">
                        <td>
                            2.2.1 Plan de mercado
                        </td>
                        <td>
                            <center>Si</center>
                        </td>
                        <td>
                            <center>No</center>
                        </td>
                        <td>
                            <center>En tramite</center>
                        </td>
                        <td>
                            <center>Le gustaria implementarlo</center>
                        </td>
                        <td>
                            <center>Comentarios</center>
                        </td>
                    </tr>
                    <tr>
                        <td>Dispone de un plan de mercadeo</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Dispone de un plan de mercadeo" type="radio" name="l39" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Dispone de un plan de mercadeo" type="radio" name="l39" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Dispone de un plan de mercadeo" type="radio" name="l39" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Dispone de un plan de mercadeo" type="radio" name="l39" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Dispone de un plan de mercadeo" id="l40" name="l40"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Existe un responsable del area de mercadeo</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Existe un responsable del area de mercadeo" type="radio" name="l41" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Existe un responsable del area de mercadeo" type="radio" name="l41" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Existe un responsable del area de mercadeo" type="radio" name="l41" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Existe un responsable del area de mercadeo" type="radio" name="l41" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Existe un responsable del area de mercadeo" id="l42" name="l42"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Existen estrategias de mercadeo</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Existen estrategias de mercadeo" type="radio" name="l43" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Existen estrategias de mercadeo" type="radio" name="l43" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Existen estrategias de mercadeo" type="radio" name="l43" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Existen estrategias de mercadeo" type="radio" name="l43" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Existen estrategias de mercadeo" id="l44" name="l44"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Ha segmentado su mercado</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha segmentado su mercado" type="radio" name="l45" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha segmentado su mercado" type="radio" name="l45" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha segmentado su mercado" type="radio" name="l45" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha segmentado su mercado" type="radio" name="l45" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Ha segmentado su mercado" id="l46" name="l46"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Ha identificado sus clientes potenciales</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha identificado sus clientes potenciales" type="radio" name="l47" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha identificado sus clientes potenciales" type="radio" name="l47" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha identificado sus clientes potenciales" type="radio" name="l47" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha identificado sus clientes potenciales" type="radio" name="l47" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Ha identificado sus clientes potenciales" id="l48" name="l48"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Conoce la cifra minima que hay que vender para cubrir los gastos</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Conoce la cifra minima que hay que vender para cubrir los gastos" type="radio" name="l49" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Conoce la cifra minima que hay que vender para cubrir los gastos" type="radio" name="l49" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Conoce la cifra minima que hay que vender para cubrir los gastos" type="radio" name="l49" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Conoce la cifra minima que hay que vender para cubrir los gastos" type="radio" name="l49" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Conoce la cifra minima que hay que vender para cubrir los gastos" id="l50" name="l50"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Sus productos o servicios satisfacen las necesidades del cliente</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Sus productos o servicios satisfacen las necesidades del cliente" type="radio" name="l51" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Sus productos o servicios satisfacen las necesidades del cliente" type="radio" name="l51" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Sus productos o servicios satisfacen las necesidades del cliente" type="radio" name="l51" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Sus productos o servicios satisfacen las necesidades del cliente" type="radio" name="l51" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Sus productos o servicios satisfacen las necesidades del cliente" id="l52" name="l52"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Ha realizado la mezcla de mercadeo</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha realizado la mezcla de mercadeo" type="radio" name="l53" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha realizado la mezcla de mercadeo" type="radio" name="l53" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha realizado la mezcla de mercadeo" type="radio" name="l53" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ha realizado la mezcla de mercadeo" type="radio" name="l53" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Ha realizado la mezcla de mercadeo" id="l54" name="l54"></textarea>
                        </td>
                    </tr>
                    <tr class="la-negra">
                        <td>
                            2.2.2 Imagen corporativa
                        </td>
                        <td>
                            <center>Si</center>
                        </td>
                        <td>
                            <center>No</center>
                        </td>
                        <td>
                            <center>En tramite</center>
                        </td>
                        <td>
                            <center>Le gustaria implementarlo</center>
                        </td>
                        <td>
                            <center>Comentarios</center>
                        </td>
                    </tr>
                    <tr>
                        <td>Tiene logo su empresa</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene logo su empresa" type="radio" name="l55" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene logo su empresa" type="radio" name="l55" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene logo su empresa" type="radio" name="l55" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene logo su empresa" type="radio" name="l55" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Tiene logo su empresa" id="l56" name="l56"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Tiene marca</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene marca" type="radio" name="l57" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene marca" type="radio" name="l57" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene marca" type="radio" name="l57" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene marca" type="radio" name="l57" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Tiene marca" id="l58" name="l58"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Tiene slogan</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene slogan" type="radio" name="l59" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene slogan" type="radio" name="l59" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene slogan" type="radio" name="l59" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene slogan" type="radio" name="l59" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Tiene slogan" id="l60" name="l60"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Al escuchar el nombre de su empresa las otras pesonas la reconocen</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Al escuchar el nombre de su empresa las otras pesonas la reconocen" type="radio" name="l61" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Al escuchar el nombre de su empresa las otras pesonas la reconocen" type="radio" name="l61" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Al escuchar el nombre de su empresa las otras pesonas la reconocen" type="radio" name="l61" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Al escuchar el nombre de su empresa las otras pesonas la reconocen" type="radio" name="l61" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Al escuchar el nombre de su empresa las otras pesonas la reconocen" id="l62" name="l62"></textarea>
                        </td>
                    </tr>
                    <tr class="la-negra">
                        <td>
                            2.2.3 Comunicación promocional
                        </td>
                        <td>
                            <center>Si</center>
                        </td>
                        <td>
                            <center>No</center>
                        </td>
                        <td>
                            <center>En tramite</center>
                        </td>
                        <td>
                            <center>Le gustaria implementarlo</center>
                        </td>
                        <td>
                            <center>Comentarios</center>
                        </td>
                    </tr>
                    <tr>
                        <td>Tiene fuerza de ventas</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene fuerza de ventas" type="radio" name="l63" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene fuerza de ventas" type="radio" name="l63" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene fuerza de ventas" type="radio" name="l63" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene fuerza de ventas" type="radio" name="l63" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Tiene fuerza de ventas" id="l64" name="l64"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Utiliza catálogos de sus productos o servicios</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza catálogos de sus productos o servicios" type="radio" name="l65" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza catálogos de sus productos o servicios" type="radio" name="l65" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza catálogos de sus productos o servicios" type="radio" name="l65" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza catálogos de sus productos o servicios" type="radio" name="l65" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Utiliza catálogos de sus productos o servicios" id="l66" name="l66"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Participa en ferias del sector</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Participa en ferias del sector" type="radio" name="l67" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Participa en ferias del sector" type="radio" name="l67" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Participa en ferias del sector" type="radio" name="l67" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Participa en ferias del sector" type="radio" name="l67" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Participa en ferias del sector" id="l68" name="l68"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Utiliza publicidad en medios (revistas,periodicos,radio,tv…)</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza publicidad en medios (revistas,periodicos,radio,tv…)" type="radio" name="l69" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza publicidad en medios (revistas,periodicos,radio,tv…)" type="radio" name="l69" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza publicidad en medios (revistas,periodicos,radio,tv…)" type="radio" name="l69" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza publicidad en medios (revistas,periodicos,radio,tv…)" type="radio" name="l69" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Utiliza publicidad en medios (revistas,periodicos,radio,tv…)" id="l70" name="l70"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Utiliza merchandising</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza merchandising" type="radio" name="l71" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza merchandising" type="radio" name="l71" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza merchandising" type="radio" name="l71" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza merchandising" type="radio" name="l71" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Utiliza merchandising" id="l72" name="l72"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Realiza publicidad directa</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza publicidad directa" type="radio" name="l73" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza publicidad directa" type="radio" name="l73" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza publicidad directa" type="radio" name="l73" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza publicidad directa" type="radio" name="l73" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Realiza publicidad directa" id="l74" name="l74"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Tiene pagina web</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene pagina web" type="radio" name="l75" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene pagina web" type="radio" name="l75" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene pagina web" type="radio" name="l75" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Tiene pagina web" type="radio" name="l75" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Tiene pagina web" id="l76" name="l76"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Realiza mercadeo virtual</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza mercadeo virtual" type="radio" name="l77" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza mercadeo virtual" type="radio" name="l77" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza mercadeo virtual" type="radio" name="l77" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza mercadeo virtual" type="radio" name="l77" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Realiza mercadeo virtual" id="l78" name="l78"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Utiliza publicidad exterior</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza publicidad exterior" type="radio" name="l79" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza publicidad exterior" type="radio" name="l79" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza publicidad exterior" type="radio" name="l79" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza publicidad exterior" type="radio" name="l79" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Utiliza publicidad exterior" id="l80" name="l80"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Utiliza marketing voz a voz</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza marketing voz a voz" type="radio" name="l81" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza marketing voz a voz" type="radio" name="l81" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza marketing voz a voz" type="radio" name="l81" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Utiliza marketing voz a voz" type="radio" name="l81" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Utiliza marketing voz a voz" id="l82" name="l82"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <center>
                                <h5>2.3 AREA FINANCIERA</h5>
                            </center>
                        </td>
                    </tr>
                    <tr class="la-negra">
                        <td>
                            2.3.1 Finanzas
                        </td>
                        <td>
                            <center>Si</center>
                        </td>
                        <td>
                            <center>No</center>
                        </td>
                        <td>
                            <center>En tramite</center>
                        </td>
                        <td>
                            <center>Le gustaria implementarlo</center>
                        </td>
                        <td>
                            <center>Comentarios</center>
                        </td>
                    </tr>
                    <tr>
                        <td>Lleva registros contables de las activides de su negocio</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva registros contables de las activides de su negocio" type="radio" name="l83" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva registros contables de las activides de su negocio" type="radio" name="l83" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva registros contables de las activides de su negocio" type="radio" name="l83" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva registros contables de las activides de su negocio" type="radio" name="l83" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Lleva registros contables de las activides de su negocio" id="l84" name="l84"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Cuenta con recursos económicos propios</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Cuenta con recursos económicos propios" type="radio" name="l85" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Cuenta con recursos económicos propios" type="radio" name="l85" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Cuenta con recursos económicos propios" type="radio" name="l85" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Cuenta con recursos económicos propios" type="radio" name="l85" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Cuenta con recursos económicos propios" id="l86" name="l86"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Realiza Estados Financieros por lo menos una vez al año</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza Estados Financieros por lo menos una vez al año" type="radio" name="l87" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza Estados Financieros por lo menos una vez al año" type="radio" name="l87" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza Estados Financieros por lo menos una vez al año" type="radio" name="l87" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza Estados Financieros por lo menos una vez al año" type="radio" name="l87" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Realiza Estados Financieros por lo menos una vez al año" id="l88" name="l88"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Realiza análisis a sus Estados Financieros</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza análisis a sus Estados Financieros" type="radio" name="l89" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza análisis a sus Estados Financieros" type="radio" name="l89" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza análisis a sus Estados Financieros" type="radio" name="l89" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Realiza análisis a sus Estados Financieros" type="radio" name="l89" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Realiza análisis a sus Estados Financieros" id="l90" name="l90"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Maneja cartera de clientes</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Maneja cartera de clientes" type="radio" name="l91" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Maneja cartera de clientes" type="radio" name="l91" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Maneja cartera de clientes" type="radio" name="l91" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Maneja cartera de clientes" type="radio" name="l91" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Maneja cartera de clientes" id="l92" name="l92"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <center>
                                <h5>2.4 AREA PRODUCTIVA</h5>
                            </center>
                        </td>
                    </tr>
                    <tr class="la-negra">
                        <td>
                            2.4.1 Proceso productivo
                        </td>
                        <td>
                            <center>Si</center>
                        </td>
                        <td>
                            <center>No</center>
                        </td>
                        <td>
                            <center>En tramite</center>
                        </td>
                        <td>
                            <center>Le gustaria implementarlo</center>
                        </td>
                        <td>
                            <center>Comentarios</center>
                        </td>
                    </tr>
                    <tr>
                        <td>Cuenta con activos para desarrollar su actividad productiva</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Cuenta con activos para desarrollar su actividad productiva" type="radio" name="l93" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Cuenta con activos para desarrollar su actividad productiva" type="radio" name="l93" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Cuenta con activos para desarrollar su actividad productiva" type="radio" name="l93" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Cuenta con activos para desarrollar su actividad productiva" type="radio" name="l93" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Cuenta con activos para desarrollar su actividad productiva" id="l94" name="l94"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Lleva inventarios de sus productos</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventarios de sus productos" type="radio" name="l95" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventarios de sus productos" type="radio" name="l95" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventarios de sus productos" type="radio" name="l95" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventarios de sus productos" type="radio" name="l95" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Lleva inventarios de sus productos" id="l96" name="l96"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Lleva inventario de Materias Primas</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventario de Materias Primas" type="radio" name="l97" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventario de Materias Primas" type="radio" name="l97" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventario de Materias Primas" type="radio" name="l97" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventario de Materias Primas" type="radio" name="l97" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Lleva inventario de Materias Primas" id="l98" name="l98"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Lleva inventario de productos terminados</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventario de productos terminados" type="radio" name="l99" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventario de productos terminados" type="radio" name="l99" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventario de productos terminados" type="radio" name="l99" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Lleva inventario de productos terminados" type="radio" name="l99" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Lleva inventario de productos terminados" id="l100" name="l100"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <center>
                                <h5>2.5 TICS</h5>
                            </center>
                        </td>
                    </tr>
                    <tr class="la-negra">
                        <td>
                            2.5.1 Dispone actualmente su empresa de estas tecnologías?
                        </td>
                        <td>
                            <center>Si</center>
                        </td>
                        <td>
                            <center>No</center>
                        </td>
                        <td>
                            <center>En tramite</center>
                        </td>
                        <td>
                            <center>Le gustaria implementarlo</center>
                        </td>
                        <td>
                            <center>Comentarios</center>
                        </td>
                    </tr>
                    <tr>
                        <td>Ordenadores de sobremesa</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ordenadores de sobremesa" type="radio" name="l101" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ordenadores de sobremesa" type="radio" name="l101" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ordenadores de sobremesa" type="radio" name="l101" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ordenadores de sobremesa" type="radio" name="l101" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Ordenadores de sobremesa" id="l102" name="l102"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Ordenadores portátiles y tabletas</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ordenadores portátiles y tabletas" type="radio" name="l103" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ordenadores portátiles y tabletas" type="radio" name="l103" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ordenadores portátiles y tabletas" type="radio" name="l103" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ordenadores portátiles y tabletas" type="radio" name="l103" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Ordenadores portátiles y tabletas" id="l104" name="l104"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Correo electrónico</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Correo electrónico" type="radio" name="l105" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Correo electrónico" type="radio" name="l105" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Correo electrónico" type="radio" name="l105" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Correo electrónico" type="radio" name="l105" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Correo electrónico" id="l106" name="l106"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Intranet</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Intranet" type="radio" name="l107" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Intranet" type="radio" name="l107" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Intranet" type="radio" name="l107" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Intranet" type="radio" name="l107" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Intranet" id="l108" name="l108"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Red de área local</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Red de área local" type="radio" name="l109" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Red de área local" type="radio" name="l109" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Red de área local" type="radio" name="l109" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Red de área local" type="radio" name="l109" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Red de área local" id="l110" name="l110"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Extranet</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Extranet" type="radio" name="l111" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Extranet" type="radio" name="l111" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Extranet" type="radio" name="l111" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Extranet" type="radio" name="l111" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Extranet" id="l112" name="l112"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Teléfonos móviles corporativos</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Teléfonos móviles corporativos" type="radio" name="l113" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Teléfonos móviles corporativos" type="radio" name="l113" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Teléfonos móviles corporativos" type="radio" name="l113" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Teléfonos móviles corporativos" type="radio" name="l113" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Teléfonos móviles corporativos" id="l114" name="l114"></textarea>
                        </td>
                    </tr>
                    <tr class="la-negra">
                        <td>
                            2.5.2 Qué aplicaciones informáticas actualmente tiene instaladas en los ordenadores de su empresa?
                        </td>
                        <td>
                            <center>Si</center>
                        </td>
                        <td>
                            <center>No</center>
                        </td>
                        <td>
                            <center>En tramite</center>
                        </td>
                        <td>
                            <center>Le gustaria implementarlo</center>
                        </td>
                        <td>
                            <center>Comentarios</center>
                        </td>
                    </tr>
                    <tr>
                        <td>Ofimática</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ofimática" type="radio" name="l115" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ofimática" type="radio" name="l115" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ofimática" type="radio" name="l115" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Ofimática" type="radio" name="l115" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Ofimática" id="l116" name="l116"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Paquetes contables</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Paquetes contables" type="radio" name="l117" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Paquetes contables" type="radio" name="l117" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Paquetes contables" type="radio" name="l117" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Paquetes contables" type="radio" name="l117" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Paquetes contables" id="l118" name="l118"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Gestión de facturación</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de facturación" type="radio" name="l119" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de facturación" type="radio" name="l119" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de facturación" type="radio" name="l119" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de facturación" type="radio" name="l119" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Gestión de facturación" id="l120" name="l120"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Gestión con entidades franquiciadas</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión con entidades franquiciadas" type="radio" name="l121" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión con entidades franquiciadas" type="radio" name="l121" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión con entidades franquiciadas" type="radio" name="l121" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión con entidades franquiciadas" type="radio" name="l121" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Gestión con entidades franquiciadas" id="l122" name="l122"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Control de almacén</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Control de almacén" type="radio" name="l123" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Control de almacén" type="radio" name="l123" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Control de almacén" type="radio" name="l123" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Control de almacén" type="radio" name="l123" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Control de almacén" id="l124" name="l124"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Gestión de pedidos a clientes</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de pedidos a clientes" type="radio" name="l125" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de pedidos a clientes" type="radio" name="l125" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de pedidos a clientes" type="radio" name="l125" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de pedidos a clientes" type="radio" name="l125" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Gestión de pedidos a clientes" id="l126" name="l126"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Gestión de pedidos a proveedores</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de pedidos a proveedores" type="radio" name="l127" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de pedidos a proveedores" type="radio" name="l127" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de pedidos a proveedores" type="radio" name="l127" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de pedidos a proveedores" type="radio" name="l127" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Gestión de pedidos a proveedores" id="l128" name="l128"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Gestión de impuestos</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de impuestos" type="radio" name="l129" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de impuestos" type="radio" name="l129" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de impuestos" type="radio" name="l129" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de impuestos" type="radio" name="l129" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Gestión de impuestos" id="l130" name="l130"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Gestión y administración de recursos humanos</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión y administración de recursos humanos" type="radio" name="l131" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión y administración de recursos humanos" type="radio" name="l131" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión y administración de recursos humanos" type="radio" name="l131" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión y administración de recursos humanos" type="radio" name="l131" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Gestión y administración de recursos humanos" id="l132" name="l132"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Aplicaciones de producción Fabricación de productos</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Aplicaciones de producción Fabricación de productos" type="radio" name="l133" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Aplicaciones de producción Fabricación de productos" type="radio" name="l133" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Aplicaciones de producción Fabricación de productos" type="radio" name="l133" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Aplicaciones de producción Fabricación de productos" type="radio" name="l133" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Aplicaciones de producción Fabricación de productos" id="l134" name="l134"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Gestión de distribución</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de distribución" type="radio" name="l135" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de distribución" type="radio" name="l135" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de distribución" type="radio" name="l135" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de distribución" type="radio" name="l135" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Gestión de distribución" id="l136" name="l136"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Servicios a clientes (Preventas /posventas)</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Servicios a clientes (Preventas /posventas)" type="radio" name="l137" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Servicios a clientes (Preventas /posventas)" type="radio" name="l137" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Servicios a clientes (Preventas /posventas)" type="radio" name="l137" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Servicios a clientes (Preventas /posventas)" type="radio" name="l137" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Servicios a clientes (Preventas /posventas)" id="l138" name="l138"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>Gestión de calidad</td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de calidad" type="radio" name="l139" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de calidad" type="radio" name="l139" value="NO"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de calidad" type="radio" name="l139" value="EN TRAMITE"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer"><input data-title="Gestión de calidad" type="radio" name="l139" value="LE GUSTARIA IMPLEMENTARLO"></label></center>
                        </td>
                        <td>
                            <textarea data-title="Comentarios Gestión de calidad" id="l140" name="l140"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <center>
                                <h4>3. OBSERVACIONES Y CONCLUSIONES</h4>
                            </center>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <textarea data-title="OBSERVACIONES Y CONCLUSIONES" id="l141" name="l141"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <center>
                                <h4>4. INTERÉS</h4>
                            </center>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            Le gustaría saber el resultado de este diagnóstico?
                        </td>
                        <td>
                            <center><label class="el-pointer">Si <input data-title="Le gustaría saber el resultado de este diagnóstico?" type="radio" name="l142" value="SI"></label></center>
                        </td>
                        <td>
                            <center><label class="el-pointer">No <input data-title="Le gustaría saber el resultado de este diagnóstico?" type="radio" name="l142" value="NO"></label></center>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <center>
                                De acuerdo a este diagnóstico, se realizará una propuesta de trabajo para su empresa.<br>Firme esta hoja si está interesado en que se le presente.
                            </center>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Firma encuestado
                        </td>
                        <td colspan="2">
                            <input data-title="Firma encuestado" type="file" name="l143" id="l143">
                        </td>
                        <td>
                            Cedula encuestado
                        </td>
                        <td colspan="2">
                            <!-- <textarea data-title="cedula encuestado" name="l144" id="l144"></textarea> -->
                            <input type="text" data-title="Cedula encuestado" name="l144" id="l144">
                        </td>
                    </tr>
                    <tr>
                        <td>Encuesta realizada por:</td>
                        <td colspan="2">
                            <!-- <textarea data-title="encuesta realizada por" name="l145" id="l145"></textarea> -->
                            <input type="text" data-title="Encuesta realizada por" name="l145" id="l145">
                        </td>
                        <td>Revizada por:</td>
                        <td colspan="2">
                            <!-- <textarea data-title="revizada por" name="l146" id="l146"></textarea> -->
                            <input type="text" data-title="Revizada por" name="l146" id="l146">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <br><br>
                            <center>
                                <button class="btn btn-success d-print-none" onclick="verificar();">ENVIAR RESPUESTAS</button>
                            </center>
                            <br><br>
                        </td>
                    </tr>
                </tbody>
            </table>


            
        </div>
    </div>
</div>
<div id="toast-container2" class="toast-top-center invisible" style="opacity: 0.79798;">
    <div class="toast-message toast-warning" id="toast-message"></div>
</div>
<script src="javascripts/diagnosticoEmpresarial.js"></script>