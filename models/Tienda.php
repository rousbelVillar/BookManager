<?php
require_once __DIR__ . '/../config/database.php';

// Lives here because header.php is yours and has no e(); the form needs it
if (!function_exists('e')) {
    function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
}

class Tienda
{
    const CAMPOS = ['id_tienda', 'nombre_tienda', 'direcc_tienda', 'ciudad', 'estado', 'pais', 'cod_postal', 'terminos'];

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
        return array_map(fn() => 'Obligatorio', array_filter($d, fn($v) => $v === ''));
    }

    public function find(string $id): ?array
    {
        $s = $this->pdo->prepare('SELECT * FROM tiendas WHERE id_tienda = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public function guardar(array $d, bool $nuevo): void
    {
        $cols = array_keys($d);
        $sql = $nuevo
            ? 'INSERT INTO tiendas (' . implode(',', $cols) . ') VALUES (:' . implode(',:', $cols) . ')'
            : 'UPDATE tiendas SET ' . implode(',', array_map(fn($c) => "$c = :$c", array_diff($cols, ['id_tienda']))) . ' WHERE id_tienda = :id_tienda';
        $this->pdo->prepare($sql)->execute($d);
    }

    public function ventas(string $id): int
    {
        $s = $this->pdo->prepare('SELECT COUNT(*) FROM ventas WHERE id_tienda = ?');
        $s->execute([$id]);
        return (int) $s->fetchColumn();
    }

    public function eliminar(string $id): void
    {
        $this->pdo->prepare('DELETE FROM tiendas WHERE id_tienda = ?')->execute([$id]);
    }
}