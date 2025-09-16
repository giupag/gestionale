<?php
/**
 * Script Inserimento Docenti OSS Completi - Gestionale Formazione
 * 
 * Questo script inserisce 5 docenti OSS con le loro abilitazioni specifiche
 */

require_once 'includes/config.php';

// Array dei 5 docenti OSS
$docenti = [
    [
        'nome' => 'Claudia',
        'cognome' => 'Lo Porto',
        'codice_fiscale' => 'LPTCLD85A01H501A',
        'email' => 'claudia.loporto@virgilio.it',
        'telefono' => '3331234567',
        'titolo_studio' => 'Laurea',
        'materie' => [
            'Disposiz. Gen. in materia di protez. della salute e della sicur. dei lavoratori'
        ]
    ],
    [
        'nome' => 'Graziangela',
        'cognome' => 'Melotti',
        'codice_fiscale' => 'MLTGRZ88B02H502B',
        'email' => 'graziangela.melotti@libero.it',
        'telefono' => '3332345678',
        'titolo_studio' => 'Laurea',
        'materie' => [
            'Interventi sociali rivolti all\'infanzia e all\'adolescenza2',
            'Psicologia del bambino e dell\'adolescente'
        ]
    ],
    [
        'nome' => 'Simona',
        'cognome' => 'Merendino',
        'codice_fiscale' => 'MRDSMN91C03H503C',
        'email' => 'simona.merendino@gmail.com',
        'telefono' => '3333456789',
        'titolo_studio' => 'Laurea',
        'materie' => [
            'Interventi sanitari rivolti all\'infanzia ed all\'adolescenza in ambiente osped. e territ.',
            'Interventi sanitari rivolti all\'infanzia ed all\'adolescenza in ambiente osped. e territ.2',
            'Interventi sociali rivolti all\'infanzia e all\'adolescenza',
            'Interv. sanitari rivolti alla persona con disabilità in ambiente osped. e territ.2',
            'Interventi sanitarti rivolti alla persona con disagio psichico in ambiente ospedaliero e territ.'
        ]
    ],
    [
        'nome' => 'Stefano',
        'cognome' => 'Micale',
        'codice_fiscale' => 'MCLSTF87D04H504D',
        'email' => 'stefano.micale@virgilio.it',
        'telefono' => '3334567890',
        'titolo_studio' => 'Laurea',
        'materie' => [
            'Elementi di comfort alberghiero',
            'Esercitazioni2',
            'Recupero e riabilitazione funzionale nell\'anziano2'
        ]
    ],
    [
        'nome' => 'Ivan',
        'cognome' => 'Pagano',
        'codice_fiscale' => 'PGNIVN84E05H505E',
        'email' => 'ivan.pagano@libero.it',
        'telefono' => '3335678901',
        'titolo_studio' => 'Laurea',
        'materie' => [
            'Elementi di psicologia',
            'Interventi sociali rivolti alla persona',
            'Pediatria',
            'Recupero e riabilitazione funzionale nell\'anziano',
            'Interv. sanitari rivolti alla persona con disabilità in ambiente osped. e territ.',
            'Interventi sociali rivolti alla persona con disabilità in ambiente territoriale',
            'Recupero e riabilitazione della persona con disabilità',
            'Interventi sociali rivolti alla persona con disagio psichico in ambiente ospedaliero e territ.',
            'Interventi socio sanitari rivolti ai pazienti oncologici in ambiente ospedaliero e territor.2'
        ]
    ]
];

