<?php
/**
 * Script Inserimento Studenti OSS - Gestionale Formazione
 * 
 * Questo script inserisce 20 studenti OSS con nomi in stampatello
 */

require_once 'includes/config.php';

// Array dei 20 studenti OSS
$studenti = [
    ['EMANUELE', 'AMATO', 'MNTMNL90A01H501A', 'emanuele.amato@gmail.com', '3331234567', '1990-01-15'],
    ['ANTONIO', 'CANDELA', 'CNDNTN87B02H502B', 'antonio.candela@virgilio.it', '3332345678', '1987-02-20'],
    ['VITTORIO', 'CASSARA\'', 'CSSVTR93C03H503C', 'vittorio.cassara@libero.it', '3333456789', '1993-03-25'],
    ['GIUSEPPINA', 'LO MANTO', 'LMNGPP88D04H504D', 'giuseppina.lomanto@gmail.com', '3334567890', '1988-04-10'],
    ['DOMENICO', 'LO VERSO', 'LVRDMN91E05H505E', 'domenico.loverso@virgilio.it', '3335678901', '1991-05-05'],
    ['VIVIANA', 'MANETTI', 'MNTVVN86F06H506F', 'viviana.manetti@libero.it', '3336789012', '1986-06-12'],
    ['LUISA', 'MAZZARA', 'MZZLSA92G07H507G', 'luisa.mazzara@gmail.com', '3337890123', '1992-07-18'],
    ['MARIANNA', 'STASSI', 'STSMRN89H08H508H', 'marianna.stassi@virgilio.it', '3338901234', '1989-08-22'],
    ['BIAGIO', 'PILO', 'PLOBGI94I09H509I', 'biagio.pilo@libero.it', '3339012345', '1994-09-30'],
    ['GIUSEPPA', 'ARDITO', 'RDTGPP87L10H510L', 'giuseppa.ardito@gmail.com', '3340123456', '1987-10-08'],
    ['MARIANNA', 'DE SIMONE', 'DSMMRN91M11H511M', 'marianna.desimone@virgilio.it', '3341234567', '1991-11-14'],
    ['SONIA LORENA', 'ROTOLO', 'RTLSLR88N12H512N', 'sonialorena.rotolo@libero.it', '3342345678', '1988-12-03'],
    ['FABIOLA', 'CAPIZZI', 'CPZFBL93O13H513O', 'fabiola.capizzi@gmail.com', '3343456789', '1993-01-28'],
    ['CARMELO', 'CATANIA', 'CTNCRM90P14H514P', 'carmelo.catania@virgilio.it', '3344567890', '1990-02-16'],
    ['LORENZO', 'SAIA', 'SAILRN87Q15H515Q', 'lorenzo.saia@libero.it', '3345678901', '1987-03-07'],
    ['COSTANZA', 'DI ROSALIA', 'DRSCST92R16H516R', 'costanza.dirosalia@gmail.com', '3346789012', '1992-04-19'],
    ['MIRIAM', 'TRENTACOSTI', 'TRNMRM89S17H517S', 'miriam.trentacosti@virgilio.it', '3347890123', '1989-05-11'],
    ['SARA', 'AROMATICO', 'RMTSRA94T18H518T', 'sara.aromatico@libero.it', '3348901234', '1994-06-26'],
    ['LOREDANA', 'MAZZA', 'MZZLRD90U19H519U', 'loredana.mazza@gmail.com', '3349012345', '1990-07-13'],
    ['GIUSEPPE', 'TAGLIARINI', 'TGLGPP87V20H520V', 'giuseppe.tagliarini@virgilio.it', '3350123456', '1987-08-04']
];

echo "👨‍🎓 INSERIMENTO STUDENTI OSS - GESTIONALE FORMAZIONE\n";
echo "==================================================\n\n";

