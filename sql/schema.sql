CREATE TABLE IF NOT EXISTS libros_biblia (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  testamento ENUM('AT', 'NT') NOT NULL,
  codigo_usfm VARCHAR(10) NOT NULL,
  total_capitulos INT NOT NULL,
  orden INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ciclos_lectura (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  fecha_inicio DATE NOT NULL,
  fecha_fin DATE DEFAULT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS progreso_capitulos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ciclo_id INT NOT NULL,
  libro_id INT NOT NULL,
  capitulo INT NOT NULL,
  leido_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_ciclo_libro_cap (ciclo_id, libro_id, capitulo),
  CONSTRAINT fk_prog_ciclo FOREIGN KEY (ciclo_id) REFERENCES ciclos_lectura(id) ON DELETE CASCADE,
  CONSTRAINT fk_prog_libro FOREIGN KEY (libro_id) REFERENCES libros_biblia(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS plan_mcheyne (
  dia INT PRIMARY KEY,
  lectura_1 VARCHAR(120) NOT NULL,
  lectura_2 VARCHAR(120) NOT NULL,
  lectura_3 VARCHAR(120) NOT NULL,
  lectura_4 VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO ciclos_lectura (nombre, fecha_inicio, fecha_fin, activo)
SELECT 'Ciclo Principal', CURDATE(), NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM ciclos_lectura WHERE activo = 1);

INSERT INTO libros_biblia (nombre, testamento, codigo_usfm, total_capitulos, orden) VALUES
('Génesis', 'AT', 'GEN', 50, 1),
('Éxodo', 'AT', 'EXO', 40, 2),
('Levítico', 'AT', 'LEV', 27, 3),
('Números', 'AT', 'NUM', 36, 4),
('Deuteronomio', 'AT', 'DEU', 34, 5),
('Josué', 'AT', 'JOS', 24, 6),
('Jueces', 'AT', 'JDG', 21, 7),
('Rut', 'AT', 'RUT', 4, 8),
('1 Samuel', 'AT', '1SA', 31, 9),
('2 Samuel', 'AT', '2SA', 24, 10),
('1 Reyes', 'AT', '1KI', 22, 11),
('2 Reyes', 'AT', '2KI', 25, 12),
('1 Crónicas', 'AT', '1CH', 29, 13),
('2 Crónicas', 'AT', '2CH', 36, 14),
('Esdras', 'AT', 'EZR', 10, 15),
('Nehemías', 'AT', 'NEH', 13, 16),
('Ester', 'AT', 'EST', 10, 17),
('Job', 'AT', 'JOB', 42, 18),
('Salmos', 'AT', 'PSA', 150, 19),
('Proverbios', 'AT', 'PRO', 31, 20),
('Eclesiastés', 'AT', 'ECC', 12, 21),
('Cantares', 'AT', 'SNG', 8, 22),
('Isaías', 'AT', 'ISA', 66, 23),
('Jeremías', 'AT', 'JER', 52, 24),
('Lamentaciones', 'AT', 'LAM', 5, 25),
('Ezequiel', 'AT', 'EZK', 48, 26),
('Daniel', 'AT', 'DAN', 12, 27),
('Oseas', 'AT', 'HOS', 14, 28),
('Joel', 'AT', 'JOL', 3, 29),
('Amós', 'AT', 'AMO', 9, 30),
('Abdías', 'AT', 'OBA', 1, 31),
('Jonás', 'AT', 'JON', 4, 32),
('Miqueas', 'AT', 'MIC', 7, 33),
('Nahúm', 'AT', 'NAM', 3, 34),
('Habacuc', 'AT', 'HAB', 3, 35),
('Sofonías', 'AT', 'ZEP', 3, 36),
('Hageo', 'AT', 'HAG', 2, 37),
('Zacarías', 'AT', 'ZEC', 14, 38),
('Malaquías', 'AT', 'MAL', 4, 39),
('Mateo', 'NT', 'MAT', 28, 40),
('Marcos', 'NT', 'MRK', 16, 41),
('Lucas', 'NT', 'LUK', 24, 42),
('Juan', 'NT', 'JHN', 21, 43),
('Hechos', 'NT', 'ACT', 28, 44),
('Romanos', 'NT', 'ROM', 16, 45),
('1 Corintios', 'NT', '1CO', 16, 46),
('2 Corintios', 'NT', '2CO', 13, 47),
('Gálatas', 'NT', 'GAL', 6, 48),
('Efesios', 'NT', 'EPH', 6, 49),
('Filipenses', 'NT', 'PHP', 4, 50),
('Colosenses', 'NT', 'COL', 4, 51),
('1 Tesalonicenses', 'NT', '1TH', 5, 52),
('2 Tesalonicenses', 'NT', '2TH', 3, 53),
('1 Timoteo', 'NT', '1TI', 6, 54),
('2 Timoteo', 'NT', '2TI', 4, 55),
('Tito', 'NT', 'TIT', 3, 56),
('Filemón', 'NT', 'PHM', 1, 57),
('Hebreos', 'NT', 'HEB', 13, 58),
('Santiago', 'NT', 'JAS', 5, 59),
('1 Pedro', 'NT', '1PE', 5, 60),
('2 Pedro', 'NT', '2PE', 3, 61),
('1 Juan', 'NT', '1JN', 5, 62),
('2 Juan', 'NT', '2JN', 1, 63),
('3 Juan', 'NT', '3JN', 1, 64),
('Judas', 'NT', 'JUD', 1, 65),
('Apocalipsis', 'NT', 'REV', 22, 66);