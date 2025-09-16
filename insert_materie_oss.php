<?php
/**
 * Script Inserimento Materie OSS - Gestionale Formazione
 * 
 * Questo script inserisce le materie per il corso OSS (Operatore Socio Sanitario)
 */

require_once 'includes/config.php';

// Array delle materie OSS
$materie = [
    // Materie Giuridiche e Deontologiche
    ['OSS001', 'Aspetti giuridici deont. ed etici della professione', 'Teoria', 'Fondamenti giuridici, deontologia professionale e principi etici nell\'esercizio della professione OSS'],
    ['OSS002', 'Elementi di legislazione sociale e sanitaria', 'Teoria', 'Normativa sociale e sanitaria, leggi di riferimento e quadro legislativo del sistema socio-sanitario'],
    ['OSS003', 'Il ruolo dell\'OSS nei servizi socio sanitari', 'Teoria', 'Definizione del ruolo professionale, competenze e responsabilità dell\'Operatore Socio Sanitario'],
    ['OSS004', 'Organizzazione e metodologia dei servizi sanitari e socio assistenziali', 'Teoria', 'Struttura organizzativa, metodologie operative e gestione dei servizi socio-sanitari'],
    ['OSS005', 'Elementi di diritto del lavoro e rapporto di dipendenza', 'Teoria', 'Normativa del lavoro, contratti, diritti e doveri nel rapporto di lavoro'],
    
    // Materie Psicologiche e Sociologiche
    ['OSS006', 'Elementi di psicologia', 'Teoria', 'Fondamenti di psicologia generale, dinamiche relazionali e comunicazione'],
    ['OSS007', 'Elementi di sociologia', 'Teoria', 'Principi di sociologia, dinamiche sociali e contesti comunitari'],
    
    // Materie Igienistiche e Sanitarie
    ['OSS008', 'Igiene ed epidemiologia', 'Teoria', 'Principi di igiene, prevenzione delle infezioni e epidemiologia'],
    ['OSS009', 'Aspetti tecnici operativi dell\'igiene', 'Pratica', 'Tecniche operative per il mantenimento dell\'igiene ambientale e personale'],
    ['OSS010', 'Disposiz. Gen. in materia di protez. della salute e della sicur. dei lavoratori', 'Teoria', 'Normativa sulla sicurezza sul lavoro e protezione della salute dei lavoratori'],
    ['OSS011', 'Elementi di comfort alberghiero', 'Teoria', 'Principi di comfort e accoglienza in ambiente ospedaliero e residenziale'],
    
    // Materie Mediche e Anatomiche
    ['OSS012', 'Anatomia e fisiologia', 'Teoria', 'Struttura e funzionamento del corpo umano, apparati e sistemi'],
    ['OSS013', 'Dietetica', 'Teoria', 'Principi di alimentazione, nutrizione e dietetica clinica'],
    ['OSS014', 'Dietetica2', 'Pratica', 'Applicazioni pratiche della dietetica, preparazione pasti e supporto nutrizionale'],
    
    // Interventi Generali
    ['OSS015', 'Interventi sociali rivolti alla persona', 'Pratica', 'Tecniche e metodologie per gli interventi di supporto sociale'],
    ['OSS016', 'Interventi sanitari rivolti alla persona', 'Pratica', 'Tecniche assistenziali e interventi sanitari di base'],
    ['OSS017', 'Interventi sanitari di primo soccorso', 'Pratica', 'Tecniche di primo soccorso e gestione delle emergenze'],
    ['OSS018', 'Esercitazioni1', 'Pratica', 'Esercitazioni pratiche integrate per l\'acquisizione delle competenze di base'],
    
    // Pediatria e Infanzia
    ['OSS019', 'Pediatria', 'Teoria', 'Fondamenti di pediatria, sviluppo del bambino e patologie pediatriche'],
    ['OSS020', 'Interventi sanitari rivolti all\'infanzia ed all\'adolescenza in ambiente osped. e territ.', 'Pratica', 'Tecniche assistenziali specifiche per l\'età pediatrica in ospedale e territorio'],
    ['OSS021', 'Interventi sanitari rivolti all\'infanzia ed all\'adolescenza in ambiente osped. e territ.2', 'Pratica', 'Approfondimenti pratici per l\'assistenza pediatrica specializzata'],
    ['OSS022', 'Interventi sociali rivolti all\'infanzia e all\'adolescenza', 'Pratica', 'Metodologie di supporto sociale per bambini e adolescenti'],
    ['OSS023', 'Interventi sociali rivolti all\'infanzia e all\'adolescenza2', 'Pratica', 'Approfondimenti per gli interventi sociali in età evolutiva'],
    ['OSS024', 'Psicologia del bambino e dell\'adolescente', 'Teoria', 'Sviluppo psicologico, dinamiche relazionali e supporto emotivo'],
    ['OSS025', 'Esercitazioni2', 'Pratica', 'Esercitazioni pratiche specializzate per l\'area pediatrica'],
    
    // Geriatria e Anziani
    ['OSS026', 'Gerontologia e geriatria', 'Teoria', 'Invecchiamento, patologie geriatriche e approccio all\'anziano'],
    ['OSS027', 'Interventi sanitari rivolti alla persona anziana e terminale in ambiente ospedaliero e territ.', 'Pratica', 'Tecniche assistenziali per l\'anziano fragile e in fase terminale'],
    ['OSS028', 'Interventi sociali i rivolti alla persona anziana e terminale in ambiente ospedaliero e territoriale', 'Pratica', 'Supporto sociale e accompagnamento per l\'anziano e la famiglia'],
    ['OSS029', 'Recupero e riabilitazione funzionale nell\'anziano', 'Pratica', 'Tecniche di mobilizzazione e mantenimento dell\'autonomia'],
    ['OSS030', 'Recupero e riabilitazione funzionale nell\'anziano2', 'Pratica', 'Approfondimenti per la riabilitazione geriatrica'],
    ['OSS031', 'Esercitazioni3', 'Pratica', 'Esercitazioni pratiche specializzate per l\'area geriatrica'],
    
    // Disabilità
    ['OSS032', 'Neuropsichiatria', 'Teoria', 'Fondamenti di neuropsichiatria e disturbi del neurosviluppo'],
    ['OSS033', 'Interv. sanitari rivolti alla persona con disabilità in ambiente osped. e territ.', 'Pratica', 'Tecniche assistenziali per persone con disabilità fisiche e cognitive'],
    ['OSS034', 'Interv. sanitari rivolti alla persona con disabilità in ambiente osped. e territ.2', 'Pratica', 'Approfondimenti per l\'assistenza specializzata alla disabilità'],
    ['OSS035', 'Interventi sociali rivolti alla persona con disabilità in ambiente territoriale', 'Pratica', 'Supporto sociale e integrazione per persone con disabilità'],
    ['OSS036', 'Recupero e riabilitazione della persona con disabilità', 'Pratica', 'Tecniche riabilitative e di supporto all\'autonomia'],
    ['OSS037', 'Esercitazioni4', 'Pratica', 'Esercitazioni pratiche specializzate per l\'area della disabilità'],
    
    // Salute Mentale
    ['OSS038', 'Psichiatria', 'Teoria', 'Fondamenti di psichiatria e disturbi mentali'],
    ['OSS039', 'Interventi sanitarti rivolti alla persona con disagio psichico in ambiente ospedaliero e territ.', 'Pratica', 'Tecniche assistenziali per persone con disturbi mentali'],
    ['OSS040', 'Interventi sociali rivolti alla persona con disagio psichico in ambiente ospedaliero e territ.', 'Pratica', 'Supporto sociale e accompagnamento per la salute mentale'],
    ['OSS041', 'Esercitazioni5', 'Pratica', 'Esercitazioni pratiche specializzate per l\'area della salute mentale'],
    
    // Oncologia
    ['OSS042', 'Interventi socio sanitari rivolti ai pazienti oncologici in ambiente ospedaliero e territor.', 'Pratica', 'Tecniche assistenziali per pazienti oncologici e supporto alla famiglia'],
    ['OSS043', 'Interventi socio sanitari rivolti ai pazienti oncologici in ambiente ospedaliero e territor.2', 'Pratica', 'Approfondimenti per l\'assistenza specializzata in oncologia']
];

