<?php

class DBGestionLibreria
{
    private ?PDO $conn = null;

    public function getConnection(): PDO
    {
        if ($this->conn !== null) {
            return $this->conn;
        }

        $file = __DIR__ . '/config.local.php';
        if (!is_file($file)) {
            error_log('Falta la configuracion/config.local.php');
            die('Error de configuración: El archivo de configuracion de la base de datos no existe.');
        }
        $config = require $file;

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config['host'],
            $config['port'],
            $config['dbname']
        );

        try {
            $this->conn = new PDO($dsn, $config['user'], $config['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Conexión fallida a la base de datos: ' . $e->getMessage());
            die('Disculpe, no se pudo conectar a la vase de datos. Por favor trate nuevamente.');
        }

        return $this->conn;
    }

    public function getTiendas() {
        $resultado = $this->getConnection()
                            ->query("SELECT * FROM tiendas")
                            ->fetchAll();
        return $resultado;
    }

    public function getTitulos(){
           $resultado = $this->getConnection()
                            ->query("SELECT * FROM titulos")
                            ->fetchAll();
        return $resultado;     
    }
}