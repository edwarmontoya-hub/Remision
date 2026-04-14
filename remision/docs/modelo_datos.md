# Documentación del Modelo de Datos - Sistema de Remisiones

## Esquema de Base de Datos: `remision`

### Tablas de Referencia

#### `barrios`
| Columna | Tipo | Descripción |
|---------|------|-------------|
| Codigo | varchar(2) | PK - Código del barrio |
| descripcion | varchar(30) | Nombre del barrio |

#### `eps`
| Columna | Tipo | Descripción |
|---------|------|-------------|
| codigo_eps | varchar(6) | PK - Código EPS |
| nombre_eps | varchar(50) | Nombre de la EPS |
| Estado | varchar(20) | Activo/Inactivo |

#### `remision_pyp`
| Columna | Tipo | Descripción |
|---------|------|-------------|
| Codigo | varchar(2) | PK - Código de estado PYP |
| descripcion | varchar(100) | Descripción del estado |

#### `remision_secretaria`
| Columna | Tipo | Descripción |
|---------|------|-------------|
| Codigo | varchar(2) | PK - Código de estado |
| descripcion | varchar(100) | Descripción del estado |

---

### Tablas de Aplicación

#### `tbl_usuario`
| Columna | Tipo | Descripción |
|---------|------|-------------|
| Id | int(11) | PK - ID autoincrement |
| Identificacion | varchar(15) | Número de identificación |
| Tipo_id | varchar(2) | Tipo de documento |
| Nombres | varchar(50) | Nombres |
| Apellidos | varchar(50) | Apellidos |
| Sexo | varchar(10) | Género |
| Fecha_nacimiento | date | Fecha de nacimiento |
| Direccion | varchar(50) | Dirección |
| Telefono | varchar(15) | Teléfono fijo |
| Celular | varchar(15) | Teléfono móvil |
| Barrio | varchar(2) | FK → barrios.Codigo |
| Aseguradora | varchar(100) | EPS del usuario |
| Identificacion_cotizante | varchar(15) | ID del cotizante |

#### `tbl_remision` (435 columnas)
Tabla principal de remisiones con datos de múltiples programas de salud.

##### Campos Clave
| Columna | Tipo | Descripción |
|---------|------|-------------|
| Id | int(11) | PK - ID de remisión |
| Tipo_id | varchar(2) | Tipo de documento |
| Identificacion | varchar(15) | FK → tbl_usuario.Identificacion |
| Fecha_visita | date | Fecha de la visita |
| Fecha_digitacion | date | Fecha de registro |
| Edad | int(3) | Edad del paciente |
| Programa | varchar(50) | Programa al que pertenece |

##### Programas Soportados
- programa familia
- Programa Salud Oral (Cero Caries)
- Programa Cuidadores
- (Otros programas de secretaría)

##### Campos Dinámicos (muchos campos de tipo)
Cada programa tiene campos específicos con prefijos:
- `F_` = Fecha del programa
- Campos de estado (varchar 100)
- Campos de observación (varchar 180)

#### `usuarios` (Sistema de autenticación)
| Columna | Tipo | Descripción |
|---------|------|-------------|
| login | varchar(50) | PK - Nombre de usuario |
| clave | varchar(15) | Contraseña (ACTUALMENTE SIN HASH) |
| tipo | varchar(60) | Rol/Tipo de usuario |

#### `usuario_opcion`
| Columna | Tipo | Descripción |
|---------|------|-------------|
| login | varchar(50) | FK → usuarios.login |
| opcion | varchar(100) | Nombre de la opción |
| Pagina | varchar(100) | URL de la página |

---

## Índices

### tbl_remision
- PRIMARY KEY: `Id`
- INDEX: `Identificacion`
- INDEX: `Programa`
- INDEX: `Fecha_digitacion`

### tbl_usuario
- PRIMARY KEY: `Id`
- UNIQUE: `Identificacion`

---

## Relaciones

```
usuarios ─────┬───── usuario_opcion
              │
              └─── (login)

tbl_usuario ──┬─── tbl_remision
              │    (Identificacion)
              │
              └─── barrios
                   (Barrio)

eps ────────── tbl_remision
(Aseguradora)  (Aseguradora)
```

---

## Observaciones

1. **Sin foreign keys definidas**: El modelo NO tiene restricciones de FK en la BD
2. **Fechas '0000-00-00'**: Muchos campos fecha contienen '0000-00-00' en lugar de NULL
3. **Desnormalización**: tbl_remision contiene datos de múltiples programas en una sola tabla
4. **Contraseñas en texto plano**: La tabla usuarios almacena contraseñas sin hash
