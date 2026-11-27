-- ============================================================================
-- BASE DE DATOS: colapso_salud_publica
-- Proyecto: Modelamiento y Simulación mediante Dinámica de Sistemas (COVID-19 Perú 2020–2023)
-- UNTELS - Ingeniería de Sistemas (VII Ciclo) - Grupo 10
-- Docente: Mg. Grados Espinoza Herbert Junior
-- ============================================================================



-- ----------------------------------------------------------------------------
-- 1. Tabla de Usuarios (Autenticación y Roles)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre_completo VARCHAR(120) NOT NULL,
  codigo_universitario VARCHAR(30) DEFAULT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('docente', 'autor', 'registrado', 'invitado') NOT NULL DEFAULT 'registrado',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Usuarios iniciales (Docente y Grupo 10)
-- Docente: docente@untels.edu.pe / docente2026
-- Grupo 10: grupo10@untels.edu.pe / grupo102026
INSERT IGNORE INTO usuarios (id, nombre_completo, codigo_universitario, email, password_hash, rol) VALUES
(1, 'Mg. Grados Espinoza Herbert Junior', 'DOCENTE', 'docente@untels.edu.pe', '$2y$10$.1zUPjXg2OBniT3NCr84mOlgzr5eFgVxWPnCaxAKKRZ4VDWjiinSG', 'docente'),
(2, 'Team DS', 'GRUPO10', 'grupo10@untels.edu.pe', '$2y$10$cOjl9VCFknPE1jZS3qw0tupDWqvOZIjKgVfr9mSyCArspXExiCpla', 'autor');

-- ----------------------------------------------------------------------------
-- 2. Tabla de Datos Históricos Limpios (MINSA, SUSALUD TB_CAMAS_F500, INEI)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS datos_covid_mensual (
  mes_time INT PRIMARY KEY,
  periodo VARCHAR(7) NOT NULL,
  anio INT NOT NULL,
  positivos INT NOT NULL DEFAULT 0,
  fallecidos INT NOT NULL DEFAULT 0,
  letalidad DECIMAL(8,5) DEFAULT NULL,
  poblacion_inei INT NOT NULL,
  camas_covid_oper INT DEFAULT NULL,
  camas_covid_ocup INT DEFAULT NULL,
  uci_covid_oper INT DEFAULT NULL,
  uci_covid_ocup INT DEFAULT NULL,
  ocupacion_uci_covid DECIMAL(8,5) DEFAULT NULL,
  colapso_uci VARCHAR(5) DEFAULT NULL,
  lookup_estacional DECIMAL(6,4) NOT NULL
) ENGINE=InnoDB;

