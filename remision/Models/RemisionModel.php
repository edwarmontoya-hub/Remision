<?php
require_once __DIR__ . '/Model.php';

class RemisionModel extends Model
{
    protected string $table = 'tbl_remision';

    public function findByIdentificacion(string $identificacion): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE Identificacion = ? ORDER BY Id DESC",
            [$identificacion]
        );
    }

    public function findByPrograma(string $programa): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE Programa = ? ORDER BY Id DESC",
            [$programa]
        );
    }

    public function findByFechaDigitacion(string $desde, string $hasta): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE Fecha_digitacion BETWEEN ? AND ? ORDER BY Id DESC",
            [$desde, $hasta]
        );
    }

    public function getEstadisticas(): array
    {
        return $this->db->fetchAll("
            SELECT 
                Programa,
                COUNT(*) as total,
                MIN(Fecha_digitacion) as primera_fecha,
                MAX(Fecha_digitacion) as ultima_fecha
            FROM {$this->table}
            GROUP BY Programa
            ORDER BY total DESC
        ");
    }

    public function search(string $termino): array
    {
        $termino = "%{$termino}%";
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} 
             WHERE Identificacion LIKE ? 
                OR Nombres LIKE ? 
                OR Apellidos LIKE ?
             ORDER BY Id DESC LIMIT 100",
            [$termino, $termino, $termino]
        );
    }
}
