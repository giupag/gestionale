# 🎓 Gestionale Formazione - Sistema Completo di Gestione Corsi

## 📋 Panoramica del Sistema

**Gestionale Formazione** è un'applicazione web completa per la gestione di corsi di formazione professionale. Il sistema permette di gestire anagrafiche (studenti, docenti, materie), creare corsi con moduli didattici, gestire iscrizioni e registrare lezioni con presenze degli studenti.

### 🛠️ Stack Tecnologico
- **Backend**: PHP 8.0+ con PDO MySQL
- **Frontend**: HTML5, CSS3, JavaScript ES6+
- **Styling**: Tailwind CSS (CDN) con tema scuro
- **Database**: MySQL 8.0+ (database: `corsi_agora`)
- **Server**: Apache (XAMPP) - ambiente locale
- **Icons**: Font Awesome 6

---

## 🗄️ Struttura Database

### Database: `corsi_agora`

#### 📚 Tabella `materie`
| Campo | Tipo | Chiave | Descrizione |
|-------|------|--------|-------------|
| `id` | INT AUTO_INCREMENT | PRIMARY | ID univoco materia |
| `nome` | VARCHAR(100) | - | Nome della materia |
| `descrizione` | TEXT | - | Descrizione dettagliata |
| `tipo` | ENUM('teorica','pratica','mista') | - | Tipo di materia |
| `ore_totali` | INT | - | Ore totali previste |
| `created_at` | TIMESTAMP | - | Data creazione |
| `updated_at` | TIMESTAMP | - | Data ultimo aggiornamento |

#### 👨‍🏫 Tabella `docenti`
| Campo | Tipo | Chiave | Descrizione |
|-------|------|--------|-------------|
| `id` | INT AUTO_INCREMENT | PRIMARY | ID univoco docente |
| `nome` | VARCHAR(50) | - | Nome del docente |
| `cognome` | VARCHAR(50) | - | Cognome del docente |
| `email` | VARCHAR(100) | UNIQUE | Email del docente |
| `telefono` | VARCHAR(20) | - | Numero di telefono |
| `specializzazione` | VARCHAR(200) | - | Aree di specializzazione |
| `qualifica` | VARCHAR(100) | - | Titolo di studio/qualifica |
| `attivo` | BOOLEAN | - | Stato attivo/inattivo |
| `created_at` | TIMESTAMP | - | Data creazione |
| `updated_at` | TIMESTAMP | - | Data ultimo aggiornamento |

#### 👨‍🎓 Tabella `studenti`
| Campo | Tipo | Chiave | Descrizione |
|-------|------|--------|-------------|
| `id` | INT AUTO_INCREMENT | PRIMARY | ID univoco studente |
| `nome` | VARCHAR(50) | - | Nome dello studente |
| `cognome` | VARCHAR(50) | - | Cognome dello studente |
| `email` | VARCHAR(100) | UNIQUE | Email dello studente |
| `telefono` | VARCHAR(20) | - | Numero di telefono |
| `data_nascita` | DATE | - | Data di nascita |
| `indirizzo` | TEXT | - | Indirizzo completo |
| `titolo_studio` | VARCHAR(100) | - | Titolo di studio |
| `attivo` | BOOLEAN | - | Stato attivo/inattivo |
| `created_at` | TIMESTAMP | - | Data creazione |
| `updated_at` | TIMESTAMP | - | Data ultimo aggiornamento |

#### 🎓 Tabella `corsi`
| Campo | Tipo | Chiave | Descrizione |
|-------|------|--------|-------------|
| `id` | INT AUTO_INCREMENT | PRIMARY | ID univoco corso |
| `titolo` | VARCHAR(200) | - | Titolo del corso |
| `descrizione` | TEXT | - | Descrizione dettagliata |
| `data_inizio` | DATE | - | Data inizio corso |
| `data_fine` | DATE | - | Data fine corso |
| `ore_totali` | INT | - | Ore totali del corso |
| `max_partecipanti` | INT | - | Numero massimo partecipanti |
| `stato` | ENUM('programmato','in_corso','completato','cancellato') | - | Stato del corso |
| `costo` | DECIMAL(10,2) | - | Costo del corso |
| `created_at` | TIMESTAMP | - | Data creazione |
| `updated_at` | TIMESTAMP | - | Data ultimo aggiornamento |

