<div class="content-wrapper">
    <style>
        .boton-propio {
            cursor: pointer;
            margin: 5px;
            padding: 2px;
            /* background-color: #005cc8;
            color: #fff; */
            text-decoration: none;
            border-radius: 30px;
        }

        .boton-propio:hover {
            cursor: pointer;
            margin: 5px;
            padding: 3px;
            background-color: #335cc8;
            color: #fff;
            text-decoration: none;
        }

        table,
        td,
        h2,
        label {
            vertical-align: middle !important;
        }

        .la-negra {
            font-weight: bold;
        }

        /* textarea {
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
        } */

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
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box-header">
                                <h1 class="box-title"><B>Resultados diagnóstico de necesidades empresariales</B></h1>
                            </div>
                        </div>
                        <div class="box-body">
                            <div class="box-body">


                                <ul class="nav nav-pills">
                                    <li id="uno_" class="active"><a data-toggle="tab" href="#uno">Individuales <i class="fa fa-briefcase" style="font-size:24px"></i></a></li>
                                    <li id="dos_" class=""><a data-toggle="tab" href="#dos">Globales <i class="fa fa-calendar-check-o" style="font-size:24px"></i> <span class="badge"></span></a></li>
                                </ul>
                            </div>
                            <div class="tab-content">
                                <div id="uno" class="tab-pane fade in active">
                                    <div class="box-body">
                                        <div class="col-md-4">
                                            <select name="selector_empresa" id="selector_empresa" class="form-control"></select>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="buscador_empresa" id="buscador_empresa" class="form-control" placeholder="Buscar empresa">
                                        </div>
                                        <div class="col-md-4" id="enlaces_coincidencias"></div>
                                    </div>
                                    <div class="box-body">
                                        <div id="pagina" class="col-md-12 hide"><br><br>
                                            <table class="table table-bordered table-hover table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td colspan="6">
                                                            <center>
                                                                <h4>1. INFORMACIÓN GENERAL UNIDAD PRODUCTIVA</h4>
                                                            </center>
                                                        </td>
                                                    </tr>
                                                    <tr id="l1">
                                                        <td style="width: 30%;" colspan="2" class="la-negra">
                                                            CLASIFICACIÓN:
                                                        </td>
                                                        <td colspan="4">
                                                            <div name="l1"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="la-negra">Sector:</td>
                                                        <td colspan="2">
                                                            <div name="l2" id="l2"></div>
                                                        </td>
                                                        <td class="la-negra">Subsector:</td>
                                                        <td colspan="2">
                                                            <div name="l3" id="l3"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.1 nombre de la empresa</td>
                                                        <td colspan="5">
                                                            <div name="l4" id="l4"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.2 actividad que desempeña</td>
                                                        <td colspan="5">
                                                            <div name="l5" id="l5"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.3 tipos de productos</td>
                                                        <td colspan="5">
                                                            <div name="l6" id="l6"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.4 representante legal</td>
                                                        <td colspan="5">
                                                            <div name="l7" id="l7"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.5 direccion</td>
                                                        <td colspan="5">
                                                            <div name="l8" id="l8"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.6 nombre del encuestado</td>
                                                        <td colspan="5">
                                                            <div name="l9" id="l9"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.7 cargo</td>
                                                        <td colspan="5">
                                                            <div name="l10" id="l10"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.8 telefono</td>
                                                        <td colspan="5">
                                                            <div name="l11" id="l11"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.9 correo electrónico</td>
                                                        <td colspan="5">
                                                            <div name="l12" id="l12"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.10 n° empleados</td>
                                                        <td colspan="1">
                                                            <div name="l13" id="l13"></div>
                                                        </td>
                                                        <td colspan="2">1.11 tiempo de creación</td>
                                                        <td colspan="2">
                                                            <div name="l14" id="l14"></div>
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
                                                            <center>Respuesta</center>
                                                        </td>
                                                        <td colspan="4">
                                                            <center>Comentarios</center>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Camara de comercio</td>
                                                        <td>
                                                            <div name="l15"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l16" name="l16"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Rut</td>
                                                        <td>
                                                            <div name="l17"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l18" name="l18"></div>
                                                        </td>
                                                    </tr>
                                                    <tr class="la-negra">
                                                        <td>
                                                            2.1.2 Aspectos organizacionales
                                                        </td>
                                                        <td>
                                                            <center>Respuesta</center>
                                                        </td>
                                                        <td colspan="4">
                                                            <center>Comentarios</center>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Realiza planeación estratégica anual</td>
                                                        <td>
                                                            <div name="l19"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l20" name="l20"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>El Organigrama está publicado en un lugar visible</td>
                                                        <td>
                                                            <div name="l21"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l22" name="l22"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Realiza anualmente la matriz DOFA de su empresa</td>
                                                        <td>
                                                            <div name="l23"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l24" name="l24"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tiene su empresa establecidos los formatos a utilizar para las diferentes procesos en el desarrollo de sus actividades</td>
                                                        <td>
                                                            <div name="l25"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l26" name="l26"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tiene establecida un área especifica para el Archivo</td>
                                                        <td>
                                                            <div name="l27"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l28" name="l28"></div>
                                                        </td>
                                                    </tr>
                                                    <tr class="la-negra">
                                                        <td>
                                                            2.1.3 Recursos humanos
                                                        </td>
                                                        <td>
                                                            <center>Respuesta</center>
                                                        </td>
                                                        <td colspan="4">
                                                            <center>Comentarios</center>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tiene un manual de procedimientos</td>
                                                        <td>
                                                            <div name="l29"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l30" name="l30"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tiene un manual de funciones</td>
                                                        <td>
                                                            <div name="l31"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l32" name="l32"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tiene un reglamento interno de trabajo</td>
                                                        <td>
                                                            <div name="l33"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l34" name="l34"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Realiza contrato laboral con el trabajador</td>
                                                        <td>
                                                            <div name="l35"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l36" name="l36"></div>
                                                        </td>
                                                    </tr>
                                                    <tr class="la-negra">
                                                        <td>
                                                            2.1.4 Aspectos ambientales y seguridad industrial
                                                        </td>
                                                        <td>
                                                            <center>Respuesta</center>
                                                        </td>
                                                        <td colspan="4">
                                                            <center>Comentarios</center>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tiene un programa de salud ocupacional</td>
                                                        <td>
                                                            <div name="l37"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l38" name="l38"></div>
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
                                                            <center>Respuesta</center>
                                                        </td>
                                                        <td colspan="4">
                                                            <center>Comentarios</center>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Dispone de un plan de mercadeo</td>
                                                        <td>
                                                            <div name="l39"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l40" name="l40"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Existe un responsable del area de mercadeo</td>
                                                        <td>
                                                            <div name="l41"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l42" name="l42"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Existen estrategias de mercadeo</td>
                                                        <td>
                                                            <div name="l43"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l44" name="l44"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Ha segmentado su mercado</td>
                                                        <td>
                                                            <div name="l45"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l46" name="l46"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Ha identificado sus clientes potenciales</td>
                                                        <td>
                                                            <div name="l47"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l48" name="l48"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Conoce la cifra minima que hay que vender para cubrir los gastos</td>
                                                        <td>
                                                            <div name="l49"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l50" name="l50"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Sus productos o servicios satisfacen las necesidades del cliente</td>
                                                        <td>
                                                            <div name="l51"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l52" name="l52"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Ha realizado la mezcla de mercadeo</td>
                                                        <td>
                                                            <div name="l53"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l54" name="l54"></div>
                                                        </td>
                                                    </tr>
                                                    <tr class="la-negra">
                                                        <td>
                                                            2.2.2 Imagen corporativa
                                                        </td>
                                                        <td>
                                                            <center>Respuesta</center>
                                                        </td>
                                                        <td colspan="4">
                                                            <center>Comentarios</center>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tiene logo su empresa</td>
                                                        <td>
                                                            <div name="l55"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l56" name="l56"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tiene marca</td>
                                                        <td>
                                                            <div name="l57"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l58" name="l58"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tiene slogan</td>
                                                        <td>
                                                            <div name="l59"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l60" name="l60"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Al escuchar el nombre de su empresa las otras pesonas la reconocen</td>
                                                        <td>
                                                            <div name="l61"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l62" name="l62"></div>
                                                        </td>
                                                    </tr>
                                                    <tr class="la-negra">
                                                        <td>
                                                            2.2.3 Comunicación promocional
                                                        </td>
                                                        <td>
                                                            <center>Respuesta</center>
                                                        </td>
                                                        <td colspan="4">
                                                            <center>Comentarios</center>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tiene fuerza de ventas</td>
                                                        <td>
                                                            <div name="l63"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l64" name="l64"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Utiliza catálogos de sus productos o servicios</td>
                                                        <td>
                                                            <div name="l65"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l66" name="l66"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Participa en ferias del sector</td>
                                                        <td>
                                                            <div name="l67"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l68" name="l68"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Utiliza publicidad en medios (revistas,periodicos,radio,tv…)</td>
                                                        <td>
                                                            <div name="l69"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l70" name="l70"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Utiliza merchandising</td>
                                                        <td>
                                                            <div name="l71"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l72" name="l72"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Realiza publicidad directa</td>
                                                        <td>
                                                            <div name="l73"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l74" name="l74"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tiene pagina web</td>
                                                        <td>
                                                            <div name="l75"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l76" name="l76"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Realiza mercadeo virtual</td>
                                                        <td>
                                                            <div name="l77"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l78" name="l78"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Utiliza publicidad exterior</td>
                                                        <td>
                                                            <div name="l79"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l80" name="l80"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Utiliza marketing voz a voz</td>
                                                        <td>
                                                            <div name="l81"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l82" name="l82"></div>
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
                                                            <center>Respuesta</center>
                                                        </td>
                                                        <td colspan="4">
                                                            <center>Comentarios</center>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Lleva registros contables de las activides de su negocio</td>
                                                        <td>
                                                            <div name="l83"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l84" name="l84"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Cuenta con recursos económicos propios</td>
                                                        <td>
                                                            <div name="l85"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l86" name="l86"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Realiza Estados Financieros por lo menos una vez al año</td>
                                                        <td>
                                                            <div name="l87"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l88" name="l88"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Realiza análisis a sus Estados Financieros</td>
                                                        <td>
                                                            <div name="l89"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l90" name="l90"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Maneja cartera de clientes</td>
                                                        <td>
                                                            <div name="l91"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l92" name="l92"></div>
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
                                                            <center>Respuesta</center>
                                                        </td>
                                                        <td colspan="4">
                                                            <center>Comentarios</center>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Cuenta con activos para desarrollar su actividad productiva</td>
                                                        <td>
                                                            <div name="l93"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l94" name="l94"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Lleva inventarios de sus productos</td>
                                                        <td>
                                                            <div name="l95"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l96" name="l96"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Lleva inventario de Materias Primas</td>
                                                        <td>
                                                            <div name="l97"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l98" name="l98"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Lleva inventario de productos terminados</td>
                                                        <td>
                                                            <div name="l99"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l100" name="l100"></div>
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
                                                            <center>Respuesta</center>
                                                        </td>
                                                        <td colspan="4">
                                                            <center>Comentarios</center>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Ordenadores de sobremesa</td>
                                                        <td>
                                                            <div name="l101"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l102" name="l102"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Ordenadores portátiles y tabletas</td>
                                                        <td>
                                                            <div name="l103"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l104" name="l104"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Correo electrónico</td>
                                                        <td>
                                                            <div name="l105"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l106" name="l106"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Intranet</td>
                                                        <td>
                                                            <div name="l107"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l108" name="l108"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Red de área local</td>
                                                        <td>
                                                            <div name="l109"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l110" name="l110"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Extranet</td>
                                                        <td>
                                                            <div name="l111"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l112" name="l112"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Teléfonos móviles corporativos</td>
                                                        <td>
                                                            <div name="l113"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l114" name="l114"></div>
                                                        </td>
                                                    </tr>
                                                    <tr class="la-negra">
                                                        <td>
                                                            2.5.2 Qué aplicaciones informáticas actualmente tiene instaladas en los ordenadores de su empresa?
                                                        </td>
                                                        <td>
                                                            <center>Respuesta</center>
                                                        </td>
                                                        <td colspan="4">
                                                            <center>Comentarios</center>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Ofimática</td>
                                                        <td>
                                                            <div name="l115"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l116" name="l116"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Paquetes contables</td>
                                                        <td>
                                                            <div name="l117"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l118" name="l118"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gestión de facturación</td>
                                                        <td>
                                                            <div name="l119"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l120" name="l120"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gestión con entidades franquiciadas</td>
                                                        <td>
                                                            <div name="l121"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l122" name="l122"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Control de almacén</td>
                                                        <td>
                                                            <div name="l123"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l124" name="l124"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gestión de pedidos a clientes</td>
                                                        <td>
                                                            <div name="l125"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l126" name="l126"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gestión de pedidos a proveedores</td>
                                                        <td>
                                                            <div name="l127"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l128" name="l128"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gestión de impuestos</td>
                                                        <td>
                                                            <div name="l129"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l130" name="l130"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gestión y administración de recursos humanos</td>
                                                        <td>
                                                            <div name="l131"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l132" name="l132"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Aplicaciones de producción Fabricación de productos</td>
                                                        <td>
                                                            <div name="l133"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l134" name="l134"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gestión de distribución</td>
                                                        <td>
                                                            <div name="l135"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l136" name="l136"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Servicios a clientes (Preventas /posventas)</td>
                                                        <td>
                                                            <div name="l137"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l138" name="l138"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gestión de calidad</td>
                                                        <td>
                                                            <div name="l139"></div>
                                                        </td>
                                                        <td colspan="4">
                                                            <div id="l140" name="l140"></div>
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
                                                            <div id="l141" name="l141"></div>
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
                                                        <td colspan="2">
                                                            <div name="l142"></div>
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
                                                            <div name="l144" id="l144"></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Encuesta realizada por:</td>
                                                        <td colspan="2">
                                                            <div name="l145" id="l145"></div>
                                                        </td>
                                                        <td>Revizada por:</td>
                                                        <td colspan="2">
                                                            <div name="l146" id="l146"></div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="dos" class="tab-pane">
                                    <div class="box-body">
                                        <div class="row" id="aqui-entrada">
                                            <!-- <div class="">
                                                <canvas width="400" height="400" id="editor"></canvas>
                                            </div> -->
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="javascripts/funciones_rapidas.js"></script>
<script src="javascripts/gestionarResultadosDiagnosticoEmpresarial.js"></script>
<!-- <script src="package/dist/chart.js"></script> -->
<!-- <script src="Flotr2-master/flotr2.min.js"></script> -->