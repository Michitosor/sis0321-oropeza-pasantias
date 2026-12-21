
-- Dataset Dorado

-- 1.Practicantes
-- ID 1: Practicante A (Meta 120, tiene 84 -> ALERTA, brecha 36)
INSERT INTO practicantes (nombre, meta_horas) VALUES ('Practicante A', 120);

-- ID 2: Practicante B (Meta 120, tiene 120 -> SIN ALERTA por RN-04: igualdad)
INSERT INTO practicantes (nombre, meta_horas) VALUES ('Practicante B', 120);

-- ID 3: Practicante C (Meta NULL, tiene 40 -> SIN ALERTA por RN-05: sin umbral)
INSERT INTO practicantes (nombre, meta_horas) VALUES ('Practicante C', NULL);


-- 2 EVENTOS: Registro de horas
-- Regla: Respetar el maximo de 8h por dia (RN-02/RN-03) y fechas pasadas.
-- Usamos fechas de Noviembre 2026 para garantizar reproducibilidad.

-- Practicante A 
INSERT INTO registro_horas (practicante_id, fecha, horas, tipo) VALUES
(1, '2026-11-01', 8, 'CARGA'),
(1, '2026-11-02', 8, 'CARGA'),
(1, '2026-11-03', 8, 'CARGA'),
(1, '2026-11-04', 8, 'CARGA'),
(1, '2026-11-05', 8, 'CARGA'),
(1, '2026-11-06', 8, 'CARGA'),
(1, '2026-11-07', 8, 'CARGA'),
(1, '2026-11-08', 8, 'CARGA'),
(1, '2026-11-09', 8, 'CARGA'),
(1, '2026-11-10', 8, 'CARGA'),
(1, '2026-11-11', 4, 'CARGA'); 

-- Practicante B 
INSERT INTO registro_horas (practicante_id, fecha, horas, tipo) VALUES
(2, '2026-11-01', 8, 'CARGA'),
(2, '2026-11-02', 8, 'CARGA'),
(2, '2026-11-03', 8, 'CARGA'),
(2, '2026-11-04', 8, 'CARGA'),
(2, '2026-11-05', 8, 'CARGA'),
(2, '2026-11-06', 8, 'CARGA'),
(2, '2026-11-07', 8, 'CARGA'),
(2, '2026-11-08', 8, 'CARGA'),
(2, '2026-11-09', 8, 'CARGA'),
(2, '2026-11-10', 8, 'CARGA'),
(2, '2026-11-11', 8, 'CARGA'),
(2, '2026-11-12', 8, 'CARGA'),
(2, '2026-11-13', 8, 'CARGA'),
(2, '2026-11-14', 8, 'CARGA'),
(2, '2026-11-15', 8, 'CARGA'); 

-- Practicante C 
INSERT INTO registro_horas (practicante_id, fecha, horas, tipo) VALUES
(3, '2026-11-01', 8, 'CARGA'),
(3, '2026-11-02', 8, 'CARGA'),
(3, '2026-11-03', 8, 'CARGA'),
(3, '2026-11-04', 8, 'CARGA'),
(3, '2026-11-05', 8, 'CARGA'); 

-- Para re-ejecutar este seed sobre una BD con datos, limpiar primero:
-- TRUNCATE TABLE registro_horas, practicantes RESTART IDENTITY CASCADE;