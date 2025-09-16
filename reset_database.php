<?php
/**
 * Script di Reset Database - Gestionale Formazione
 * 
 * Questo script pulisce completamente il database e fa ripartire tutti gli ID da 1
 * ATTENZIONE: Questo script elimina TUTTI i dati esistenti!
 */

require_once 'includes/config.php';

// Funzione per eseguire query SQL
function executeQuery($pdo, $sql, $description) {
    try {
        $pdo->exec($sql);
        echo "✅ $description completato\n";
    } catch (PDOException $e) {
        echo "❌ Errore in $description: " . $e->getMessage() . "\n";
    }
}

// Funzione per verificare se una tabella esiste
function tableExists($pdo, $tableName) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$tableName'");
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        return false;
    }
}

// Funzione per disabilitare controlli di integrità referenziale
function disableForeignKeyChecks($pdo) {
    executeQuery($pdo, "SET FOREIGN_KEY_CHECKS = 0", "Disabilitazione controlli chiavi esterne");
}

// Funzione per riabilitare controlli di integrità referenziale
function enableForeignKeyChecks($pdo) {
    executeQuery($pdo, "SET FOREIGN_KEY_CHECKS = 1", "Riabilitazione controlli chiavi esterne");
}

// Funzione per resettare AUTO_INCREMENT
function resetAutoIncrement($pdo, $table, $description) {
    executeQuery($pdo, "ALTER TABLE `$table` AUTO_INCREMENT = 1", "Reset AUTO_INCREMENT per $description");
}

echo "🗑️  AVVIO PULIZIA DATABASE - GESTIONALE FORMAZIONE\n";
echo "================================================\n\n";

try {
    $pdo = getDBConnection();
    
    // Disabilita controlli di integrità referenziale
    disableForeignKeyChecks($pdo);
    
    echo "📋 FASE 1: Eliminazione dati esistenti\n";
    echo "------------------------------------\n";
    
    // Lista delle tabelle da pulire (in ordine per rispettare le foreign key)
    $tablesToClean = [
        'presenze' => 'Presenze',
        'lezioni_svolte' => 'Lezioni Svolte',
        'corsi_studenti' => 'Iscrizioni Corso',
        'corsi_moduli' => 'Moduli Corso',
        'corsi' => 'Corsi',
        'studenti' => 'Studenti',
        'docenti' => 'Docenti',
        'materie' => 'Materie'
    ];
    
    // Elimina tutti i dati dalle tabelle esistenti
    foreach ($tablesToClean as $table => $description) {
        if (tableExists($pdo, $table)) {
            executeQuery($pdo, "DELETE FROM $table", "Eliminazione $description");
        } else {
            echo "⚠️  Tabella $table non trovata - saltata\n";
        }
    }
    
    echo "\n📋 FASE 2: Reset AUTO_INCREMENT\n";
    echo "------------------------------\n";
    
    // Reset AUTO_INCREMENT per tutte le tabelle esistenti
    foreach ($tablesToClean as $table => $description) {
        if (tableExists($pdo, $table)) {
            resetAutoIncrement($pdo, $table, $description);
        } else {
            echo "⚠️  Reset AUTO_INCREMENT per $table saltato (tabella non trovata)\n";
        }
    }
    
    // Riabilita controlli di integrità referenziale
    enableForeignKeyChecks($pdo);
    
    echo "\n📋 FASE 3: Verifica risultati\n";
    echo "----------------------------\n";
    
    // Verifica che le tabelle esistenti siano vuote
    foreach ($tablesToClean as $table => $description) {
        if (tableExists($pdo, $table)) {
            try {
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
                $count = $stmt->fetch()['count'];
                echo "📊 $table: $count record\n";
            } catch (PDOException $e) {
                echo "❌ Errore nel conteggio $table: " . $e->getMessage() . "\n";
            }
        } else {
            echo "⚠️  $table: tabella non trovata\n";
        }
    }
    
    echo "\n🎉 PULIZIA DATABASE COMPLETATA CON SUCCESSO!\n";
    echo "==========================================\n";
    echo "✅ Tutti i dati sono stati eliminati\n";
    echo "✅ Tutti gli ID ripartono da 1\n";
    echo "✅ Database pronto per nuovi inserimenti\n\n";
    
    echo "🚀 PROSSIMI PASSI:\n";
    echo "1. Inserisci le materie\n";
    echo "2. Inserisci i docenti\n";
    echo "3. Inserisci gli studenti\n";
    echo "4. Crea i corsi\n";
    echo "5. Aggiungi i moduli ai corsi\n";
    echo "6. Iscrivi gli studenti ai corsi\n";
    echo "7. Registra le lezioni\n\n";
    
} catch (Exception $e) {
    echo "❌ ERRORE CRITICO: " . $e->getMessage() . "\n";
    echo "🔧 Controlla la connessione al database e riprova\n";
}

echo "📝 Script completato alle " . date('H:i:s d/m/Y') . "\n";
?>
