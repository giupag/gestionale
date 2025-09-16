<?php
/**
 * Script Inserimento Docenti OSS Aggiuntivi - Gestionale Formazione
 * 
 * Questo script inserisce 4 docenti OSS aggiuntivi con le loro abilitazioni specifiche
 */

require_once 'includes/config.php';

// Array dei 4 docenti OSS aggiuntivi
$docenti = [
    [
        'nome' => 'Arianna',
        'cognome' => 'Rando',
        'codice_fiscale' => 'RNDARN92F06H506F',
        'email' => 'arianna.rando@gmail.com',
        'telefono' => '3336789012',
        'titolo_studio' => 'Laurea',
        'materie' => [
            'Elementi di sociologia'
        ]
    ],
    [
        'nome' => 'Antonino',
        'cognome' => 'Savi',
        'codice_fiscale' => 'SVANTN89G07H507G',
        'email' => 'antonino.savi@virgilio.it',
        'telefono' => '3337890123',
        'titolo_studio' => 'Laurea',
        'materie' => [
            'Dietetica',
            'Dietetica2',
            'Gerontologia e geriatria'
        ]
    ],
    [
        'nome' => 'Nicola',
        'cognome' => 'Torina',
        'codice_fiscale' => 'TRNNCL86H08H508H',
        'email' => 'nicola.torina@libero.it',
        'telefono' => '3338901234',
        'titolo_studio' => 'Laurea',
        'materie' => [
            'Organizzazione e metodologia dei servizi sanitari e socio assistenziali',
            'Aspetti tecnici operativi dell\'igiene',
            'Interventi sanitari rivolti alla persona',
            'Interventi sociali i rivolti alla persona anziana e terminale in ambiente ospedaliero e territoriale',
            'Esercitazioni3',
            'Esercitazioni5',
            'Interventi socio sanitari rivolti ai pazienti oncologici in ambiente ospedaliero e territor.'
        ]
    ],
    [
        'nome' => 'Domenica',
        'cognome' => 'Ventimiglia',
        'codice_fiscale' => 'VNTDMN93I09H509I',
        'email' => 'domenica.ventimiglia@gmail.com',
        'telefono' => '3339012345',
        'titolo_studio' => 'Laurea',
        'materie' => [
            'Il ruolo dell\'OSS nei servizi socio sanitari'
        ]
    ]
];

echo "👨‍🏫 INSERIMENTO DOCENTI OSS AGGIUNTIVI - GESTIONALE FORMAZIONE\n";
echo "============================================================\n\n";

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