INSERT INTO datos_covid_mensual
(mes_time, periodo, anio, positivos, fallecidos, letalidad, poblacion_inei, camas_covid_oper, camas_covid_ocup, uci_covid_oper, uci_covid_ocup, ocupacion_uci_covid, colapso_uci, lookup_estacional)
VALUES
(1,  '2020-01', 2020, 0,       0,     NULL,    32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0100),
(2,  '2020-02', 2020, 0,       0,     NULL,    32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0100),
(3,  '2020-03', 2020, 1317,    181,   0.13743, 32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0103),
(4,  '2020-04', 2020, 46500,   5132,  0.11037, 32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0178),
(5,  '2020-05', 2020, 131513,  16352, 0.12434, 32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0348),
(6,  '2020-06', 2020, 121560,  17458, 0.14362, 32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0365),
(7,  '2020-07', 2020, 144012,  18500, 0.12846, 32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0380),
(8,  '2020-08', 2020, 243265,  17668, 0.07263, 32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0368),
(9,  '2020-09', 2020, 157189,  8437,  0.05367, 32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0228),
(10, '2020-10', 2020, 81303,   4471,  0.05499, 32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0168),
(11, '2020-11', 2020, 48244,   3229,  0.06693, 32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0149),
(12, '2020-12', 2020, 47714,   3885,  0.08142, 32625948, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0159),
(13, '2021-01', 2021, 133866,  11174, 0.08347, 33035304, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0269),
(14, '2021-02', 2021, 195843,  18642, 0.09519, 33035304, NULL,  NULL,  NULL, NULL, NULL,    NULL, 0.0383),
(15, '2021-03', 2021, 235429,  20656, 0.08774, 33035304, 17635, 11662, 1993, 1836, 0.92122, 'SÍ', 0.0413),
(16, '2021-04', 2021, 242400,  23092, 0.09526, 33035304, 19621, 12945, 2100, 1983, 0.94429, 'SÍ', 0.0450),
(17, '2021-05', 2021, 148467,  16689, 0.11241, 33035304, 19769, 11581, 2079, 1966, 0.94565, 'SÍ', 0.0353),
(18, '2021-06', 2021, 95254,   7722,  0.08107, 33035304, 19695, 9434,  2060, 1899, 0.92184, 'SÍ', 0.0217),
(19, '2021-07', 2021, 59960,   3481,  0.05806, 33035304, 19426, 7682,  2035, 1694, 0.83243, 'NO', 0.0153),
(20, '2021-08', 2021, 35360,   1850,  0.05232, 33035304, 18269, 6048,  1924, 1368, 0.71102, 'NO', 0.0128),
(21, '2021-09', 2021, 30043,   1140,  0.03795, 33035304, 17322, 4771,  1824, 994,  0.54496, 'NO', 0.0117),
(22, '2021-10', 2021, 28762,   1066,  0.03706, 33035304, 16380, 4316,  1742, 843,  0.48393, 'NO', 0.0116),
(23, '2021-11', 2021, 41644,   1107,  0.02658, 33035304, 15705, 4095,  1615, 850,  0.52632, 'NO', 0.0117),
(24, '2021-12', 2021, 60846,   1283,  0.02109, 33035304, 15460, 3904,  1584, 875,  0.55240, 'NO', 0.0119),
(25, '2022-01', 2022, 1010098, 3562,  0.00353, 33396700, 16636, 6606,  1611, 1002, 0.62197, 'NO', 0.0154),
(26, '2022-02', 2022, 216536,  3503,  0.01618, 33396700, 15334, 4878,  1702, 1141, 0.67039, 'NO', 0.0153),
(27, '2022-03', 2022, 24168,   1299,  0.05375, 33396700, 11736, 2118,  1381, 607,  0.43954, 'NO', 0.0120),
(28, '2022-04', 2022, 10337,   741,   0.07168, 33396700, 9747,  1430,  1104, 349,  0.31612, 'NO', 0.0111),
(29, '2022-05', 2022, 12933,   625,   0.04833, 33396700, 8143,  959,   877,  201,  0.22919, 'NO', 0.0109),
(30, '2022-06', 2022, 53342,   542,   0.01016, 33396700, 7017,  859,   712,  132,  0.18539, 'NO', 0.0108),
(31, '2022-07', 2022, 286577,  1025,  0.00358, 33396700, 6596,  1283,  669,  159,  0.23767, 'NO', 0.0116),
(32, '2022-08', 2022, 184170,  1429,  0.00776, 33396700, 6403,  1354,  665,  214,  0.32180, 'NO', 0.0122),
(33, '2022-09', 2022, 26748,   892,   0.03335, 33396700, 5833,  815,   602,  159,  0.26412, 'NO', 0.0114),
(34, '2022-10', 2022, 8126,    429,   0.05279, 33396700, 5307,  538,   543,  93,   0.17127, 'NO', 0.0107),
(35, '2022-11', 2022, 113985,  272,   0.00239, 33396700, 3872,  609,   445,  84,   0.18876, 'NO', 0.0104),
(36, '2022-12', 2022, 184982,  423,   0.00229, 33396700, 2701,  810,   334,  107,  0.32036, 'NO', 0.0106),
(37, '2023-01', 2023, 17829,   371,   0.02081, 33725844, 2220,  313,   300,  72,   0.24000, 'NO', 0.0106),
(38, '2023-02', 2023, 4213,    287,   0.06812, 33725844, 1926,  151,   238,  44,   0.18487, 'NO', 0.0104),
(39, '2023-03', 2023, 7589,    295,   0.03887, 33725844, 1757,  118,   205,  31,   0.15122, 'NO', 0.0104),
(40, '2023-04', 2023, 9121,    337,   0.03695, 33725844, 1671,  132,   182,  29,   0.15934, 'NO', 0.0105),
(41, '2023-05', 2023, 6163,    323,   0.05241, 33725844, 1618,  122,   182,  33,   0.18132, 'NO', 0.0105),
(42, '2023-06', 2023, 5403,    291,   0.05386, 33725844, 1432,  102,   157,  20,   0.12739, 'NO', 0.0104),
(43, '2023-07', 2023, 3214,    258,   0.08027, 33725844, 1219,  79,    128,  12,   0.09375, 'NO', 0.0104),
(44, '2023-08', 2023, 1995,    249,   0.12481, 33725844, 963,   52,    93,   7,    0.07527, 'NO', 0.0104),
(45, '2023-09', 2023, 3147,    60,    0.01907, 33725844, 916,   48,    87,   5,    0.05747, 'NO', 0.0101),
(46, '2023-10', 2023, 2829,    26,    0.00919, 33725844, 907,   47,    79,   5,    0.06329, 'NO', 0.0100),
(47, '2023-11', 2023, 5569,    33,    0.00593, 33725844, 907,   51,    85,   4,    0.04706, 'NO', 0.0101),
(48, '2023-12', 2023, 26289,   40,    0.00152, 33725844, 890,   56,    87,   5,    0.05747, 'NO', 0.0101)
ON DUPLICATE KEY UPDATE
  positivos = VALUES(positivos),
  fallecidos = VALUES(fallecidos),
  lookup_estacional = VALUES(lookup_estacional);

