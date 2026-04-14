<?php
require_once __DIR__ . '/Model.php';

class UsuarioModel extends Model
{
    protected string $table = 'tbl_usuario';

    public function findByIdentificacion(string $identificacion): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE Identificacion = ?",
            [$identificacion]
        );
    }

    public function existe(string $identificacion): bool
    {
        $result = $this->db->fetchOne(
            "SELECT Id FROM {$this->table} WHERE Identificacion = ?",
            [$identificacion]
        );
        return $result !== null;
    }

    public function getBarrios(): array
    {
        return $this->db->fetchAll("SELECT * FROM barrios ORDER BY descripcion");
    }

    public function getEps(): array
    {
        return $this->db->fetchAll("SELECT * FROM eps WHERE Estado = 'Activo' ORDER BY nombre_eps");
    }

    public function getProgramas(): array
    {
        return $this->db->fetchAll("SELECT DISTINCT Programa FROM tbl_remision ORDER BY Programa");
    }
}