#### 📖 Tabella `corsi_moduli`
| Campo | Tipo | Chiave | Descrizione |
|-------|------|--------|-------------|
| `id` | INT AUTO_INCREMENT | PRIMARY | ID univoco modulo |
| `id_corso` | INT | FOREIGN KEY | Riferimento al corso |
| `id_materia` | INT | FOREIGN KEY | Riferimento alla materia |
| `id_docente` | INT | FOREIGN KEY | Riferimento al docente |
| `titolo` | VARCHAR(200) | - | Titolo del modulo |
| `descrizione` | TEXT | - | Descrizione del modulo |
| `ore_previste` | INT | - | Ore previste per il modulo |
| `ordine` | INT | - | Ordine di svolgimento |
| `created_at` | TIMESTAMP | - | Data creazione |
| `updated_at` | TIMESTAMP | - | Data ultimo aggiornamento |

#### 👥 Tabella `corsi_studenti`
| Campo | Tipo | Chiave | Descrizione |
|-------|------|--------|-------------|
| `id` | INT AUTO_INCREMENT | PRIMARY | ID univoco iscrizione |
| `id_corso` | INT | FOREIGN KEY | Riferimento al corso |
| `id_studente` | INT | FOREIGN KEY | Riferimento allo studente |
| `data_iscrizione` | DATE | - | Data iscrizione |
| `stato` | ENUM('attiva','sospesa','cancellata') | - | Stato iscrizione |
| `created_at` | TIMESTAMP | - | Data creazione |
| `updated_at` | TIMESTAMP | - | Data ultimo aggiornamento |

#### 📅 Tabella `lezioni_svolte`
| Campo | Tipo | Chiave | Descrizione |
|-------|------|--------|-------------|
| `id` | INT AUTO_INCREMENT | PRIMARY | ID univoco lezione |
| `id_modulo` | INT | FOREIGN KEY | Riferimento al modulo |
| `data` | DATE | - | Data della lezione |
| `ora_inizio` | TIME | - | Ora inizio lezione |
| `ora_fine` | TIME | - | Ora fine lezione |
| `argomenti` | TEXT | - | Argomenti trattati |
| `note` | TEXT | - | Note aggiuntive |
| `ore_svolte` | DECIMAL(4,2) | - | Ore effettivamente svolte |
| `created_at` | TIMESTAMP | - | Data creazione |
| `updated_at` | TIMESTAMP | - | Data ultimo aggiornamento |

#### ✅ Tabella `presenze`
| Campo | Tipo | Chiave | Descrizione |
|-------|------|--------|-------------|
| `id` | INT AUTO_INCREMENT | PRIMARY | ID univoco presenza |
| `id_lezione` | INT | FOREIGN KEY | Riferimento alla lezione |
| `id_studente` | INT | FOREIGN KEY | Riferimento allo studente |
| `ore_presenza` | DECIMAL(4,2) | - | Ore di presenza effettiva |
| `note` | TEXT | - | Note sulla presenza |
| `created_at` | TIMESTAMP | - | Data creazione |
| `updated_at` | TIMESTAMP | - | Data ultimo aggiornamento |

---

## 🎨 Design e Layout

