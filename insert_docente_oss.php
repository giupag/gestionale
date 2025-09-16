<?php
/**
 * Script Inserimento Docente OSS - Gestionale Formazione
 * 
 * Questo script inserisce il docente Gabriele Faso per le materie OSS
 */

require_once 'includes/config.php';

// Dati del docente
$docente = [
    'nome' => 'Gabriele',
    'cognome' => 'Faso',
    'codice_fiscale' => 'FASGAB80A01H501U',
    'email' => 'gabriele.faso@gmail.com',
    'telefono' => '3331234567',
    'titolo_studio' => 'Laurea'
];

// Materie da abilitare (cerca per nome)
$materieDaAbilitare = [
    'Aspetti giuridici deont. ed etici della professione',
    'Esercitazioni1'
];

echo "👨‍🏫 INSERIMENTO DOCENTE OSS - GESTIONALE FORMAZIONE\n";
echo "==================================================\n\n";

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
    
    $stmt = $pdo->query("SHOW TABLES LIKE 'materie_docenti'");
    if ($stmt->rowCount() == 0) {
        echo "❌ ERRORE: Tabella 'materie_docenti' non trovata!\n";
        exit;
    }
    
    echo "📋 FASE 1: Inserimento docente\n";
    echo "------------------------------\n";
    
    // Verifica se il docente esiste già
    $stmt = $pdo->prepare("SELECT id FROM docenti WHERE codice_fiscale = ? OR email = ?");
    $stmt->execute([$docente['codice_fiscale'], $docente['email']]);
    
    if ($stmt->rowCount() > 0) {
        echo "⚠️  Docente già esistente, recupero ID esistente...\n";
        $docenteEsistente = $stmt->fetch();
        $docenteId = $docenteEsistente['id'];
        echo "✅ Docente trovato con ID: $docenteId\n";
    } else {
        // Inserisci il nuovo docente
        try {
            $stmt = $pdo->prepare("INSERT INTO docenti (nome, cognome, codice_fiscale, email, telefono, titolo_studio) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $docente['nome'],
                $docente['cognome'],
                $docente['codice_fiscale'],
                $docente['email'],
                $docente['telefono'],
                $docente['titolo_studio']
            ]);
            
            $docenteId = $pdo->lastInsertId();
            echo "✅ [$docente[codice_fiscale]] $docente[nome] $docente[cognome] ($docente[titolo_studio]) - Inserito con ID: $docenteId\n";
            
        } catch (PDOException $e) {
            echo "❌ Errore inserimento docente: " . $e->getMessage() . "\n";
            exit;
        }
    }
    
    echo "\n📋 FASE 2: Ricerca e abilitazione materie\n";
    echo "----------------------------------------\n";
    
    $materieTrovate = [];
    $materieNonTrovate = [];
    
    foreach ($materieDaAbilitare as $nomeMateria) {
        $stmt = $pdo->prepare("SELECT id, codice, nome FROM materie WHERE nome = ?");
        $stmt->execute([$nomeMateria]);
        
        if ($stmt->rowCount() > 0) {
            $materia = $stmt->fetch();
            $materieTrovate[] = $materia;
            echo "✅ Materia trovata: [$materia[codice]] $materia[nome] (ID: $materia[id])\n";
        } else {
            $materieNonTrovate[] = $nomeMateria;
            echo "❌ Materia non trovata: $nomeMateria\n";
        }
    }
    
    if (count($materieNonTrovate) > 0) {
        echo "\n⚠️  ATTENZIONE: Alcune materie non sono state trovate!\n";
        echo "🔧 Assicurati di aver eseguito prima lo script insert_materie_oss.php\n";
        echo "📋 Materie mancanti:\n";
        foreach ($materieNonTrovate as $materia) {
            echo "   - $materia\n";
        }
    }
    
    echo "\n📋 FASE 3: Inserimento abilitazioni\n";
    echo "----------------------------------\n";
    
    $abilitazioniInserite = 0;
    $abilitazioniErrori = 0;
    $abilitazioniEsistenti = 0;
    
    foreach ($materieTrovate as $materia) {
        // Verifica se l'abilitazione esiste già
        $stmt = $pdo->prepare("SELECT id FROM materie_docenti WHERE id_docente = ? AND id_materia = ?");
        $stmt->execute([$docenteId, $materia['id']]);
        
        if ($stmt->rowCount() > 0) {
            $abilitazioniEsistenti++;
            echo "⚠️  Abilitazione già esistente: $materia[nome]\n";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO materie_docenti (id_docente, id_materia) VALUES (?, ?)");
                $stmt->execute([$docenteId, $materia['id']]);
                $abilitazioniInserite++;
                echo "✅ Abilitazione inserita: $materia[nome]\n";
            } catch (PDOException $e) {
                $abilitazioniErrori++;
                echo "❌ Errore abilitazione $materia[nome]: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "\n📋 FASE 4: Verifica risultati\n";
    echo "----------------------------\n";
    
    // Conta le abilitazioni del docente
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM materie_docenti md 
        JOIN materie m ON md.id_materia = m.id 
        WHERE md.id_docente = ?
    ");
    $stmt->execute([$docenteId]);
    $totalAbilitazioni = $stmt->fetch()['count'];
    
    // Lista le abilitazioni del docente
    $stmt = $pdo->prepare("
        SELECT m.codice, m.nome, m.tipologia 
        FROM materie_docenti md 
        JOIN materie m ON md.id_materia = m.id 
        WHERE md.id_docente = ? 
        ORDER BY m.codice
    ");
    $stmt->execute([$docenteId]);
    $abilitazioni = $stmt->fetchAll();
    
    echo "📊 Docente: $docente[nome] $docente[cognome] (ID: $docenteId)\n";
    echo "📊 Email: $docente[email]\n";
    echo "📊 Telefono: $docente[telefono]\n";
    echo "📊 Titolo di studio: $docente[titolo_studio]\n";
    echo "📊 Totale abilitazioni: $totalAbilitazioni\n\n";
    
    echo "📋 Materie abilitate:\n";
    foreach ($abilitazioni as $abilitazione) {
        echo "   - [$abilitazione[codice]] $abilitazione[nome] ($abilitazione[tipologia])\n";
    }
    
    echo "\n🎉 INSERIMENTO COMPLETATO!\n";
    echo "========================\n";
    echo "✅ Docente inserito/trovato: $docente[nome] $docente[cognome]\n";
    echo "✅ Abilitazioni inserite: $abilitazioniInserite\n";
    echo "⚠️  Abilitazioni già esistenti: $abilitazioniEsistenti\n";
    echo "❌ Errori abilitazioni: $abilitazioniErrori\n";
    echo "📊 Totale abilitazioni attive: $totalAbilitazioni\n\n";
    
    if ($abilitazioniInserite > 0 || $abilitazioniEsistenti > 0) {
        echo "🚀 PROSSIMI PASSI:\n";
        echo "1. Crea il corso OSS\n";
        echo "2. Aggiungi i moduli OSS al corso\n";
        echo "3. Assegna Gabriele Faso ai moduli delle sue materie\n";
        echo "4. Iscrivi studenti al corso OSS\n\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERRORE CRITICO: " . $e->getMessage() . "\n";
    echo "🔧 Controlla la connessione al database e riprova\n";
}

echo "📝 Script completato alle " . date('H:i:s d/m/Y') . "\n";
?>