try {
    $pdo = getDBConnection();
    
    // Verifica che la tabella studenti esista
    $stmt = $pdo->query("SHOW TABLES LIKE 'studenti'");
    if ($stmt->rowCount() == 0) {
        echo "❌ ERRORE: Tabella 'studenti' non trovata!\n";
        echo "🔧 Assicurati che il database sia stato creato correttamente.\n";
        exit;
    }
    
    echo "📋 FASE 1: Inserimento studenti OSS\n";
    echo "-----------------------------------\n";
    
    $inserted = 0;
    $errors = 0;
    $skipped = 0;
    
    foreach ($studenti as $index => $studente) {
        $nome = $studente[0];
        $cognome = $studente[1];
        $codiceFiscale = $studente[2];
        $email = $studente[3];
        $telefono = $studente[4];
        $dataNascita = $studente[5];
        
        try {
            // Verifica se lo studente esiste già
            $stmt = $pdo->prepare("SELECT id FROM studenti WHERE codice_fiscale = ? OR email = ?");
            $stmt->execute([$codiceFiscale, $email]);
            
            if ($stmt->rowCount() > 0) {
                $skipped++;
                echo "⚠️  [$codiceFiscale] $nome $cognome - Già esistente, saltato\n";
                continue;
            }
            
            $stmt = $pdo->prepare("INSERT INTO studenti (nome, cognome, codice_fiscale, email, telefono, data_nascita) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $cognome, $codiceFiscale, $email, $telefono, $dataNascita]);
            
            $inserted++;
            echo "✅ [$codiceFiscale] $nome $cognome ($dataNascita) - Inserito\n";
            
        } catch (PDOException $e) {
            $errors++;
            echo "❌ [$codiceFiscale] $nome $cognome - Errore: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n📋 FASE 2: Verifica risultati\n";
    echo "----------------------------\n";
    
    // Conta gli studenti inseriti
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM studenti");
    $total = $stmt->fetch()['count'];
    
    // Conta per anno di nascita (decenni)
    $stmt = $pdo->query("
        SELECT 
            CASE 
                WHEN YEAR(data_nascita) BETWEEN 1980 AND 1989 THEN 'Anni 80'
                WHEN YEAR(data_nascita) BETWEEN 1990 AND 1999 THEN 'Anni 90'
                WHEN YEAR(data_nascita) BETWEEN 2000 AND 2009 THEN 'Anni 2000'
                ELSE 'Altri'
            END as decade,
            COUNT(*) as count 
        FROM studenti 
        GROUP BY decade
        ORDER BY decade
    ");
    $decadi = $stmt->fetchAll();
    
    // Conta per dominio email
    $stmt = $pdo->query("
        SELECT 
            SUBSTRING_INDEX(email, '@', -1) as dominio,
            COUNT(*) as count 
        FROM studenti 
        GROUP BY dominio
        ORDER BY count DESC
    ");
    $domini = $stmt->fetchAll();
    
    // Conta studenti OSS (con nomi in stampatello)
    $stmt = $pdo->query("
        SELECT COUNT(*) as count 
        FROM studenti 
        WHERE nome = UPPER(nome) AND cognome = UPPER(cognome)
    ");
    $studentiOSS = $stmt->fetch()['count'];
    
    echo "📊 Totale studenti nel database: $total\n";
    echo "📊 Studenti OSS (stampatello): $studentiOSS\n";
    echo "\n📊 Distribuzione per decennio di nascita:\n";
    foreach ($decadi as $decade) {
        echo "📊 $decade[decade]: $decade[count] studenti\n";
    }
    
    echo "\n📊 Distribuzione per dominio email:\n";
    foreach ($domini as $dominio) {
        echo "📊 $dominio[dominio]: $dominio[count] studenti\n";
    }
    
    echo "\n📋 LISTA STUDENTI OSS INSERITI:\n";
    echo "===============================\n";
    
    // Lista gli studenti OSS inseriti
    $stmt = $pdo->query("
        SELECT nome, cognome, codice_fiscale, email, data_nascita 
        FROM studenti 
        WHERE nome = UPPER(nome) AND cognome = UPPER(cognome)
        ORDER BY cognome, nome
    ");
    $studentiOSSLista = $stmt->fetchAll();
    
    foreach ($studentiOSSLista as $studente) {
        echo "👨‍🎓 $studente[cognome] $studente[nome]\n";
        echo "   📧 $studente[email]\n";
        echo "   📅 $studente[data_nascita]\n";
        echo "   🆔 $studente[codice_fiscale]\n\n";
    }
    
    echo "🎉 INSERIMENTO COMPLETATO!\n";
    echo "========================\n";
    echo "✅ Studenti OSS inseriti con successo: $inserted\n";
    echo "⚠️  Studenti già esistenti (saltati): $skipped\n";
    echo "❌ Errori: $errors\n";
    echo "📊 Totale studenti OSS nel database: $studentiOSS\n";
    echo "📊 Totale studenti nel database: $total\n\n";
    
    if ($inserted > 0) {
        echo "🚀 PROSSIMI PASSI:\n";
        echo "1. Crea il corso OSS\n";
        echo "2. Aggiungi i moduli OSS al corso\n";
        echo "3. Iscrivi gli studenti OSS al corso\n";
        echo "4. Assegna i docenti ai moduli\n";
        echo "5. Registra le lezioni\n\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERRORE CRITICO: " . $e->getMessage() . "\n";
    echo "🔧 Controlla la connessione al database e riprova\n";
}

echo "📝 Script completato alle " . date('H:i:s d/m/Y') . "\n";
?>
