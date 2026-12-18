
-- 1  Practicantes
CREATE TABLE practicantes (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE, 
    meta_horas INTEGER,                  --(RN-05: sin umbral no hay alerta)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL            -- Borrado logico
);

-- 2 Registro horas
CREATE TABLE registro_horas (
    id SERIAL PRIMARY KEY,
    practicante_id INTEGER NOT NULL REFERENCES practicantes(id) ON DELETE RESTRICT,
    fecha DATE NOT NULL CHECK (fecha <= CURRENT_DATE), --prohibir fechas a nivel de la base de datos
    horas INTEGER NOT NULL CHECK (horas > 0),        
    tipo VARCHAR(10) NOT NULL CHECK (tipo IN ('CARGA', 'DESCUENTO')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL            -- borrado logico
);

-- 3 Auditoria de acciones (sencillo)
CREATE TABLE bitacora (
    id SERIAL PRIMARY KEY,
    tabla VARCHAR(50) NOT NULL,
    registro_id INTEGER NOT NULL,
    accion VARCHAR(20) NOT NULL,         -- si se hace un insert update o anular lo detecta
    usuario VARCHAR(50) NOT NULL,        -- si es el usuario o el cordinador
    fecha_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    motivo TEXT
);

-- 4. indices de rendimiento para calcular de manera sencilla ( si es que llega a crecer)
CREATE INDEX idx_registro_horas_practicante ON registro_horas(practicante_id);
CREATE INDEX idx_registro_horas_fecha ON registro_horas(fecha);