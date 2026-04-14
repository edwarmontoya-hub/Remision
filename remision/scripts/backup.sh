#!/bin/bash
# Script de Backup de Base de Datos - Sistema Remisiones
# Uso: ./scripts/backup.sh

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/ backups/remisiones"
DB_NAME="remision"
DB_USER="root"
DB_PASS=""

mkdir -p "$BACKUP_DIR"

echo "Iniciando backup de base de datos..."

mysqldump -u "$DB_USER" ${DB_PASS:+-p"$DB_PASS"} "$DB_NAME" > "$BACKUP_DIR/remision_$DATE.sql"

if [ $? -eq 0 ]; then
    echo "Backup completado: $BACKUP_DIR/remision_$DATE.sql"
    
    gzip "$BACKUP_DIR/remision_$DATE.sql"
    echo "Archivo comprimido: $BACKUP_DIR/remision_$DATE.sql.gz"
    
    find "$BACKUP_DIR" -name "remision_*.sql.gz" -mtime +30 -delete
    echo "Backups anteriores a 30 días eliminados"
else
    echo "ERROR: Falló el backup"
    exit 1
fi
