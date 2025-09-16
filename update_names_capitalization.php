<?php
/**
 * Script to update name capitalization in studenti and docenti tables
 * This script ensures all names have proper capitalization (first letter uppercase, rest lowercase)
 */

require_once 'includes/config.php';
require_once 'includes/name_formatter.php';

// Set content type for JSON response
header('Content-Type: application/json');

try {
    // Get database connection
    $pdo = getDBConnection();
    
    // Check if this is a dry run (preview mode)
    $dryRun = isset($_GET['dry_run']) && $_GET['dry_run'] === '1';
    
    if ($dryRun) {
        // Preview mode - show what would be changed without making changes
        $preview = [];
        
        // Preview studenti changes
        $stmt = $pdo->query("SELECT id, nome, cognome FROM studenti");
        $studenti = $stmt->fetchAll();
        
        $studentiChanges = [];
        foreach ($studenti as $studente) {
            $formattedNames = formatPersonNames($studente['nome'], $studente['cognome']);
            
            if ($studente['nome'] !== $formattedNames['nome'] || 
                $studente['cognome'] !== $formattedNames['cognome']) {
                $studentiChanges[] = [
                    'id' => $studente['id'],
                    'current' => [
                        'nome' => $studente['nome'],
                        'cognome' => $studente['cognome']
                    ],
                    'formatted' => $formattedNames
                ];
            }
        }
        
        // Preview docenti changes
        $stmt = $pdo->query("SELECT id, nome, cognome FROM docenti");
        $docenti = $stmt->fetchAll();
        
        $docentiChanges = [];
        foreach ($docenti as $docente) {
            $formattedNames = formatPersonNames($docente['nome'], $docente['cognome']);
            
            if ($docente['nome'] !== $formattedNames['nome'] || 
                $docente['cognome'] !== $formattedNames['cognome']) {
                $docentiChanges[] = [
                    'id' => $docente['id'],
                    'current' => [
                        'nome' => $docente['nome'],
                        'cognome' => $docente['cognome']
                    ],
                    'formatted' => $formattedNames
                ];
            }
        }
        
        jsonResponse(true, [
            'dry_run' => true,
            'studenti_changes' => $studentiChanges,
            'docenti_changes' => $docentiChanges,
            'total_studenti_changes' => count($studentiChanges),
            'total_docenti_changes' => count($docentiChanges)
        ], 'Anteprima delle modifiche da apportare');
        
    } else {
        // Execute the actual updates
        $result = updateAllNames($pdo);
        
        if ($result['success']) {
            jsonResponse(true, $result, 'Formattazione nomi completata con successo');
        } else {
            jsonResponse(false, $result, 'Errore durante la formattazione dei nomi');
        }
    }
    
} catch (Exception $e) {
    error_log("Errore script formattazione nomi: " . $e->getMessage());
    jsonResponse(false, null, 'Errore interno del server: ' . $e->getMessage());
}
?>