echo "🏥 INSERIMENTO MATERIE OSS - GESTIONALE FORMAZIONE\n";
echo "================================================\n\n";

try {
    $pdo = getDBConnection();
    
    // Verifica che la tabella materie esista
    $stmt = $pdo->query("SHOW TABLES LIKE 'materie'");
    if ($stmt->rowCount() == 0) {
        echo "❌ ERRORE: Tabella 'materie' non trovata!\n";
        echo "🔧 Assicurati che il database sia stato creato correttamente.\n";
        exit;
    }
    
    echo "📋 FASE 1: Inserimento materie OSS\n";
    echo "----------------------------------\n";
    
    $inserted = 0;
    $errors = 0;
    $skipped = 0;
    
    foreach ($materie as $index => $materia) {
        $codice = $materia[0];
        $nome = $materia[1];
        $tipo = $materia[2];
        $descrizione = $materia[3];
        
        try {
            // Verifica se la materia esiste già
            $stmt = $pdo->prepare("SELECT id FROM materie WHERE codice = ? OR nome = ?");
            $stmt->execute([$codice, $nome]);
            
            if ($stmt->rowCount() > 0) {
                $skipped++;
                echo "⚠️  [$codice] $nome - Già esistente, saltata\n";
                continue;
            }
            
            $stmt = $pdo->prepare("INSERT INTO materie (codice, nome, descrizione, tipologia) VALUES (?, ?, ?, ?)");
            $stmt->execute([$codice, $nome, $descrizione, $tipo]);
            
            $inserted++;
            echo "✅ [$codice] $nome ($tipo) - Inserita\n";
            
        } catch (PDOException $e) {
            $errors++;
            echo "❌ [$codice] $nome - Errore: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n📋 FASE 2: Verifica risultati\n";
    echo "----------------------------\n";
    
    // Conta le materie inserite
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM materie");
    $total = $stmt->fetch()['count'];
    
    // Conta per tipologia
    $stmt = $pdo->query("SELECT tipologia, COUNT(*) as count FROM materie GROUP BY tipologia");
    $tipi = $stmt->fetchAll();
    
    // Conta le materie OSS
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM materie WHERE codice LIKE 'OSS%'");
    $totalOSS = $stmt->fetch()['count'];
    
    echo "📊 Totale materie nel database: $total\n";
    echo "📊 Materie OSS inserite: $totalOSS\n";
    foreach ($tipi as $tipo) {
        echo "📊 $tipo[tipologia]: $tipo[count] materie\n";
    }
    
    echo "\n🎉 INSERIMENTO COMPLETATO!\n";
    echo "========================\n";
    echo "✅ Materie OSS inserite con successo: $inserted\n";
    echo "⚠️  Materie già esistenti (saltate): $skipped\n";
    echo "❌ Errori: $errors\n";
    echo "📊 Totale materie OSS nel database: $totalOSS\n\n";
    
    if ($inserted > 0) {
        echo "🚀 PROSSIMI PASSI:\n";
        echo "1. Crea il corso OSS\n";
        echo "2. Aggiungi i moduli OSS al corso\n";
        echo "3. Assegna docenti alle materie OSS\n";
        echo "4. Iscrivi studenti al corso OSS\n\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERRORE CRITICO: " . $e->getMessage() . "\n";
    echo "🔧 Controlla la connessione al database e riprova\n";
}

echo "📝 Script completato alle " . date('H:i:s d/m/Y') . "\n";
?>
