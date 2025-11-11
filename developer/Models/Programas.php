<?php
require_once('../Config/PDOconn.php');

class Programas extends db
{
    function ListarProgramas()
    {
        $select =
            "SELECT 
            id_programa,
            codigo_programa,
            nombre_programa,
            resolucion_programa,
            valor_programa,
            valor_pension,
            valor_seguro,
            valor_asesor,
            id_areafk,
            realiza_practica,
            cantidad_practica,
            cantidad_seminario,
            realiza_diplomado,
            cantidad_diplomado,
            nombre_area,
            perfil_ocupacional,
            estado_programa
        FROM programa p
        INNER JOIN area a ON p.id_areafk=a.id_area
        ORDER BY nombre_programa ASC";
        $resultado = $this->table($select);
        return $resultado;
    }

    function EditarEstadoProgramas($codigo, $estado)
    {
        $sql = "UPDATE programa SET estado_programa = :estado WHERE id_programa = :id_programa";
        $parametros = array(
            ':id_programa' => $codigo, ':estado' => $estado
        );
        $resultado = $this->query($sql, $parametros);
        return $resultado;
    }

    function ValidarPrograma($codigo)
    {
        $sql = "SELECT trim(codigo_programa)as codigo_programa FROM programa WHERE codigo_programa = :codigo_programa";
        $params = array(
            ':codigo_programa' => $codigo
        );
        $res = $this->row($sql, $params);
        return $res;
    }

    function ValidarNombrePrograma($programa)
    {
        $sql = "SELECT trim(nombre_programa)as nombre_programa FROM programa WHERE nombre_programa IN (:nombre_programa)";
        $params = array(
            ':nombre_programa' => $programa
        );
        $res = $this->row($sql, $params);
        return $res;
    }

    function CargarAreas()
    {
        $select = "SELECT id_area as cod, nombre_area as nombre FROM area";
        $resultado = $this->table($select);
        return $resultado;
    }

    function ActualizarInfoProgramas($txtIdPrograma, $txtcodigoPrograma, $txtnombrePrograma, $txtresolucionPrograma, $txtValorPrograma, $txtValorPension, $txtValorSeguro, $txtSelectAreaPrograma, $txtRealizapractica, $txtPractica, $txtSeminario, $txtRealizadiplomado, $txtModulodiplomado, $txtperfil)
    {
        $update =
            "UPDATE programa SET 
                id_programa=:id_programa,
                codigo_programa=:codigo_programa,
                nombre_programa=:nombre_programa,
                resolucion_programa=:resolucion_programa,
                valor_programa=:valor_programa,
                valor_pension=:valor_pension,
                valor_seguro=:valor_seguro,
                id_areafk=:id_areafk,
                realiza_practica=:realiza_practica,
                cantidad_practica=:practica,
                cantidad_seminario=:seminario,
                realiza_diplomado=:realiza_diplomado,
                cantidad_diplomado=:cantidad_diplomado,
                perfil_ocupacional=:perfil_ocupacional
            WHERE id_programa=:id_programa";
        $params = array(
            ':id_programa' => $txtIdPrograma,
            ':codigo_programa' => $txtcodigoPrograma,
            ':nombre_programa' => $txtnombrePrograma,
            ':resolucion_programa' => $txtresolucionPrograma,
            ':valor_programa' => $txtValorPrograma,
            ':valor_pension' => $txtValorPension,
            ':valor_seguro' => $txtValorSeguro,
            ':id_areafk' => $txtSelectAreaPrograma,
            ':realiza_practica' => $txtRealizapractica,
            ':practica' => $txtPractica,
            ':seminario' => $txtSeminario,
            ':realiza_diplomado' => $txtRealizadiplomado,
            ':cantidad_diplomado' => $txtModulodiplomado,
            ':perfil_ocupacional' => $txtperfil
        );
        $resultado = $this->query($update, $params);
        return $resultado;
    }

    function RegistrarInfoProgramas($Codigo, $NombrePrograma, $ResolucionPrograma, $ValorPrograma, $ValorPension, $ValorSeguro, $SelectAreaPrograma, $Rrealizapractica, $Practica, $Seminario, $Rrealizadiplomado, $Rmodulodiplomado, $Rperfil)
    {
        $insert = 
        "INSERT INTO programa(
            codigo_programa,
            nombre_programa,
            resolucion_programa,
            valor_programa,
            valor_pension,
            valor_seguro,
            id_areafk,
            realiza_practica,
            cantidad_practica,
            cantidad_seminario,
            realiza_diplomado,
            cantidad_diplomado,
            perfil_ocupacional,
            estado_programa
        ) VALUES(
            :codigo_programa,
            :nombre_programa, 
            :resolucion_programa,
            :valor_programa, 
            :valor_pension,
            :valor_seguro,
            :id_areafk,
            :realiza_practica,
            :practica,
            :seminario,
            :realiza_diplomado,
            :cantidad_diplomado,
            :perfil_ocupacional,
            :estado_programa
        )";
        $parametros = array(
            ':codigo_programa' => $Codigo,
            ':nombre_programa' => $NombrePrograma,
            ':resolucion_programa' => $ResolucionPrograma,
            ':valor_programa' => $ValorPrograma,
            ':valor_pension' => $ValorPension,
            ':valor_seguro' => $ValorSeguro,
            ':id_areafk' => $SelectAreaPrograma,
            ':realiza_practica' => $Rrealizapractica,
            ':practica' => $Practica,
            ':seminario' => $Seminario,
            ':realiza_diplomado' => $Rrealizadiplomado,
            ':cantidad_diplomado' => $Rmodulodiplomado,
            ':perfil_ocupacional' => $Rperfil,
            ':estado_programa' => 'on'
        );
        $resultado = $this->query($insert, $parametros);
        return $resultado;
    }
    
    function Llamarprogramas($programa)
    {
        $select = 
        "SELECT 
            id_programa,
            nombre_programa,
            resolucion_programa,
            valor_programa,
            valor_pension,
            valor_seguro,
            valor_asesor,
            id_areafk,
            cantidad_practica,
            cantidad_seminario,
            realiza_practica,
            estado_programa
        FROM programa
        WHERE id_programa=:programa
        ORDER BY id_programa ASC";
        $params = array(
            ':programa' => $programa
        );
        $resultado = $this->table($select);
        return $resultado;
    }
}
