<?php
require_once __DIR__ . '/../Models/RemisionModel.php';

class RemisionModelExtended extends RemisionModel
{
    public function findById(int $id, bool $includeNullDates = true): ?array
    {
        $result = $this->db->query(
            "SELECT * FROM {$this->table} WHERE Id = ?",
            [$id]
        );
        $row = $result->fetch_assoc();
        
        if (!$row) {
            return null;
        }

        if ($includeNullDates) {
            $row = $this->convertDatesToNull($row);
        }
        
        return $row;
    }

    public function fetchAllWithNullDates(string $sql, array $params = []): array
    {
        $result = $this->db->query($sql, $params);
        $data = [];
        
        while ($row = $result->fetch_assoc()) {
            $data[] = $this->convertDatesToNull($row);
        }
        
        return $data;
    }

    private function convertDatesToNull(array $row): array
    {
        foreach ($row as $key => $value) {
            if ($value === '0000-00-00' || $value === '0000-00-00 00:00:00') {
                $row[$key] = null;
            }
        }
        return $row;
    }

    public function findByDateRange(string $field, string $desde, string $hasta): array
    {
        return $this->fetchAllWithNullDates(
            "SELECT * FROM {$this->table} 
             WHERE {$field} BETWEEN ? AND ? 
             ORDER BY {$field} DESC",
            [$desde, $hasta]
        );
    }

    public function getMonthlyStats(int $year): array
    {
        return $this->db->fetchAll(
            "SELECT 
                MONTH(Fecha_digitacion) as mes,
                COUNT(*) as total
             FROM {$this->table}
             WHERE YEAR(Fecha_digitacion) = ?
             GROUP BY MONTH(Fecha_digitacion)
             ORDER BY mes",
            [$year]
        );
    }

    public function getProgramsByStatus(): array
    {
        return $this->db->fetchAll(
            "SELECT 
                Programa,
                COUNT(*) as total,
                SUM(CASE WHEN Fecha_digitacion >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 1 ELSE 0 END) as ultimo_mes
             FROM {$this->table}
             GROUP BY Programa
             ORDER BY total DESC"
        );
    }
}