echo "👨‍🏫 INSERIMENTO DOCENTI OSS COMPLETI - GESTIONALE FORMAZIONE\n";
echo "==========================================================\n\n";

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
    
    $docentiInseriti = 0;
    $docentiEsistenti = 0;
    $erroriDocenti = 0;
    $totalAbilitazioni = 0;
    $erroriAbilitazioni = 0;
    
    foreach ($docenti as $index => $docente) {
        echo "📋 DOCENTE " . ($index + 1) . ": $docente[nome] $docente[cognome]\n";
        echo str_repeat("-", 50) . "\n";
        
        // FASE 1: Inserimento docente
        echo "🔍 Verifica esistenza docente...\n";
        
        $stmt = $pdo->prepare("SELECT id FROM docenti WHERE codice_fiscale = ? OR email = ?");
        $stmt->execute([$docente['codice_fiscale'], $docente['email']]);
        
        if ($stmt->rowCount() > 0) {
            $docenteEsistente = $stmt->fetch();
            $docenteId = $docenteEsistente['id'];
            $docentiEsistenti++;
            echo "⚠️  Docente già esistente, ID: $docenteId\n";
        } else {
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
                $docentiInseriti++;
                echo "✅ Docente inserito con ID: $docenteId\n";
                
            } catch (PDOException $e) {
                $erroriDocenti++;
                echo "❌ Errore inserimento docente: " . $e->getMessage() . "\n";
                continue;
            }
        }
        
        // FASE 2: Ricerca e abilitazione materie
        echo "🔍 Ricerca materie per abilitazione...\n";
        
        $materieTrovate = [];
        $materieNonTrovate = [];
        
        foreach ($docente['materie'] as $nomeMateria) {
            $stmt = $pdo->prepare("SELECT id, codice, nome FROM materie WHERE nome = ?");
            $stmt->execute([$nomeMateria]);
            
            if ($stmt->rowCount() > 0) {
                $materia = $stmt->fetch();
                $materieTrovate[] = $materia;
                echo "   ✅ [$materia[codice]] $materia[nome]\n";
            } else {
                $materieNonTrovate[] = $nomeMateria;
                echo "   ❌ NON TROVATA: $nomeMateria\n";
            }
        }
        
        if (count($materieNonTrovate) > 0) {
            echo "   ⚠️  Materie non trovate: " . count($materieNonTrovate) . "\n";
        }
        
        // FASE 3: Inserimento abilitazioni
        echo "🔗 Inserimento abilitazioni...\n";
        
        $abilitazioniInserite = 0;
        $abilitazioniEsistenti = 0;
        
        foreach ($materieTrovate as $materia) {
            // Verifica se l'abilitazione esiste già
            $stmt = $pdo->prepare("SELECT id FROM materie_docenti WHERE id_docente = ? AND id_materia = ?");
            $stmt->execute([$docenteId, $materia['id']]);
            
            if ($stmt->rowCount() > 0) {
                $abilitazioniEsistenti++;
                echo "   ⚠️  Già abilitato: $materia[nome]\n";
            } else {
                try {
                    $stmt = $pdo->prepare("INSERT INTO materie_docenti (id_docente, id_materia) VALUES (?, ?)");
                    $stmt->execute([$docenteId, $materia['id']]);
                    $abilitazioniInserite++;
                    $totalAbilitazioni++;
                    echo "   ✅ Abilitato: $materia[nome]\n";
                } catch (PDOException $e) {
                    $erroriAbilitazioni++;
                    echo "   ❌ Errore: $materia[nome] - " . $e->getMessage() . "\n";
                }
            }
        }
        
        echo "📊 Riepilogo: $abilitazioniInserite nuove, $abilitazioniEsistenti esistenti\n";
        echo "\n";
    }
    
    echo "📋 FASE FINALE: Verifica risultati\n";
    echo "==================================\n";
    
    // Statistiche finali
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM docenti");
    $totalDocenti = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM materie_docenti");
    $totalAbilitazioniDB = $stmt->fetch()['count'];
    
    echo "📊 DOCENTI:\n";
    echo "   ✅ Inseriti: $docentiInseriti\n";
    echo "   ⚠️  Esistenti: $docentiEsistenti\n";
    echo "   ❌ Errori: $erroriDocenti\n";
    echo "   📊 Totale nel database: $totalDocenti\n\n";
    
    echo "📊 ABILITAZIONI:\n";
    echo "   ✅ Inserite in questa sessione: $totalAbilitazioni\n";
    echo "   ❌ Errori: $erroriAbilitazioni\n";
    echo "   📊 Totale nel database: $totalAbilitazioniDB\n\n";
    
    // Lista finale dei docenti inseriti
    echo "📋 DOCENTI INSERITI/AGGIORNATI:\n";
    echo "===============================\n";
    
    foreach ($docenti as $docente) {
        $stmt = $pdo->prepare("SELECT id FROM docenti WHERE codice_fiscale = ?");
        $stmt->execute([$docente['codice_fiscale']]);
        if ($stmt->rowCount() > 0) {
            $docenteId = $stmt->fetch()['id'];
            
            // Conta abilitazioni
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as count 
                FROM materie_docenti md 
                JOIN materie m ON md.id_materia = m.id 
                WHERE md.id_docente = ?
            ");
            $stmt->execute([$docenteId]);
            $countAbilitazioni = $stmt->fetch()['count'];
            
            echo "👨‍🏫 $docente[nome] $docente[cognome] (ID: $docenteId)\n";
            echo "   📧 $docente[email]\n";
            echo "   📞 $docente[telefono]\n";
            echo "   🎓 $docente[titolo_studio]\n";
            echo "   📚 Abilitazioni: $countAbilitazioni materie\n\n";
        }
    }
    
    echo "🎉 INSERIMENTO COMPLETATO!\n";
    echo "========================\n";
    echo "✅ Docenti processati: " . count($docenti) . "\n";
    echo "✅ Nuove abilitazioni: $totalAbilitazioni\n";
    echo "❌ Errori totali: " . ($erroriDocenti + $erroriAbilitazioni) . "\n\n";
    
    if ($totalAbilitazioni > 0) {
        echo "🚀 PROSSIMI PASSI:\n";
        echo "1. Crea il corso OSS\n";
        echo "2. Aggiungi i moduli OSS al corso\n";
        echo "3. Assegna i docenti ai rispettivi moduli\n";
        echo "4. Iscrivi studenti al corso OSS\n\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERRORE CRITICO: " . $e->getMessage() . "\n";
    echo "🔧 Controlla la connessione al database e riprova\n";
}

echo "📝 Script completato alle " . date('H:i:s d/m/Y') . "\n";
?>
