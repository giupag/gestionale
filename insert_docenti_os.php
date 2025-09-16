<?php
/**
 * Script Inserimento Docenti OS/OSA - Gestionale Formazione
 * 
 * Questo script inserisce 50 docenti con abilitazioni per materie OS/OSA
 */

require_once 'includes/config.php';

// Array dei 50 docenti con dati completi
$docenti = [
    ['Mario', 'Rossi', 'RSSMRA80A01H501U', 'mario.rossi@gmail.com', '3331234567', 'Laurea'],
    ['Giulia', 'Bianchi', 'BNCGLI85B02H502V', 'giulia.bianchi@virgilio.it', '3332345678', 'Master'],
    ['Luca', 'Verdi', 'VRDLCU82C03H503W', 'luca.verdi@libero.it', '3333456789', 'Laurea'],
    ['Sofia', 'Neri', 'NRESFI88D04H504X', 'sofia.neri@gmail.com', '3334567890', 'Superiore'],
    ['Marco', 'Gialli', 'GLLMRC92E05H505Y', 'marco.gialli@virgilio.it', '3335678901', 'Laurea'],
    ['Anna', 'Blu', 'BLUANN90F06H506Z', 'anna.blu@libero.it', '3336789012', 'Master'],
    ['Francesco', 'Rosa', 'RSAFRC87G07H507A', 'francesco.rosa@gmail.com', '3337890123', 'Laurea'],
    ['Elena', 'Viola', 'VLAELN84H08H508B', 'elena.viola@virgilio.it', '3338901234', 'Superiore'],
    ['Andrea', 'Arancione', 'ARNADR91I09H509C', 'andrea.arancione@libero.it', '3339012345', 'Laurea'],
    ['Chiara', 'Turchese', 'TRCCHR89L10H510D', 'chiara.turchese@gmail.com', '3340123456', 'Master'],
    ['Davide', 'Marrone', 'MRRDVD86M11H511E', 'davide.marrone@virgilio.it', '3341234567', 'Laurea'],
    ['Valentina', 'Grigio', 'GRGVLN93N12H512F', 'valentina.grigio@libero.it', '3342345678', 'Superiore'],
    ['Simone', 'Nero', 'NRRSMN88O13H513G', 'simone.nero@gmail.com', '3343456789', 'Laurea'],
    ['Federica', 'Bianco', 'BNCFDR85P14H514H', 'federica.bianco@virgilio.it', '3344567890', 'Master'],
    ['Roberto', 'Argento', 'RGTRBR92Q15H515I', 'roberto.argento@libero.it', '3345678901', 'Laurea'],
    ['Martina', 'Oro', 'OROMRT89R16H516L', 'martina.oro@gmail.com', '3346789012', 'Superiore'],
    ['Alessandro', 'Rame', 'RMELSN86S17H517M', 'alessandro.rame@virgilio.it', '3347890123', 'Laurea'],
    ['Camilla', 'Bronzo', 'BRNCMI93T18H518N', 'camilla.bronzo@libero.it', '3348901234', 'Master'],
    ['Matteo', 'Platino', 'PLTMTT90U19H519O', 'matteo.platino@gmail.com', '3349012345', 'Laurea'],
    ['Giorgia', 'Palladio', 'PLLGRG87V20H520P', 'giorgia.palladio@virgilio.it', '3350123456', 'Superiore'],
    ['Riccardo', 'Titanio', 'TTNRCC94W21H521Q', 'riccardo.titanio@libero.it', '3351234567', 'Laurea'],
    ['Sara', 'Cromo', 'CRMSRA91X22H522R', 'sara.cromo@gmail.com', '3352345678', 'Master'],
    ['Nicola', 'Nichel', 'NCHNCL88Y23H523S', 'nicola.nichel@virgilio.it', '3353456789', 'Laurea'],
    ['Alessia', 'Ferro', 'FRRLSS95Z24H524T', 'alessia.ferro@libero.it', '3354567890', 'Superiore'],
    ['Gabriele', 'Acciaio', 'CCAGBR92A25H525U', 'gabriele.acciaio@gmail.com', '3355678901', 'Laurea'],
    ['Elisa', 'Alluminio', 'LLMLSS89B26H526V', 'elisa.alluminio@virgilio.it', '3356789012', 'Master'],
    ['Tommaso', 'Zinco', 'ZNCTMM96C27H527W', 'tommaso.zinco@libero.it', '3357890123', 'Laurea'],
    ['Beatrice', 'Rame', 'RMBTRC93D28H528X', 'beatrice.rame@gmail.com', '3358901234', 'Superiore'],
    ['Filippo', 'Stagno', 'STGFLP90E29H529Y', 'filippo.stagno@virgilio.it', '3359012345', 'Laurea'],
    ['Vittoria', 'Piombo', 'PBMVTR87F30H530Z', 'vittoria.piombo@libero.it', '3360123456', 'Master'],
    ['Leonardo', 'Mercurio', 'MRCLNR94G31H531A', 'leonardo.mercurio@gmail.com', '3361234567', 'Laurea'],
    ['Greta', 'Argento', 'RGTRGT91H32H532B', 'greta.argento@virgilio.it', '3362345678', 'Superiore'],
    ['Diego', 'Oro', 'ORODGE88I33H533C', 'diego.oro@libero.it', '3363456789', 'Laurea'],
    ['Noemi', 'Platino', 'PLTNME95L34H534D', 'noemi.platino@gmail.com', '3364567890', 'Master'],
    ['Lorenzo', 'Palladio', 'PLLLRN92M35H535E', 'lorenzo.palladio@virgilio.it', '3365678901', 'Laurea'],
    ['Arianna', 'Titanio', 'TTNARN89N36H536F', 'arianna.titanio@libero.it', '3366789012', 'Superiore'],
    ['Christian', 'Cromo', 'CRMCHR96O37H537G', 'christian.cromo@gmail.com', '3367890123', 'Laurea'],
    ['Giada', 'Nichel', 'NCHGAD93P38H538H', 'giada.nichel@virgilio.it', '3368901234', 'Master'],
    ['Daniele', 'Ferro', 'FRRDNL90Q39H539I', 'daniele.ferro@libero.it', '3369012345', 'Laurea'],
    ['Ilaria', 'Acciaio', 'CCALRA87R40H540L', 'ilaria.acciaio@gmail.com', '3370123456', 'Superiore'],
    ['Emanuele', 'Alluminio', 'LLMNL94S41H541M', 'emanuele.alluminio@virgilio.it', '3371234567', 'Laurea'],
    ['Silvia', 'Zinco', 'ZNCSLV91T42H542N', 'silvia.zinco@libero.it', '3372345678', 'Master'],
    ['Antonio', 'Stagno', 'STGNTN88U43H543O', 'antonio.stagno@gmail.com', '3373456789', 'Laurea'],
    ['Claudia', 'Piombo', 'PBMCLD95V44H544P', 'claudia.piombo@virgilio.it', '3374567890', 'Superiore'],
    ['Stefano', 'Mercurio', 'MRCSTF92W45H545Q', 'stefano.mercurio@libero.it', '3375678901', 'Laurea'],
    ['Monica', 'Argento', 'RGTMNC89X46H546R', 'monica.argento@gmail.com', '3376789012', 'Master'],
    ['Paolo', 'Oro', 'OROPLO96Y47H547S', 'paolo.oro@virgilio.it', '3377890123', 'Laurea'],
    ['Cristina', 'Platino', 'PLTCRS93Z48H548T', 'cristina.platino@libero.it', '3378901234', 'Superiore'],
    ['Fabio', 'Palladio', 'PLLFBO90A49H549U', 'fabio.palladio@gmail.com', '3379012345', 'Laurea'],
    ['Sabrina', 'Titanio', 'TTNSBR87B50H550V', 'sabrina.titanio@virgilio.it', '3380123456', 'Master']
];

