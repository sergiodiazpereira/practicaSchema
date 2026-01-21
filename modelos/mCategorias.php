<?php
    require_once __DIR__.'/../config/conexion.php';
    /**
     * Este es el modelo de la gestion de categorías
     */
    class MCategorias extends Conexion{

        function __construct(){
            parent::__construct();
            
        }
        
        /**
         * Lista todas las categorias.
         * 
         * @return array
         */
        public function listar(){
            $sql = "SELECT * FROM tipo_asoc ORDER BY nombre;";
            $resultado = $this->conexion->query($sql);
            $datos = $resultado->fetchAll(PDO::FETCH_ASSOC);

            return $datos;
        }


        /**
         * Obtiene una categoria por su ID.
         *
         * Recoge:
         *  - GET['idCategoria']
         *
         * @return array
         */
        public function obtenerPorId(){
            $idCategoria = $_GET['idTipoAsoc'];

            $sql = "SELECT * FROM tipo_asoc WHERE idTipoAsoc = $idCategoria;";
            $resultado = $this->conexion->query($sql);
            $datos = $resultado->fetch(PDO::FETCH_ASSOC);

            return $datos;
        }


        /**
         * Summary of insertar
         * @return bool esta funcion realiza el insert en la base de datos en la tabla categoria
         */
        public function insertar(){
            try {
                $categoria = $_POST["categoria"];
                $sql = "INSERT INTO tipo_asoc (nombre) VALUES ('$categoria');";
                $this->conexion->query($sql);

                return true;
            } catch (PDOException $e) {
                return false;
            }
        }


        /**
         * Modifica varias categorias a la vez.
         *
         * Recoge POST:
         *  - nombre[id] = texto nuevo
         *
         * @return bool true si la modificacion fue exitosa.
         */
        public function modificar(){
            try {
                foreach ($_POST['nombre'] as $id => $desc) {
                    $sql = "UPDATE tipo_asoc SET nombre = '$desc' WHERE idTipoAsoc = $id;";
                    echo $sql;
                    echo "<br/><br/>";
                    $resultado = $this->conexion->query($sql);

                    /* Detectamos si el input que se está ejecutando es el que lleva la inyección */
                    while ($resultado && $resultado->nextRowset()) {
                        $resultadoSelect = $resultado->fetchAll(PDO::FETCH_ASSOC);
                        if (!empty($resultadoSelect)) {
                            print_r($resultadoSelect);
                        }
                    }
                }

                return true;
            } catch (Exception $e) {
                return false;
            }
        }


        /**
         * Borra una categoria y sus relaciones.
         *
         * Recoge:
         *  - GET['idCategoria']
         *
         * @return bool true si el borrado fue realizado con exito.
         */
        public function borrar(){
            try {
                $idCategoria = $_GET['idCategoria'];

                $sql = "DELETE FROM tipo_asoc WHERE idTipoAsoc = $idCategoria;";
                $this->conexion->query($sql);

                return true;

            } catch (Exception $e) {
                return false;
            }
        }


        /** 
         * Summary of obtenerCategorias
         * @return bool|PDOStatement esta funcion retorna las categorias que tenemos
         */
        public function obtenerCategorias(){
            $sql = "SELECT * FROM tipo_asoc;";
            $resultado = $this->conexion->query($sql);
            $datos = $resultado->fetchAll(PDO::FETCH_ASSOC);

            return $datos;
        }

        public function buscarAsociacionUsandoCategoria(){
            $idCategoria = $_GET['idTipoAsoc'];

            $sql = "SELECT nombre FROM asociacion WHERE idTipoAsoc = $idCategoria LIMIT 1;";
            $resultado = $this->conexion->query($sql);
            $datos = $resultado->fetch(PDO::FETCH_ASSOC);

            return $datos;
        }
    }
?>