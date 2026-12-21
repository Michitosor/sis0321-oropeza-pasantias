
-- Vistas para calcular el saldo derivado y las alertas.
-- VISTA DE SALDO (RN-01: El saldo se deriva de los eventos)
CREATE OR REPLACE VIEW v_horas AS
SELECT 
    p.id,
    p.nombre,
    p.meta_horas,
    COALESCE(SUM(CASE WHEN r.tipo = 'CARGA' THEN r.horas ELSE 0 END), 0) -
    COALESCE(SUM(CASE WHEN r.tipo = 'DESCUENTO' THEN r.horas ELSE 0 END), 0) AS saldo
FROM practicantes p
LEFT JOIN registro_horas r ON p.id = r.practicante_id AND r.deleted_at IS NULL
WHERE p.deleted_at IS NULL
GROUP BY p.id, p.nombre, p.meta_horas;
-- VISTA DE ALERTAS (RN-04 y RN-05)
CREATE OR REPLACE VIEW v_alertas AS
SELECT 
 id,
 nombre,
 meta_horas,
 saldo,
  (meta_horas - saldo) AS brecha
FROM v_horas
WHERE meta_horas IS NOT NULL      -- RN-05: Si no hay meta, no hay alerta
  AND saldo < meta_horas;         -- RN-04: Estricto. La igualdad NO alerta