// Funzione per generare abilitazioni casuali per un docente (2-4 materie)
function generaAbilitazioni($docenteId, $materieDisponibili) {
    $numAbilitazioni = rand(2, 4); // 2-4 materie per docente
    $abilitazioni = [];
    $materieSelezionate = array_rand($materieDisponibili, $numAbilitazioni);
    
    if (!is_array($materieSelezionate)) {
        $materieSelezionate = [$materieSelezionate];
    }
    
    foreach ($materieSelezionate as $materiaId) {
        $abilitazioni[] = [
            'id_docente' => $docenteId,
            'id_materia' => $materiaId + 1 // +1 perché array_rand restituisce indici 0-based
        ];
    }
    
    return $abilitazioni;
}

echo "👨‍🏫 INSERIMENTO DOCENTI OS/OSA - GESTIONALE FORMAZIONE\n";
echo "====================================================\n\n";

try {
    $pdo = getDBConnection();
    
    // Verifica che le tabelle esistano
    $stmt = $pdo->query("SHOW TABLES LIKE 'docenti'");
    if ($stmt->rowCount() == 0) {
        echo "❌ ERRORE: Tabella 'docenti' non trovata!\n";
        exit;
    }
    
    $stmt = $pdo->query("SHOW TABLES LIKE 'materie'");
    if ($stmt->rowCount() == 0) {
        echo "❌ ERRORE: Tabella 'materie' non trovata!\n";
        exit;
    }
    
    // Recupera le materie disponibili (ID 1-50)
    $stmt = $pdo->query("SELECT id, nome FROM materie WHERE id BETWEEN 1 AND 50 ORDER BY id");
    $materieDisponibili = $stmt->fetchAll();
    
    if (count($materieDisponibili) == 0) {
        echo "❌ ERRORE: Nessuna materia trovata nel database!\n";
        echo "🔧 Esegui prima lo script insert_materie_os.php\n";
        exit;
    }
    
    echo "📋 FASE 1: Inserimento docenti\n";
    echo "------------------------------\n";
    
    $inserted = 0;
    $errors = 0;
    $tutteAbilitazioni = [];
    
    foreach ($docenti as $index => $docente) {
        $nome = $docente[0];
        $cognome = $docente[1];
        $codiceFiscale = $docente[2];
        $email = $docente[3];
        $telefono = $docente[4];
        $titoloStudio = $docente[5];
        
        try {
            $stmt = $pdo->prepare("INSERT INTO docenti (nome, cognome, codice_fiscale, email, telefono, titolo_studio) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $cognome, $codiceFiscale, $email, $telefono, $titoloStudio]);
            
            $docenteId = $pdo->lastInsertId();
            $inserted++;
            
            // Genera abilitazioni per questo docente
            $abilitazioni = generaAbilitazioni($docenteId, $materieDisponibili);
            $tutteAbilitazioni = array_merge($tutteAbilitazioni, $abilitazioni);
            
            echo "✅ [$codiceFiscale] $nome $cognome ($titoloStudio) - Inserito\n";
            
        } catch (PDOException $e) {
            $errors++;
            echo "❌ [$codiceFiscale] $nome $cognome - Errore: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n📋 FASE 2: Inserimento abilitazioni materie\n";
    echo "------------------------------------------\n";
    
    $abilitazioniInserite = 0;
    $abilitazioniErrori = 0;
    
    foreach ($tutteAbilitazioni as $abilitazione) {
        try {
            $stmt = $pdo->prepare("INSERT INTO materie_docenti (id_docente, id_materia) VALUES (?, ?)");
            $stmt->execute([$abilitazione['id_docente'], $abilitazione['id_materia']]);
            $abilitazioniInserite++;
        } catch (PDOException $e) {
            $abilitazioniErrori++;
            echo "❌ Errore abilitazione docente {$abilitazione['id_docente']} - materia {$abilitazione['id_materia']}: " . $e->getMessage() . "\n";
        }
    }
    
    echo "✅ Abilitazioni inserite: $abilitazioniInserite\n";
    if ($abilitazioniErrori > 0) {
        echo "❌ Errori abilitazioni: $abilitazioniErrori\n";
    }
    
    echo "\n📋 FASE 3: Verifica risultati\n";
    echo "----------------------------\n";
    
    // Conta i docenti inseriti
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM docenti");
    $totalDocenti = $stmt->fetch()['count'];
    
    // Conta per titolo di studio
    $stmt = $pdo->query("SELECT titolo_studio, COUNT(*) as count FROM docenti GROUP BY titolo_studio");
    $titoli = $stmt->fetchAll();
    
    // Conta le abilitazioni
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM materie_docenti");
    $totalAbilitazioni = $stmt->fetch()['count'];
    
    echo "📊 Totale docenti nel database: $totalDocenti\n";
    foreach ($titoli as $titolo) {
        echo "📊 $titolo[titolo_studio]: $titolo[count] docenti\n";
    }
    echo "📊 Totale abilitazioni: $totalAbilitazioni\n";
    
    echo "\n🎉 INSERIMENTO COMPLETATO!\n";
    echo "========================\n";
    echo "✅ Docenti inseriti con successo: $inserted\n";
    echo "❌ Errori docenti: $errors\n";
    echo "✅ Abilitazioni inserite: $abilitazioniInserite\n";
    echo "❌ Errori abilitazioni: $abilitazioniErrori\n";
    echo "📊 Totale docenti nel database: $totalDocenti\n";
    echo "📊 Totale abilitazioni: $totalAbilitazioni\n\n";
    
    if ($inserted > 0) {
        echo "🚀 PROSSIMI PASSI:\n";
        echo "1. Inserisci gli studenti\n";
        echo "2. Crea i corsi\n";
        echo "3. Aggiungi i moduli ai corsi\n";
        echo "4. Iscrivi gli studenti ai corsi\n\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERRORE CRITICO: " . $e->getMessage() . "\n";
    echo "🔧 Controlla la connessione al database e riprova\n";
}

echo "📝 Script completato alle " . date('H:i:s d/m/Y') . "\n";
?>