### 🎭 Tema Scuro
L'applicazione utilizza un **tema scuro rigoroso** con:
- **Colori principali**: Grigio scuro (#1f2937), Nero (#111827)
- **Colori accent**: Blu (#3b82f6), Verde (#10b981), Rosso (#ef4444)
- **Testo**: Bianco/Grigio chiaro per massimo contrasto
- **Modali**: Sfondo scuro con bordi colorati per evidenziare

### 🖼️ Layout Modali

#### Modal Standard
```html
<div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
  <div class="bg-base-100 rounded-lg shadow-xl max-w-md w-full mx-4">
    <div class="p-6">
      <!-- Contenuto modale -->
    </div>
  </div>
</div>
```

#### Modal Grande (Moduli Corso)
```html
<div class="fixed inset-0 bg-black/50 flex items-start justify-center z-50 pt-8">
  <div class="bg-base-100 rounded-lg shadow-xl max-w-7xl w-full mx-4 max-h-[90vh] overflow-y-auto">
    <div class="p-6">
      <!-- Contenuto modale -->
    </div>
  </div>
</div>
```

---

## 📝 Form di Input

### 🆕 Nuova Materia
**Campi obbligatori:**
- **Nome**: Input text (max 100 caratteri)
- **Descrizione**: Textarea (max 500 caratteri)
- **Tipo**: Select (Teorica, Pratica, Mista)
- **Ore Totali**: Input number (min 1, max 1000)

**Validazioni:**
- Nome univoco nel database
- Ore totali > 0
- Descrizione non vuota

### 👨‍🏫 Nuovo Docente
**Campi obbligatori:**
- **Nome**: Input text (max 50 caratteri)
- **Cognome**: Input text (max 50 caratteri)
- **Email**: Input email (univoca)
- **Telefono**: Input tel (formato italiano)

**Campi opzionali:**
- **Specializzazione**: Input text (max 200 caratteri)
- **Qualifica**: Input text (max 100 caratteri)
- **Attivo**: Checkbox (default: true)

**Validazioni:**
- Email univoca nel database
- Nome e cognome non vuoti
- Formato email valido

### 👨‍🎓 Nuovo Studente
**Campi obbligatori:**
- **Nome**: Input text (max 50 caratteri)
- **Cognome**: Input text (max 50 caratteri)
- **Email**: Input email (univoca)
- **Data Nascita**: Input date

**Campi opzionali:**
- **Telefono**: Input tel
- **Indirizzo**: Textarea
- **Titolo Studio**: Input text
- **Attivo**: Checkbox (default: true)

**Validazioni:**
- Email univoca nel database
- Data nascita valida
- Nome e cognome non vuoti

### 🎓 Nuovo Corso
**Campi obbligatori:**
- **Titolo**: Input text (max 200 caratteri)
- **Descrizione**: Textarea (max 1000 caratteri)
- **Data Inizio**: Input date
- **Data Fine**: Input date
- **Ore Totali**: Input number (min 1, max 2000)
- **Max Partecipanti**: Input number (min 1, max 100)

**Campi opzionali:**
- **Costo**: Input number (decimali)
- **Stato**: Select (Programmato, In Corso, Completato, Cancellato)

**Validazioni:**
- Data fine > Data inizio
- Ore totali > 0
- Max partecipanti > 0

### 📖 Nuovo Modulo
**Campi obbligatori:**
- **Corso**: Select (corsi attivi)
- **Materia**: Select (materie disponibili)
- **Docente**: Select (docenti abilitati)
- **Titolo**: Input text (max 200 caratteri)
- **Ore Previste**: Input number (min 1, max 500)
- **Ordine**: Input number (min 1, max 100)

**Campi opzionali:**
- **Descrizione**: Textarea (max 500 caratteri)

**Validazioni:**
- Docente abilitato per la materia
- Ore previste > 0
- Ordine univoco per corso

### 📅 Nuova Lezione
**Campi obbligatori:**
- **Modulo**: Select (moduli del corso)
- **Data**: Input date
- **Ora Inizio**: Input time
- **Ora Fine**: Input time
- **Argomenti**: Textarea (max 1000 caratteri)

**Campi opzionali:**
- **Note**: Textarea (max 500 caratteri)

**Validazioni:**
- Data non nel passato
- Ora fine > Ora inizio
- Controllo conflitti date (una lezione per corso al giorno)
- Validazione ore modulo (non superare ore previste)

---

## 🔄 Flusso Completo dell'Applicazione

### 1️⃣ **Fase Iniziale - Anagrafiche**

#### Step 1: Creazione Materie
1. Accedere a **Materie** dal menu
2. Cliccare **"Nuova Materia"**
3. Compilare form con validazioni
4. Salvare → Materia disponibile per moduli

#### Step 2: Creazione Docenti
1. Accedere a **Docenti** dal menu
2. Cliccare **"Nuovo Docente"**
3. Compilare form con validazioni
4. Salvare → Docente disponibile per moduli

#### Step 3: Creazione Studenti
1. Accedere a **Studenti** dal menu
2. Cliccare **"Nuovo Studente"**
3. Compilare form con validazioni
4. Salvare → Studente disponibile per iscrizioni

### 2️⃣ **Fase Intermedia - Corsi e Moduli**

#### Step 4: Creazione Corso
1. Accedere a **Corsi** dal menu
2. Cliccare **"Nuovo Corso"**
3. Compilare form con validazioni
4. Salvare → Corso disponibile per moduli

#### Step 5: Aggiunta Moduli al Corso
1. Dalla pagina **Corsi**, cliccare **"Moduli"** sul corso
2. Cliccare **"Aggiungi Modulo"**
3. Selezionare materia, docente, ore previste
4. Salvare → Modulo aggiunto al corso

#### Step 6: Iscrizione Studenti
1. Dalla pagina **Corsi**, cliccare **"Iscritti"** sul corso
2. Cliccare **"Aggiungi Studente"**
3. Selezionare studente dalla lista
4. Salvare → Studente iscritto al corso (tabella `corsi_studenti`)

### 3️⃣ **Fase Finale - Lezioni e Presenze**

#### Step 7: Registrazione Lezioni
1. Accedere a **Lezioni** dal menu
2. Selezionare corso dalla lista
3. Cliccare **"Nuova Lezione"**
4. Compilare form con validazioni
5. Salvare → Lezione registrata

#### Step 8: Gestione Presenze
1. Dalla pagina **Lezioni**, cliccare **"Presenze"** sulla lezione
2. Impostare ore di presenza per ogni studente
3. Salvare → Presenze registrate

---

## 🎯 Funzionalità Specifiche per Pagina

### 🏠 **Dashboard (index.php)**
- **Statistiche**: Contatori materie, docenti, studenti, corsi
- **Grafici**: Visualizzazione dati in tempo reale
- **Navigazione**: Accesso rapido a tutte le sezioni
- **Tema**: Toggle scuro/chiaro
- **Orologio**: Visualizzazione ora corrente

### 📚 **Materie (materie.php)**
- **Lista**: Tabella con scrolling verticale
- **Filtri**: Ricerca per nome, tipo
- **Azioni**: Modifica, elimina, visualizza
- **Validazioni**: Controllo unicità nome

### 👨‍🏫 **Docenti (docenti.php)**
- **Lista**: Tabella con scrolling verticale
- **Filtri**: Ricerca per nome, specializzazione
- **Azioni**: Modifica, elimina, visualizza
- **Validazioni**: Controllo unicità email

### 👨‍🎓 **Studenti (studenti.php)**
- **Lista**: Tabella con scrolling verticale
- **Filtri**: Ricerca per nome, email
- **Azioni**: Modifica, elimina, visualizza
- **Validazioni**: Controllo unicità email

### 🎓 **Corsi (corsi.php)**
- **Lista**: Tabella con scrolling verticale (5 righe visibili)
- **Filtri**: Toggle Anno/Range con campi compatti
- **Ricerca**: Per anno singolo o range temporale
- **Azioni**: Modifica, elimina, visualizza, moduli, iscritti (tabella `corsi_studenti`)
- **Layout**: Sistema ricerca allineato a destra
- **Date**: Formato europeo (dd/mm/yyyy)

### 📖 **Lezioni (lezioni.php)**
- **Lista**: Tabella con scrolling verticale (4 righe visibili)
- **Moduli**: Toggle per visualizzazione (nascosti di default)
- **Modal Moduli**: 5 colonne, scrolling verticale
- **Contatore Ore**: Validazione in tempo reale
- **Grafico**: Aggiornamento automatico ore corso
- **Validazioni**: Controllo conflitti date, ore modulo
- **Presenze**: Gestione ore presenza per studente

---

## 🔧 Configurazione Tecnica

### 📁 Struttura File
```
gestionale/
├── api/                    # API PHP per operazioni CRUD
├── assets/                 # File CSS e risorse
├── backups/               # Backup automatici database
├── components/            # Componenti riutilizzabili
├── includes/              # File di configurazione
├── index.php              # Dashboard principale
├── corsi.php              # Gestione corsi
├── lezioni.php            # Gestione lezioni
├── docenti.php            # Gestione docenti
├── studenti.php           # Gestione studenti
├── materie.php            # Gestione materie
├── backup.php             # Sistema backup
└── database.sql           # Schema database
```

### ⚙️ Configurazione Database
```php
// includes/config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'corsi_agora');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
```

### 🎨 Configurazione Tema
```css
/* Tema scuro rigoroso */
:root {
  --bg-primary: #111827;
  --bg-secondary: #1f2937;
  --text-primary: #f9fafb;
  --text-secondary: #d1d5db;
  --accent-blue: #3b82f6;
  --accent-green: #10b981;
  --accent-red: #ef4444;
}
```

---

## 🚀 Installazione e Avvio

### 1. **Prerequisiti**
- XAMPP installato e funzionante
- PHP 8.0+
- MySQL 8.0+
- Browser moderno con supporto ES6+

### 2. **Installazione**
1. Copiare cartella `gestionale` in `C:\xampp\htdocs\`
2. Avviare Apache e MySQL da XAMPP Control Panel
3. Accedere a `http://localhost/gestionale/`
4. Il sistema creerà automaticamente il database

### 3. **Primo Avvio**
1. Il sistema rileverà automaticamente l'assenza del database
2. Verrà creato il database `corsi_agora` con tutte le tabelle
3. Sarà possibile iniziare subito a inserire dati

---

## 📊 Caratteristiche Avanzate

### 🔄 **Sincronizzazione Automatica**
- **Grafici**: Aggiornamento automatico dopo ogni operazione
- **Contatori**: Calcolo in tempo reale delle ore
- **Validazioni**: Controlli in tempo reale sui form

### 🛡️ **Sicurezza e Validazioni**
- **SQL Injection**: Protezione con PDO prepared statements
- **XSS**: Sanitizzazione output con `htmlspecialchars()`
- **Validazioni**: Controlli lato client e server
- **Error Handling**: Gestione robusta degli errori

### 📱 **Responsive Design**
- **Mobile**: Layout ottimizzato per dispositivi mobili
- **Tablet**: Interfaccia adattiva per tablet
- **Desktop**: Esperienza completa su desktop

### 🎨 **UX/UI Avanzata**
- **Modali**: Animazioni fluide e transizioni
- **Feedback**: Messaggi di conferma e errore
- **Loading**: Indicatori di caricamento
- **Tema**: Toggle scuro/chiaro persistente

---

## 🎯 Conclusioni

Il **Gestionale Formazione** è un sistema completo e professionale per la gestione di corsi di formazione. Con la sua architettura modulare, interfaccia moderna e funzionalità avanzate, rappresenta una soluzione ideale per centri di formazione, scuole e aziende che necessitano di un sistema di gestione corsi robusto e user-friendly.

**Caratteristiche distintive:**
- ✅ **Tema scuro rigoroso** per un'esperienza visiva moderna
- ✅ **Layout responsive** ottimizzato per tutti i dispositivi
- ✅ **Validazioni robuste** per garantire integrità dei dati
- ✅ **Flusso completo** dall'anagrafica alle lezioni
- ✅ **Interfaccia intuitiva** con feedback immediato
- ✅ **Architettura scalabile** per future espansioni

Il sistema è pronto per l'uso in produzione e può essere facilmente esteso con nuove funzionalità secondo le esigenze specifiche dell'organizzazione.
