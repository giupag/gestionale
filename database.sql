-- Database: corsi_agora
CREATE DATABASE IF NOT EXISTS `corsi_agora` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `corsi_agora`;

-- Tabella Materie
CREATE TABLE `materie` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codice` varchar(10) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `descrizione` text,
  `tipologia` enum('Teoria','Pratica') NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_materie_codice` (`codice`),
  UNIQUE KEY `uk_materie_nome` (`nome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabella Docenti
CREATE TABLE `docenti` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `cognome` varchar(100) NOT NULL,
  `codice_fiscale` varchar(16) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `titolo_studio` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_docenti_codice_fiscale` (`codice_fiscale`),
  UNIQUE KEY `uk_docenti_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabella Materie-Docenti (Abilitazioni)
CREATE TABLE `materie_docenti` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_docente` int(11) NOT NULL,
  `id_materia` int(11) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_materie_docenti` (`id_docente`, `id_materia`),
  FOREIGN KEY (`id_docente`) REFERENCES `docenti`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_materia`) REFERENCES `materie`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabella Studenti
CREATE TABLE `studenti` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `cognome` varchar(100) NOT NULL,
  `codice_fiscale` varchar(16) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `data_nascita` date NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_studenti_codice_fiscale` (`codice_fiscale`),
  UNIQUE KEY `uk_studenti_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabella Corsi
CREATE TABLE `corsi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titolo` varchar(255) NOT NULL,
  `descrizione` text,
  `data_inizio` date NOT NULL,
  `data_fine` date NOT NULL,
  `ore_teoria` int(11) NOT NULL DEFAULT 0,
  `ore_pratica` int(11) NOT NULL DEFAULT 0,
  `ore_totali` int(11) NOT NULL DEFAULT 0,
  `max_percentuale_assenze` int(11) NOT NULL DEFAULT 20,
  `stato` enum('Attivo','Completato','Sospeso') NOT NULL DEFAULT 'Attivo',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabella Moduli dei Corsi
CREATE TABLE `corsi_moduli` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_corso` int(11) NOT NULL,
  `id_materia` int(11) NOT NULL,
  `id_docente` int(11) NOT NULL,
  `titolo` varchar(255) NOT NULL,
  `descrizione` text,
  `ore_previste` int(11) NOT NULL,
  `data_inizio` date,
  `data_fine` date,
  `stato` enum('Pianificato','In Corso','Completato') NOT NULL DEFAULT 'Pianificato',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_corso`) REFERENCES `corsi`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_materia`) REFERENCES `materie`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_docente`) REFERENCES `docenti`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabella Iscrizioni Studenti ai Corsi
CREATE TABLE `corsi_studenti` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_corso` int(11) NOT NULL,
  `id_studente` int(11) NOT NULL,
  `data_iscrizione` date NOT NULL,
  `stato` enum('Iscritto','Frequentante','Completato','Ritirato') NOT NULL DEFAULT 'Iscritto',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_corsi_studenti` (`id_corso`, `id_studente`),
  FOREIGN KEY (`id_corso`) REFERENCES `corsi`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_studente`) REFERENCES `studenti`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabella Lezioni Svolte
CREATE TABLE `lezioni_svolte` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_modulo` int(11) NOT NULL,
  `data` date NOT NULL,
  `ora_inizio` time NOT NULL,
  `ora_fine` time NOT NULL,
  `argomenti` text,
  `note` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_modulo`) REFERENCES `corsi_moduli`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabella Presenze
CREATE TABLE `presenze` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_lezione` int(11) NOT NULL,
  `id_studente` int(11) NOT NULL,
  `stato` enum('Presente','Assente','Ritardato') NOT NULL DEFAULT 'Presente',
  `note` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_presenze` (`id_lezione`, `id_studente`),
  FOREIGN KEY (`id_lezione`) REFERENCES `lezioni_svolte`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_studente`) REFERENCES `studenti`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabella Log Backup
CREATE TABLE `backup_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipo` enum('File','Database','Completo') NOT NULL,
  `filename` varchar(255) NOT NULL,
  `size_bytes` bigint(20) NOT NULL,
  `status` enum('Success','Failed') NOT NULL,
  `message` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserimento dati di esempio
INSERT INTO `materie` (`codice`, `nome`, `descrizione`, `tipologia`) VALUES
('PROG-1', 'Programmazione Web Frontend', 'Principi di HTML, CSS, JavaScript e React.', 'Teoria'),
('PROG-2', 'Programmazione Web Backend', 'PHP, MySQL e architettura web.', 'Teoria'),
('LAB-1', 'Laboratorio Frontend', 'Esercitazioni pratiche di sviluppo frontend.', 'Pratica'),
('LAB-2', 'Laboratorio Backend', 'Esercitazioni pratiche di sviluppo backend.', 'Pratica'),
('DB-1', 'Database Design', 'Progettazione e gestione database relazionali.', 'Teoria'),
('NET-1', 'Networking Base', 'Principi di reti e protocolli di comunicazione.', 'Teoria');

INSERT INTO `docenti` (`nome`, `cognome`, `codice_fiscale`, `email`, `telefono`, `titolo_studio`) VALUES
('Mario', 'Rossi', 'RSSMRA80A01H501U', 'mario.rossi@example.com', '3331234567', 'Laurea in Informatica'),
('Giulia', 'Bianchi', 'BNCGLI85B02H502V', 'giulia.bianchi@example.com', '3332345678', 'Laurea in Ingegneria Informatica'),
('Luca', 'Verdi', 'VRDLCU82C03H503W', 'luca.verdi@example.com', '3333456789', 'Diploma Tecnico Informatico');

INSERT INTO `materie_docenti` (`id_docente`, `id_materia`) VALUES
(1, 1), (1, 2), (1, 3), (1, 4),
(2, 1), (2, 3), (2, 5),
(3, 2), (3, 4), (3, 6);

INSERT INTO `studenti` (`nome`, `cognome`, `codice_fiscale`, `email`, `telefono`, `data_nascita`) VALUES
('Alessandro', 'Neri', 'NRELSN90D04H504X', 'alessandro.neri@example.com', '3334567890', '1990-04-15'),
('Sofia', 'Gialli', 'GLLSFI88E05H505Y', 'sofia.gialli@example.com', '3335678901', '1988-05-20'),
('Marco', 'Blu', 'BLUMRC92F06H506Z', 'marco.blu@example.com', '3336789012', '1992-06-25');

INSERT INTO `corsi` (`titolo`, `descrizione`, `data_inizio`, `data_fine`, `ore_teoria`, `ore_pratica`, `ore_totali`, `max_percentuale_assenze`) VALUES
('Sviluppatore Web Full Stack', 'Corso completo per diventare sviluppatore web professionista', '2024-01-15', '2024-07-15', 120, 180, 300, 20),
('Database Administrator', 'Specializzazione nella gestione e amministrazione database', '2024-02-01', '2024-06-01', 80, 120, 200, 15);
