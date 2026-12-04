<?php
require_once __DIR__ . '/../config/database.php';

class Titulo
{
    const CAMPOS     = ['id_titulo', 'titulo', 'tipo', 'id_pub', 'precio', 'avance', 'total_ventas', 'notas', 'fecha_pub', 'contrato'];
    const TIPOS      = ['business', 'mod_cook', 'popular_comp', 'psychology', 'trad_cook', 'UNDECIDED'];
    const NUMERICOS  = ['precio', 'avance', 'total_ventas'];
    const OPCIONALES = ['precio', 'avance', 'total_ventas', 'notas'];

    private PDO $pdo;

    public function __construct() { $this->pdo = (new DBGestionLibreria())->getConnection(); }

    public static function datos(array $post): array
    {
        $d = [];
        foreach (self::CAMPOS as $c) $d[$c] = trim((string) ($post[$c] ?? ''));
        return $d;
    }

    public static function errores(array $d): array
    {
        $err = [];
        foreach ($d as $c => $v) {
            if ($v === '' && !in_array($c, self::OPCIONALES)) $err[$c] = 'Obligatorio';
            elseif ($v !== '' && in_array($c, self::NUMERICOS) && !is_numeric($v)) $err[$c] = 'Debe ser un número';
        }
        if (!isset($err['fecha_pub']) && !strtotime($d['fecha_pub'])) $err['fecha_pub'] = 'Fecha inválida';
        return $err;
    }

    public function find(string $id): ?array
    {
        $s = $this->pdo->prepare('SELECT * FROM titulos WHERE id_titulo = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public function publicadores(): array
    {
        return $this->pdo->query('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub')
                         ->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function guardar(array $d, bool $nuevo): void
    {
        foreach (self::NUMERICOS as $c) if ($d[$c] === '') $d[$c] = null;

        $cols = array_keys($d);
        $sql = $nuevo
            ? 'INSERT INTO titulos (' . implode(',', $cols) . ') VALUES (:' . implode(',:', $cols) . ')'
            : 'UPDATE titulos SET ' . implode(',', array_map(fn($c) => "$c = :$c", array_diff($cols, ['id_titulo']))) . ' WHERE id_titulo = :id_titulo';
        $this->pdo->prepare($sql)->execute($d);
    }

    public function relacionados(string $id): int
    {
        $s = $this->pdo->prepare(
            'SELECT (SELECT COUNT(*) FROM detalle_venta WHERE id_titulo = ?)
                  + (SELECT COUNT(*) FROM titulo_autor  WHERE id_titulo = ?)
                  + (SELECT COUNT(*) FROM derechos      WHERE id_titulo = ?)'
        );
        $s->execute([$id, $id, $id]);
        return (int) $s->fetchColumn();
    }

    public function eliminar(string $id): void
    {
        $this->pdo->prepare('DELETE FROM titulos WHERE id_titulo = ?')->execute([$id]);
    }
}