-- ----------------------------------------------------------------------------
-- 3. Tabla de Escenarios de Simulación Guardados (CRUD What-If)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS escenarios_simulacion (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  nombre_escenario VARCHAR(120) NOT NULL,
  descripcion VARCHAR(255) DEFAULT NULL,
  horizonte_meses INT NOT NULL DEFAULT 48,
  contratacion_mensual DECIMAL(8,2) NOT NULL DEFAULT 2.00,
  presupuesto_estatal DECIMAL(12,2) NOT NULL DEFAULT 500000.00,
  gasto_prevencion DECIMAL(6,4) NOT NULL DEFAULT 0.0500,
  porcentaje_inversion DECIMAL(6,4) NOT NULL DEFAULT 0.1200,
  camas_base INT NOT NULL DEFAULT 210,
  factor_riesgo DECIMAL(6,4) NOT NULL DEFAULT 0.1930,
  demanda_pico DECIMAL(10,2) NOT NULL,
  personal_minimo DECIMAL(10,2) NOT NULL,
  confianza_minima DECIMAL(6,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO escenarios_simulacion
(id, user_id, nombre_escenario, descripcion, horizonte_meses, contratacion_mensual, presupuesto_estatal, gasto_prevencion, porcentaje_inversion, camas_base, factor_riesgo, demanda_pico, personal_minimo, confianza_minima)
VALUES
(1, 2, 'Escenario Base Calibrado (2020–2023)', 'Parámetros reales calibrados con MINSA/SUSALUD (Camas base=210, Factor riesgo=0.193).', 48, 2.00, 500000.00, 0.0500, 0.1200, 210, 0.1930, 5652.00, 42.10, 60.40),
(2, 2, 'Política de Refuerzo: +Contratación y +Prevención', 'Simulación de contratación de emergencia (5/mes) y duplicación del gasto preventivo (10%).', 48, 5.00, 750000.00, 0.1000, 0.1400, 210, 0.1930, 2890.00, 50.00, 74.20);

-- ----------------------------------------------------------------------------
-- 4. Tabla de Revisión y Observaciones del Docente (Checklist Rúbrica 1–7)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS observaciones_docente (
  id INT AUTO_INCREMENT PRIMARY KEY,
  numero_seccion INT NOT NULL UNIQUE,
  titulo_seccion VARCHAR(140) NOT NULL,
  comentario TEXT DEFAULT NULL,
  verificado TINYINT(1) NOT NULL DEFAULT 0,
  actualizado_por INT DEFAULT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (actualizado_por) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO observaciones_docente (numero_seccion, titulo_seccion, comentario, verificado) VALUES
(1, 'Descripción del caso y de la problemática', 'Pendiente de revisión por el docente.', 0),
(2, 'Identificación de variables y explicación de relaciones', 'Pendiente de revisión por el docente.', 0),
(3, 'Diagrama causal y diagrama de Forrester', 'Pendiente de revisión por el docente.', 0),
(4, 'Formulación de ecuaciones y operaciones matemáticas', 'Pendiente de revisión por el docente.', 0),
(5, 'Parámetros, valores iniciales y condiciones de simulación', 'Pendiente de revisión por el docente.', 0),
(6, 'Video que evidencie construcción/ejecución en Vensim', 'Pendiente de revisión por el docente.', 0),
(7, 'Gráficos, interpretación de resultados y conclusiones', 'Pendiente de revisión por el docente.', 0);
