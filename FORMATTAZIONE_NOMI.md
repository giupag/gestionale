# Formattazione Nomi - Documentazione

## Panoramica

Questo sistema garantisce che i campi `nome` e `cognome` nelle tabelle `studenti` e `docenti` abbiano sempre la formattazione corretta: prima lettera maiuscola e il resto minuscolo.

## Funzionalità

### 1. Formattazione Automatica
- **Prima lettera maiuscola**: "mario" → "Mario"
- **Resto minuscolo**: "ROSSI" → "Rossi"
- **Gestione prefissi italiani**: "d'angelo" → "D'Angelo", "de rossi" → "De Rossi"

### 2. Prefissi Supportati
- D' (D'Angelo)
- De (De Rossi)
- Di (Di Marco)
- Da (Da Vinci)
- Del (Del Piero)
- Della (Della Valle)
- Dello (Dello Russo)
- Degli (Degli Esposti)
- Delle (Delle Donne)

## File Creati

### `includes/name_formatter.php`
Contiene le funzioni per la formattazione dei nomi:
- `formatName($name)` - Formatta un singolo nome
- `formatPersonNames($nome, $cognome)` - Formatta nome e cognome
- `updateStudentiNames($pdo)` - Aggiorna tutti i nomi nella tabella studenti
- `updateDocentiNames($pdo)` - Aggiorna tutti i nomi nella tabella docenti
- `updateAllNames($pdo)` - Aggiorna entrambe le tabelle

### `update_names_capitalization.php`
Script per aggiornare i nomi esistenti nel database:
- Modalità anteprima: `?dry_run=1` (mostra le modifiche senza applicarle)
- Modalità esecuzione: esegue le modifiche effettive

### `format_names_interface.php`
Interfaccia web per eseguire la formattazione:
- Anteprima delle modifiche
- Esecuzione della formattazione
- Visualizzazione dei risultati

## API Aggiornate

I seguenti endpoint API sono stati aggiornati per formattare automaticamente i nomi:

### Creazione
- `api/create_studente.php` - Formatta automaticamente nome e cognome
- `api/create_docente.php` - Formatta automaticamente nome e cognome

### Aggiornamento
- `api/update_studente.php` - Formatta automaticamente nome e cognome
- `api/update_docente.php` - Formatta automaticamente nome e cognome

## Utilizzo

### 1. Formattazione Dati Esistenti

#### Tramite Interfaccia Web
1. Apri `format_names_interface.php` nel browser
2. Clicca "Mostra Anteprima" per vedere le modifiche
3. Clicca "Esegui Formattazione" per applicare le modifiche

#### Tramite Script PHP
```php
require_once 'includes/config.php';
require_once 'includes/name_formatter.php';

$pdo = getDBConnection();

// Anteprima
$result = updateAllNames($pdo);
print_r($result);
```

#### Tramite URL
```
# Anteprima
http://localhost/gestionale/update_names_capitalization.php?dry_run=1

# Esecuzione
http://localhost/gestionale/update_names_capitalization.php
```

### 2. Formattazione Automatica per Nuovi Dati

I nuovi studenti e docenti creati tramite le API avranno automaticamente i nomi formattati correttamente. Non è necessaria alcuna azione aggiuntiva.

## Esempi di Formattazione

| Input | Output |
|-------|--------|
| "MARIO" | "Mario" |
| "rossi" | "Rossi" |
| "d'angelo" | "D'Angelo" |
| "DE ROSSI" | "De Rossi" |
| "di marco" | "Di Marco" |
| "della valle" | "Della Valle" |

## Sicurezza

- Tutti gli input vengono sanitizzati prima della formattazione
- Le modifiche vengono eseguite in transazioni database
- È possibile eseguire un backup prima delle modifiche

## Note Tecniche

- La formattazione è case-insensitive
- I prefissi vengono riconosciuti solo all'inizio del nome
- I nomi vuoti vengono gestiti correttamente
- La formattazione è idempotente (eseguirla più volte non causa problemi)

## Troubleshooting

### Errore di Connessione Database
Verificare le impostazioni in `includes/config.php`

### Nomi Non Formattati
Verificare che il file `includes/name_formatter.php` sia incluso correttamente

### Prefissi Non Riconosciuti
I prefissi devono essere all'inizio del nome e seguiti da uno spazio o apostrofo
