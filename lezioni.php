<?php
require_once 'includes/config.php';

// Ottieni l'ID del corso dalla query string
$corso_id = isset($_GET['corso_id']) ? (int)$_GET['corso_id'] : 0;

if ($corso_id <= 0) {
    header('Location: corsi.php');
    exit;
}

try {
    $pdo = getDBConnection();
    
    // Ottieni i dati del corso
    $stmt = $pdo->prepare("SELECT id, titolo, data_inizio, data_fine FROM corsi WHERE id = ?");
    $stmt->execute([$corso_id]);
    $corso = $stmt->fetch();
    
    if (!$corso) {
        header('Location: corsi.php');
        exit;
    }
    
    // Ottieni i moduli del corso con le lezioni
    $stmt = $pdo->prepare("
        SELECT 
            cm.id as modulo_id,
            m.nome as materia,
            CONCAT(d.cognome, ' ', d.nome) as docente,
            cm.ore_previste,
            COUNT(ls.id) as lezioni_svolte,
            SUM(TIMESTAMPDIFF(MINUTE, ls.ora_inizio, ls.ora_fine)) as minuti_svolti
        FROM corsi_moduli cm
        LEFT JOIN materie m ON cm.id_materia = m.id
        LEFT JOIN docenti d ON cm.id_docente = d.id
        LEFT JOIN lezioni_svolte ls ON cm.id = ls.id_modulo
        WHERE cm.id_corso = ?
        GROUP BY cm.id, m.nome, d.cognome, d.nome, cm.ore_previste
        ORDER BY m.nome
    ");
    $stmt->execute([$corso_id]);
    $moduli = $stmt->fetchAll();
    
    // Calcola ore totali del corso e ore già svolte
    try {
        $stmt = $pdo->prepare("
            SELECT 
                SUM(cm.ore_previste) as ore_totali_corso
            FROM corsi_moduli cm
            WHERE cm.id_corso = ?
        ");
        $stmt->execute([$corso_id]);
        $ore_totali = $stmt->fetch()['ore_totali_corso'] ?? 0;
        
        $stmt = $pdo->prepare("
            SELECT 
                COALESCE(SUM(TIMESTAMPDIFF(MINUTE, ls.ora_inizio, ls.ora_fine) / 60), 0) as ore_svolte_totali
            FROM lezioni_svolte ls
            JOIN corsi_moduli cm ON ls.id_modulo = cm.id
            WHERE cm.id_corso = ?
        ");
        $stmt->execute([$corso_id]);
        $ore_svolte = $stmt->fetch()['ore_svolte_totali'] ?? 0;
        
        $ore_corso = [
            'ore_totali_corso' => $ore_totali,
            'ore_svolte_totali' => $ore_svolte
        ];
    } catch (Exception $e) {
        $ore_corso = [
            'ore_totali_corso' => 0,
            'ore_svolte_totali' => 0
        ];
        error_log("Errore calcolo ore: " . $e->getMessage());
    }
    
    // Ottieni le lezioni recenti con dati completi
    $stmt = $pdo->prepare("
        SELECT 
            ls.id,
            ls.data,
            ls.ora_inizio,
            ls.ora_fine,
            ls.argomenti,
            ls.note,
            m.nome as materia,
            CONCAT(d.cognome, ' ', d.nome) as docente,
            TIMESTAMPDIFF(MINUTE, ls.ora_inizio, ls.ora_fine) / 60 as ore_svolte,
            COUNT(CASE WHEN p.ore_presenza > 0 THEN 1 END) as studenti_presenti
        FROM lezioni_svolte ls
        JOIN corsi_moduli cm ON ls.id_modulo = cm.id
        LEFT JOIN materie m ON cm.id_materia = m.id
        LEFT JOIN docenti d ON cm.id_docente = d.id
        LEFT JOIN presenze p ON ls.id = p.id_lezione
        WHERE cm.id_corso = ?
        GROUP BY ls.id, ls.data, ls.ora_inizio, ls.ora_fine, ls.argomenti, ls.note, m.nome, d.cognome, d.nome
        ORDER BY ls.data DESC, ls.ora_inizio DESC
        LIMIT 20
    ");
    $stmt->execute([$corso_id]);
    $lezioni_recenti = $stmt->fetchAll();
    
} catch (Exception $e) {
    $corso = null;
    $moduli = [];
    $lezioni_recenti = [];
    $ore_corso = null;
    error_log("Errore lezioni.php: " . $e->getMessage());
    echo "<!-- DEBUG ERRORE: " . $e->getMessage() . " -->";
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionale Agorà - Lezioni</title>
    <?php $localCss=__DIR__.'/assets/app.css'; $useLocalCss=file_exists($localCss)&&filesize($localCss)>10000; ?>
    <?php if ($useLocalCss): ?>
    <link rel="stylesheet" href="assets/app.css">
    <?php else: ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bgr: 0 0% 100%; --content: 240 10% 3.9%; --p: 240 5.9% 10%; --pc: 0 0% 98%; --s: 240 4.8% 95.9%; --sc: 240 5.9% 10%; --a: 240 3.7% 15.9%; --ac: 0 0% 98%; --n: 240 3.7% 15.9%; --nc: 0 0% 98%; --b1: 0 0% 100%; --b2: 240 5.9% 90%; --b3: 240 5% 85%; --in: 199 98% 48%; --inc: 0 0% 100%; --su: 142 71% 45%; --suc: 0 0% 100%; --wa: 43 96% 56%; --wac: 240 5.9% 10%; --er: 0 84% 60%; --erc: 0 0% 100%; }
        .dark { --bgr: 240 10% 3.9%; --content: 0 0% 98%; --p: 0 0% 98%; --pc: 240 5.9% 10%; --s: 240 3.7% 15.9%; --sc: 0 0% 98%; --a: 240 4.8% 95.9%; --ac: 240 5.9% 10%; --n: 240 3.7% 15.9%; --nc: 0 0% 98%; --b1: 240 10% 3.9%; --b2: 240 3.7% 20%; --b3: 240 5% 30%; --in: 199 98% 48%; --inc: 0 0% 100%; --su: 142 71% 45%; --suc: 0 0% 100%; --wa: 43 96% 56%; --wac: 240 5.9% 10%; --er: 0 84% 60%; --erc: 0 0% 100%; }
        body { background-color: hsl(var(--bgr)); color: hsl(var(--content)); }
        .bg-base-100 { background-color: hsl(var(--b1)); } .bg-base-200 { background-color: hsl(var(--b2)); } .bg-base-300 { background-color: hsl(var(--b3)); }
        .bg-primary { background-color: hsl(var(--p)); } .bg-success { background-color: hsl(var(--su)); } .bg-warning { background-color: hsl(var(--wa)); } .bg-error { background-color: hsl(var(--er)); } .bg-info { background-color: hsl(var(--in)); }
        .text-primary-content { color: hsl(var(--pc)); } .text-success-content { color: hsl(var(--suc)); } .text-warning-content { color: hsl(var(--wac)); } .text-error-content { color: hsl(var(--erc)); } .text-info-content { color: hsl(var(--inc)); } .text-content { color: hsl(var(--content)); }
        .border-base-300 { border-color: hsl(var(--b3)); } .hover\:bg-base-200:hover { background-color: hsl(var(--b2)); }
        .modal-content { border:4px solid hsl(var(--in)); } .dark .modal-content { border-color: hsl(var(--wa)); }
        
        .tab-button.active {
            color: hsl(var(--p));
            border-bottom-color: hsl(var(--p));
        }
        
        .tab-button:hover {
            color: hsl(var(--content));
        }
        
        /* Altezza fissa per le righe delle lezioni */
        .lezione-row {
            height: 60px;
        }
        
        .lezione-row td {
            height: 60px;
            vertical-align: middle;
        }
        
        .tab-content {
            min-height: 300px;
        }
        
        /* Stili per la lista studenti a due colonne */
        .lista-studenti-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            width: 100%;
        }
        
        .lista-studenti-header {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            width: 100%;
        }
        
        .lista-studenti-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            width: 100%;
            align-items: center;
            min-height: 60px;
        }
        
        .colonna-studente {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
        }
        
        .colonna-studente input[type="checkbox"] {
            flex-shrink: 0;
        }
        
        .colonna-studente label {
            flex: 1;
            margin: 0;
        }
        
        .colonna-studente input[type="number"] {
            width: 80px;
            flex-shrink: 0;
        }
        
        /* Assicura che il contenuto non si sovrapponga */
        .lista-studenti-row > * {
            overflow: hidden;
        }
    </style>
    <script>
        (function(){ var html=document.documentElement; var saved=localStorage.getItem('theme')||'light'; if(saved==='dark') html.classList.add('dark'); else html.classList.remove('dark'); })();
    </script>
</head>
<body>
    <header class="bg-base-100 border-b border-base-300 px-4 md:px-6 h-16 flex items-center gap-8">
        <div class="flex items-center gap-2 shrink-0"><i class="fas fa-graduation-cap text-2xl text-primary"></i><h1 class="text-xl font-bold">Gestionale Agorà</h1></div>
        <nav class="flex items-center gap-3 overflow-x-auto ml-10">
            <a href="index.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-home"></i> Dashboard</a>
            <a href="materie.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-book"></i> Materie</a>
            <a href="docenti.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-chalkboard-teacher"></i> Docenti</a>
            <a href="studenti.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-users"></i> Studenti</a>
            <a href="corsi.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-school"></i> Corsi</a>
            <a href="backup.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-database"></i> Backup</a>
        </nav>
        <div class="ml-auto flex items-center gap-3"><span id="clock" class="font-mono text-sm clock-text">--:--:--</span><span id="themeLabel" class="text-sm font-medium theme-label">Tema:</span><button id="themeToggle" class="p-2 rounded-full hover:bg-base-200"><i class="fas fa-moon text-lg"></i></button></div>
    </header>
    
    <main class="flex-1 p-6">
        <div class="flex items-center mb-4">
            <!-- Sezione sinistra -->
            <div class="flex-1">
                <h2 class="text-2xl font-bold">Gestione Lezioni</h2>
                <?php if ($corso): ?>
                <p class="text-sm text-content/80">Corso: <strong><?php echo htmlspecialchars($corso['titolo']); ?></strong></p>
                <p class="text-xs text-content/60">Periodo: <?php echo htmlspecialchars($corso['data_inizio']); ?> → <?php echo htmlspecialchars($corso['data_fine']); ?></p>
                <?php else: ?>
                <p class="text-sm text-content/80">Corso non trovato</p>
                <?php endif; ?>
            </div>
            
            <!-- Sezione centrale - Toggle moduli -->
            <div class="flex-1 flex justify-center">
                <?php if ($corso): ?>
                <div class="flex items-center gap-3 bg-base-200 rounded-lg p-2">
                    <span class="text-sm font-medium text-content/70">Moduli:</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="toggleModuli" class="sr-only peer">
                        <div class="w-11 h-6 bg-base-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        <span class="ml-3 text-sm font-medium text-content/70">
                            <span id="toggleModuliLabel">Visibili</span>
                        </span>
                    </label>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Sezione destra -->
            <div class="flex-1 flex justify-end gap-2">
                <a href="corsi.php" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold flex items-center gap-2"><i class="fas fa-arrow-left"></i> Torna ai Corsi</a>
                <button onclick="openLezioneModal()" class="bg-primary text-primary-content px-4 py-2 rounded-md text-sm font-semibold flex items-center gap-2"><i class="fas fa-plus"></i> Nuova Lezione</button>
            </div>
        </div>
        
        <?php if ($corso): ?>
        <!-- Riepilogo Moduli -->
        <div id="sezioneModuli" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
            <?php foreach ($moduli as $modulo): ?>
            <div class="bg-base-100 rounded-lg border border-base-300 p-4">
                <h3 class="font-semibold text-sm mb-2"><?php echo htmlspecialchars($modulo['materia']); ?></h3>
                <p class="text-xs text-content/60 mb-2">Docente: <?php echo htmlspecialchars($modulo['docente']); ?></p>
                <div class="flex justify-between items-center text-xs">
                    <span>Ore previste: <strong><?php echo (int)$modulo['ore_previste']; ?></strong></span>
                    <span>Lezioni: <strong><?php echo (int)$modulo['lezioni_svolte']; ?></strong></span>
                </div>
                <div class="mt-2">
                    <div class="w-full bg-error rounded-full h-2 relative overflow-hidden">
                        <?php 
                        $minuti_svolti = $modulo['minuti_svolti'] ?? 0;
                        $ore_svolte = $minuti_svolti / 60;
                        $ore_previste = $modulo['ore_previste'];
                        $percentuale_svolte = $ore_previste > 0 ? min(100, ($ore_svolte / $ore_previste) * 100) : 0;
                        $percentuale_rimanenti = 100 - $percentuale_svolte;
                        
                        // Debug: mostra i valori per verificare i calcoli
                        // echo "<!-- Debug modulo {$modulo['modulo_id']}: minuti_svolti={$minuti_svolti}, ore_svolte={$ore_svolte}, ore_previste={$ore_previste}, percentuale={$percentuale_svolte}% -->";
                        ?>
                        <div class="bg-success h-2 rounded-full absolute top-0 left-0" style="width: <?php echo $percentuale_svolte; ?>%"></div>
                    </div>
                    <p class="text-xs text-content/60 mt-1">
                        <?php echo number_format($ore_svolte, 0); ?> / <?php echo (int)$ore_previste; ?>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Registro delle lezioni -->
        <div class="bg-base-100 rounded-lg border border-base-300">
            <div class="p-4 border-b border-base-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Registro delle lezioni</h3>
                    <?php if ($corso && isset($ore_corso) && $ore_corso): ?>
                    <div class="flex items-center space-x-4">
                        <!-- Grafico a barre ore -->
                        <div class="flex items-center space-x-2">
                            <div class="text-xs text-content/70">Ore corso:</div>
                            <div id="grafico-ore-corso" class="flex items-center bg-base-200 rounded-full overflow-hidden" style="width: 120px; height: 20px;">
                                <?php 
                                $ore_svolte = $ore_corso['ore_svolte_totali'];
                                $ore_totali = $ore_corso['ore_totali_corso'];
                                $ore_rimanenti = max(0, $ore_totali - $ore_svolte);
                                $percentuale_svolte = $ore_totali > 0 ? ($ore_svolte / $ore_totali) * 100 : 0;
                                $percentuale_rimanenti = 100 - $percentuale_svolte;
                                ?>
                                <div class="bg-success h-full flex items-center justify-center text-xs font-medium text-success-content" 
                                     style="width: <?php echo $percentuale_svolte; ?>%">
                                    <?php if ($percentuale_svolte > 15): ?>
                                        <?php echo number_format($ore_svolte, 0); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="bg-error h-full flex items-center justify-center text-xs font-medium text-error-content" 
                                     style="width: <?php echo $percentuale_rimanenti; ?>%">
                                    <?php if ($percentuale_rimanenti > 15): ?>
                                        <?php echo number_format($ore_rimanenti, 0); ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div id="testo-ore-corso" class="text-xs text-content/70">
                                <?php echo number_format($ore_svolte, 0); ?>/<?php echo number_format($ore_totali, 0); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="p-4">
                <?php if (empty($lezioni_recenti)): ?>
                <p class="text-center text-content/60 py-8">Nessuna lezione registrata</p>
                <?php else: ?>
                <div class="overflow-x-auto">
                    <div class="max-h-64 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-base-200 sticky top-0 z-10">
                                <tr>
                                    <th class="px-3 py-2 text-left font-medium text-content/70 w-12">N.</th>
                                    <th class="px-3 py-2 text-left font-medium text-content/70 w-32">Data</th>
                                    <th class="px-3 py-2 text-left font-medium text-content/70">Modulo</th>
                                    <th class="px-3 py-2 text-center font-medium text-content/70 w-20">Ore</th>
                                    <th class="px-3 py-2 text-center font-medium text-content/70 w-24">Studenti</th>
                                    <th class="px-3 py-2 text-center font-medium text-content/70 w-10">X</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-base-300">
                            <?php foreach ($lezioni_recenti as $index => $lezione): ?>
                                <tr class="hover:bg-base-50 lezione-row <?php echo $index === 0 ? 'bg-success/5 border-l-4 border-success' : ''; ?>">
                                    <td class="px-3 py-3 text-center font-medium text-content/70">
                                        <?php echo $index + 1; ?>
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="font-medium"><?php echo date('d/m/Y', strtotime($lezione['data'])); ?></div>
                                        <div class="text-xs text-content/70">
                                            <?php echo date('H:i', strtotime($lezione['ora_inizio'])); ?> - 
                                            <?php echo date('H:i', strtotime($lezione['ora_fine'])); ?>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="font-medium"><?php echo htmlspecialchars($lezione['materia']); ?> - <?php echo htmlspecialchars($lezione['docente']); ?></div>
                                        <?php if (!empty($lezione['argomenti'])): ?>
                                            <div class="text-xs text-content/60 mt-1">
                                                <i class="fas fa-book mr-1"></i><?php echo htmlspecialchars($lezione['argomenti']); ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-info/10 text-info">
                                            <?php echo number_format($lezione['ore_svolte'], 0); ?>
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <button onclick="visualizzaStudenti(<?php echo $lezione['id']; ?>)" 
                                                class="inline-flex items-center px-3 py-1 rounded-md text-xs font-medium bg-success text-success-content hover:bg-success/80 transition-colors">
                                            <i class="fas fa-users mr-1"></i>
                                            Visualizza
                                            <span class="ml-1 bg-success-content/20 px-1 rounded text-xs">
                                                <?php echo $lezione['studenti_presenti']; ?>
                                            </span>
                                        </button>
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <button onclick="requestDeleteLezione(<?php echo $lezione['id']; ?>, this)" 
                                                class="inline-flex items-center justify-center w-7 h-7 rounded-md text-xs font-semibold bg-error/10 text-error hover:bg-error/20 transition-colors"
                                                title="Elimina lezione">
                                            ✕
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="bg-base-100 rounded-lg border border-base-300 p-8 text-center">
            <i class="fas fa-exclamation-triangle text-warning text-4xl mb-4"></i>
            <h3 class="text-lg font-semibold mb-2">Corso non trovato</h3>
            <p class="text-content/60 mb-4">Il corso richiesto non esiste o non è più disponibile.</p>
            <a href="corsi.php" class="bg-primary text-primary-content px-4 py-2 rounded-md text-sm font-semibold inline-flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Torna ai Corsi
            </a>
        </div>
        <?php endif; ?>
    </main>
    
    <footer class="bg-base-100 border-t border-base-300 px-4 md:px-6 py-4 text-center text-sm text-content/80"><p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?> - Versione <?php echo APP_VERSION; ?></p></footer>
    
    <script>
        // Funzione helper per formattare le date in formato europeo
        function formatDateEuropean(dateString) {
            if (!dateString) return '';
            return new Date(dateString).toLocaleDateString('it-IT');
        }
        
        const themeToggle=document.getElementById('themeToggle'); const html=document.documentElement; const icon=themeToggle.querySelector('i');
        const savedTheme=localStorage.getItem('theme')||'light'; icon.className=savedTheme==='dark'?'fas fa-sun text-lg':'fas fa-moon text-lg';
        themeToggle.addEventListener('click',()=>{ const isDark=html.classList.contains('dark'); if(isDark){ html.classList.remove('dark'); localStorage.setItem('theme','light'); icon.className='fas fa-moon text-lg'; } else { html.classList.add('dark'); localStorage.setItem('theme','dark'); icon.className='fas fa-sun text-lg'; }});
        function updateHeaderColors(){ const isDark = html.classList.contains('dark'); document.getElementById('themeLabel').style.color = isDark ? 'hsl(var(--b1))' : '#ffffff'; document.getElementById('clock').style.color = isDark ? 'hsl(var(--wa))' : '#1d4ed8'; }
        function tickClock(){ const el=document.getElementById('clock'); const now=new Date(); const hh=String(now.getHours()).padStart(2,'0'); const mm=String(now.getMinutes()).padStart(2,'0'); const ss=String(now.getSeconds()).padStart(2,'0'); el.textContent = `${hh}:${mm}:${ss}`; }
        updateHeaderColors(); tickClock(); setInterval(tickClock,1000); new MutationObserver(updateHeaderColors).observe(document.documentElement,{ attributes:true, attributeFilter:['class'] });

        // Modale generica messaggi
        let __appModalConfirmHandler = null;
        function showAppModal({ type='info', title='Avviso', message='', suggestion='', confirmText='OK', cancelText='', onConfirm=null }){
            const modal = document.getElementById('appModal');
            const titleEl = document.getElementById('appModalTitle');
            const msgEl = document.getElementById('appModalMessage');
            const sugEl = document.getElementById('appModalSuggestion');
            const okBtn = document.getElementById('appModalOk');
            const cancelBtn = document.getElementById('appModalCancel');
            const iconEl = document.getElementById('appModalIcon');
            const color = type==='error' ? 'er' : type==='warning' ? 'wa' : type==='success' ? 'su' : 'in';
            titleEl.textContent = title;
            titleEl.style.color = `hsl(var(--${color}))`;
            iconEl.className = type==='error' ? 'fas fa-circle-xmark text-error' : type==='warning' ? 'fas fa-triangle-exclamation text-warning' : type==='success' ? 'fas fa-circle-check text-success' : 'fas fa-circle-info text-info';
            msgEl.textContent = message;
            sugEl.textContent = suggestion || '';
            sugEl.classList.toggle('hidden', !suggestion);
            okBtn.textContent = confirmText || 'OK';
            cancelBtn.textContent = cancelText || 'Annulla';
            cancelBtn.classList.toggle('hidden', !cancelText);
            __appModalConfirmHandler = onConfirm || null;
            modal.classList.remove('hidden');
        }
        function closeAppModal(){ const modal = document.getElementById('appModal'); modal.classList.add('hidden'); __appModalConfirmHandler = null; }
        function handleAppModalOk(){ if(__appModalConfirmHandler){ const cb = __appModalConfirmHandler; __appModalConfirmHandler=null; closeAppModal(); cb(); } else { closeAppModal(); } }

        // Funzioni per la gestione lezioni
        let moduliCorso = [];
        let __lezioneToDelete = null;
        
        // Gestione toggle moduli
        document.addEventListener('DOMContentLoaded', function() {
            const toggleModuli = document.getElementById('toggleModuli');
            const toggleModuliLabel = document.getElementById('toggleModuliLabel');
            const sezioneModuli = document.getElementById('sezioneModuli');
            
            if (toggleModuli && toggleModuliLabel && sezioneModuli) {
                // Nascondi i moduli di default
                sezioneModuli.style.display = 'none';
                toggleModuliLabel.textContent = 'Nascosti';
                
                toggleModuli.addEventListener('change', function() {
                    if (this.checked) {
                        openModuliModal();
                        this.checked = false; // Reset del toggle
                        toggleModuliLabel.textContent = 'Nascosti';
                    }
                });
            }
        });
        
        // Funzione per aprire il modale dei moduli
        function openModuliModal() {
            const modal = document.getElementById('moduliModal');
            const modalContent = document.getElementById('moduliModalContent');
            
            if (modal && modalContent) {
                // Popola il contenuto del modale con card più piccole
                const sezioneModuli = document.getElementById('sezioneModuli');
                if (sezioneModuli) {
                    // Copia il contenuto e modifica le classi per card più piccole
                    let content = sezioneModuli.innerHTML;
                    // Sostituisci le classi per card più compatte
                    content = content.replace(/bg-base-100 rounded-lg border border-base-300 p-4/g, 'bg-base-100 rounded-lg border border-base-300 p-2');
                    content = content.replace(/font-semibold text-sm mb-2/g, 'font-semibold text-xs mb-1');
                    content = content.replace(/text-xs text-content\/60 mb-2/g, 'text-xs text-content/60 mb-1');
                    content = content.replace(/flex justify-between items-center text-xs/g, 'flex justify-between items-center text-xs');
                    content = content.replace(/mt-2/g, 'mt-1');
                    content = content.replace(/h-2/g, 'h-1.5');
                    content = content.replace(/text-xs text-content\/60 mt-1/g, 'text-xs text-content/60 mt-0.5');
                    modalContent.innerHTML = content;
                }
                modal.classList.remove('hidden');
            }
        }
        
        // Funzione per chiudere il modale dei moduli
        function closeModuliModal() {
            const modal = document.getElementById('moduliModal');
            if (modal) {
                modal.classList.add('hidden');
            }
        }
        
        // Funzione per aggiornare il grafico delle ore
        async function aggiornaGraficoOre() {
            try {
                const corsoId = new URLSearchParams(window.location.search).get('corso_id');
                if (!corsoId) return;
                
                const response = await fetch(`api/get_ore_corso.php?corso_id=${corsoId}`);
                const result = await response.json();
                
                if (result.success) {
                    const { ore_totali_corso, ore_svolte_totali } = result.data;
                    const ore_rimanenti = Math.max(0, ore_totali_corso - ore_svolte_totali);
                    const percentuale_svolte = ore_totali_corso > 0 ? (ore_svolte_totali / ore_totali_corso) * 100 : 0;
                    const percentuale_rimanenti = 100 - percentuale_svolte;
                    
                    // Aggiorna il grafico
                    const grafico = document.getElementById('grafico-ore-corso');
                    if (grafico) {
                        grafico.innerHTML = `
                            <div class="bg-success h-full flex items-center justify-center text-xs font-medium text-success-content" 
                                 style="width: ${percentuale_svolte}%">
                                ${percentuale_svolte > 15 ? Math.round(ore_svolte_totali) : ''}
                            </div>
                            <div class="bg-error h-full flex items-center justify-center text-xs font-medium text-error-content" 
                                 style="width: ${percentuale_rimanenti}%">
                                ${percentuale_rimanenti > 15 ? Math.round(ore_rimanenti) : ''}
                            </div>
                        `;
                    }
                    
                    // Aggiorna il testo
                    const testo = document.getElementById('testo-ore-corso');
                    if (testo) {
                        testo.textContent = `${Math.round(ore_svolte_totali)}/${Math.round(ore_totali_corso)}`;
                    }
                }
            } catch (error) {
                console.error('Errore aggiornamento grafico:', error);
            }
        }
        
        async function loadModuliCorso() {
            try {
                console.log('Caricamento moduli per corso:', <?php echo $corso_id; ?>);
                const response = await fetch(`api/list_moduli_corso.php?id_corso=<?php echo $corso_id; ?>`);
                console.log('Response status:', response.status);
                const data = await response.json();
                console.log('Dati ricevuti:', data);
                
                if (data.success) {
                    moduliCorso = data.data;
                    console.log('Moduli caricati:', moduliCorso);
                    populateModuloSelect();
                } else {
                    console.error('Errore API:', data.message);
                    showAppModal({ type:'error', title:'Errore', message:'Impossibile caricare i moduli: ' + data.message, confirmText:'OK' });
                }
            } catch (error) {
                console.error('Errore caricamento moduli:', error);
                showAppModal({ type:'error', title:'Errore', message:'Errore di connessione nel caricamento moduli', confirmText:'OK' });
            }
        }

        // Avvia flusso di eliminazione con doppia conferma
       function requestDeleteLezione(lezioneId, btn){
            __lezioneToDelete = lezioneId;
            // Memorizza la riga per rimozione senza refresh
            const tr = btn.closest('tr');
            btn.dataset.trIndex = '1';
            tr.dataset.toDelete = '1';
            showAppModal({
                type:'warning',
                title:'Eliminare la lezione?',
                message:'Sei sicuro di voler eliminare questa lezione? L\'operazione non è reversibile.',
                suggestion:'Potrai confermare definitivamente nel passaggio successivo.',
                confirmText:'Continua',
                cancelText:'Annulla',
                onConfirm: openDeleteLessonModal
            });
        }

        function openDeleteLessonModal(){
            const modal = document.getElementById('deleteLessonModal');
            const checkbox = document.getElementById('deleteConfirmCheckbox');
            const btn = document.getElementById('deleteConfirmBtn');
            const cancel = document.getElementById('deleteCancelBtn');
            checkbox.checked = false;
            btn.disabled = true;
            btn.classList.add('opacity-50','pointer-events-none');
            checkbox.onchange = function(){
                const enabled = checkbox.checked;
                btn.disabled = !enabled;
                btn.classList.toggle('opacity-50', !enabled);
                btn.classList.toggle('pointer-events-none', !enabled);
            };
            cancel.onclick = function(){ modal.classList.add('hidden'); }
            btn.onclick = async function(){
                btn.disabled = true;
                try {
                    const resp = await fetch('api/delete_lezione.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ lezione_id: __lezioneToDelete })
                    });
                    const data = await resp.json();
                    if (!data.success){
                        showAppModal({ type:'error', title:'Errore eliminazione', message:data.message||'Impossibile eliminare la lezione.' });
                    } else {
                        showAppModal({ type:'success', title:'Eliminata', message:'Lezione eliminata con successo.' });
                        // Rimuove la riga senza refresh
                        const rows = document.querySelectorAll('tbody.divide-y > tr');
                        rows.forEach(r=>{ if(r.dataset.toDelete==='1'){ r.remove(); } });
                        // Aggiorna il grafico delle ore
                        await aggiornaGraficoOre();
                    }
                } catch(err){
                    showAppModal({ type:'error', title:'Errore', message:String(err) });
                } finally {
                    modal.classList.add('hidden');
                }
            };
            modal.classList.remove('hidden');
        }
        
        function populateModuloSelect() {
            const select = document.getElementById('lezione_modulo');
            console.log('Popolamento select moduli, elementi trovati:', moduliCorso.length);
            
            if (!select) {
                console.error('Elemento lezione_modulo non trovato!');
                return;
            }
            
            select.innerHTML = '<option value="">Seleziona modulo</option>';
            
            if (moduliCorso.length === 0) {
                select.innerHTML = '<option value="">Nessun modulo disponibile</option>';
                console.warn('Nessun modulo disponibile per questo corso');
                return;
            }
            
            moduliCorso.forEach(modulo => {
                console.log('Aggiungendo modulo:', modulo);
                const option = document.createElement('option');
                option.value = modulo.id;
                option.textContent = `${modulo.materia} - ${modulo.docente}`;
                select.appendChild(option);
            });
            
            console.log('Select popolato con', select.options.length, 'opzioni');
        }
        
        function openLezioneModal() {
            const modal = document.getElementById('modalLezione');
            const form = document.getElementById('lezioneForm');
            form.reset();
            document.getElementById('lezioneId').value = '';
            document.getElementById('modalLezioneTitle').textContent = 'Nuova Lezione';
            
            // Reset del campo note al valore di default
            document.getElementById('lezione_note').value = 'Nessuna';
            
            // Disabilita il tab presenze all'apertura
            const tabPresenze = document.getElementById('tab-presenze');
            tabPresenze.classList.add('opacity-50', 'pointer-events-none');
            tabPresenze.disabled = true;
            
            // Torna al tab didattica
            switchTab('didattica');
            
            modal.classList.remove('hidden');
            
            // Validazione iniziale dopo che il modale è visibile
            setTimeout(() => {
                validaCampiTab1();
            }, 100);
        }
        
        function closeLezioneModal() {
            document.getElementById('modalLezione').classList.add('hidden');
        }
        
        async function saveLezione(event) {
            console.log('[SAVE] Click su Salva Lezione');
            event && event.preventDefault && event.preventDefault();
            // Raccogli dati form e presenze
            const formData = {
                id_modulo: document.getElementById('lezione_modulo').value,
                data: document.getElementById('lezione_data').value,
                ora_inizio: document.getElementById('lezione_ora_inizio').value,
                ora_fine: document.getElementById('lezione_ora_fine').value,
                argomenti: document.getElementById('lezione_argomenti').value,
                note: document.getElementById('lezione_note').value,
                durata: document.getElementById('lezione_durata').value
            };
            console.log('[SAVE] Dati didattica:', formData);
            if (!formData.id_modulo || !formData.data || !formData.ora_inizio || !formData.ora_fine) {
                showAppModal({ type:'warning', title:'Dati mancanti', message:'Compila tutti i campi obbligatori.', confirmText:'OK' });
                return;
            }
            
            // Controllo ore previste del modulo
            const modulo = moduliCorso.find(m => m.id == formData.id_modulo);
            if (modulo) {
                const minutiSvolti = modulo.minuti_svolti || 0;
                const oreSvolte = minutiSvolti / 60;
                const orePreviste = parseFloat(modulo.ore_previste) || 0;
                const durataLezione = parseFloat(formData.durata) || 0;
                
                if (oreSvolte + durataLezione > orePreviste) {
                    const oreRimanenti = Math.max(0, orePreviste - oreSvolte);
                    showAppModal({ 
                        type:'error', 
                        title:'Ore previste superate', 
                        message:`Non puoi aggiungere ${durataLezione} ore a questo modulo. Ore già svolte: ${Math.round(oreSvolte)}, ore previste: ${Math.round(orePreviste)}, ore rimanenti: ${Math.round(oreRimanenti)}.`,
                        confirmText:'OK' 
                    });
                    return;
                }
            }
            
            // Se non ci sono studenti caricati, caricali prima
            if (studentiCorso.length === 0) {
                console.log('[SAVE] Nessuno studente caricato. Carico studenti...');
                await loadStudentiCorso();
                // Imposta i valori delle ore per tutti gli studenti
                setTimeout(() => {
                    console.log('[SAVE] Imposto ore studenti a durata');
                    setOreStudenti();
                }, 100);
            }
            
            const presenze = collectPresenze();
            console.log('[SAVE] Presenze raccolte:', presenze);
            checkDateConflict(formData, presenze);
        }

        // Verifica conflitti di data prima di mostrare il riepilogo
        async function checkDateConflict(formData, presenze) {
            try {
                console.log('[CONFLICT] Verifico conflitti per data:', formData.data);
                const response = await fetch('api/check_lezioni_conflict.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        corso_id: <?php echo $corso['id']; ?>,
                        data: formData.data
                    })
                });
                
                const result = await response.json();
                console.log('[CONFLICT] Risposta verifica:', result);
                
                if (result.success && !result.has_conflict) {
                    // Nessun conflitto, procedi con il riepilogo
                    openSummaryModal(formData, presenze);
                } else if (result.has_conflict) {
                    // Conflitto trovato, mostra modale di conflitto
                    openConflictModal(formData, presenze, result.lezioni_esistenti);
                } else {
                    showAppModal({
                        type: 'error',
                        title: 'Errore',
                        message: result.message || 'Errore durante la verifica dei conflitti',
                        confirmText: 'OK'
                    });
                }
            } catch (error) {
                console.error('[CONFLICT] Errore verifica conflitti:', error);
                showAppModal({
                    type: 'error',
                    title: 'Errore',
                    message: 'Errore di connessione durante la verifica',
                    confirmText: 'OK'
                });
            }
        }

        // Mostra modale di conflitto con opzione di eliminazione
        function openConflictModal(formData, presenze, lezioniEsistenti) {
            console.log('[CONFLICT] Apro modale conflitto con lezioni:', lezioniEsistenti);
            
            let conflictHtml = `
                <div class="space-y-3">
                    <div class="bg-warning/10 border border-warning/30 rounded-lg p-3">
                        <p class="font-medium text-warning">⚠️ Attenzione: Conflitto di Data</p>
                        <p class="text-sm text-content/80 mt-1">
                            Esiste già una lezione per questo corso nella data selezionata (${formatDateEuropean(formData.data)}).
                            In un solo giorno è possibile svolgere un solo modulo per singolo corso.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-2">Lezione esistente:</h4>
                        <div class="bg-base-200 rounded-lg p-3">
            `;
            
            lezioniEsistenti.forEach(lezione => {
                conflictHtml += `
                    <div class="flex justify-between items-center py-2 border-b border-base-300 last:border-b-0">
                        <div>
                            <div class="font-medium">${lezione.materia}</div>
                            <div class="text-sm text-content/70">Docente: ${lezione.docente_cognome} ${lezione.docente_nome}</div>
                            <div class="text-sm text-content/70">Orario: ${lezione.ora_inizio} - ${lezione.ora_fine}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-medium">ID: ${lezione.id}</div>
                        </div>
                    </div>
                `;
            });
            
            conflictHtml += `
                        </div>
                    </div>
                    <div class="bg-info/10 border border-info/30 rounded-lg p-3">
                        <p class="text-sm text-content/80">
                            <strong>Opzioni disponibili:</strong><br>
                            • <strong>Annulla:</strong> Modifica la data della nuova lezione<br>
                            • <strong>Elimina e Procedi:</strong> Elimina la lezione esistente e salva la nuova
                        </p>
                    </div>
                </div>
            `;
            
            document.getElementById('conflictContent').innerHTML = conflictHtml;
            document.getElementById('conflictModal').classList.remove('hidden');
            
            // Gestione pulsanti
            document.getElementById('conflictCancel').onclick = function() {
                document.getElementById('conflictModal').classList.add('hidden');
            };
            
            document.getElementById('conflictDelete').onclick = async function() {
                console.log('[CONFLICT] Elimino lezione esistente e procedo');
                try {
                    // Elimina tutte le lezioni esistenti per quella data
                    for (const lezione of lezioniEsistenti) {
                        const deleteResponse = await fetch('api/delete_lezione.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ lezione_id: lezione.id })
                        });
                        
                        const deleteResult = await deleteResponse.json();
                        if (!deleteResult.success) {
                            throw new Error(deleteResult.message);
                        }
                    }
                    
                    // Chiudi modale conflitto e procedi con il salvataggio
                    document.getElementById('conflictModal').classList.add('hidden');
                    // Aggiorna il grafico delle ore dopo l'eliminazione
                    await aggiornaGraficoOre();
                    openSummaryModal(formData, presenze);
                    
                } catch (error) {
                    console.error('[CONFLICT] Errore eliminazione:', error);
                    showAppModal({
                        type: 'error',
                        title: 'Errore',
                        message: 'Errore durante l\'eliminazione della lezione esistente: ' + error.message,
                        confirmText: 'OK'
                    });
                }
            };
        }

        // Mostra riepilogo dati e poi conferma finale con checkbox
        function openSummaryModal(formData, presenze){
            console.log('[SUMMARY] Apro modale riepilogo');
            const riepilogo = buildSummaryHtml(formData, presenze);
            const modal = document.getElementById('summaryModal');
            console.log('[SUMMARY] Modal trovato:', modal);
            document.getElementById('summaryContent').innerHTML = riepilogo;
            modal.classList.remove('hidden');
            // Forza la visibilità
            modal.style.display = 'flex';
            modal.style.visibility = 'visible';
            modal.style.opacity = '1';
            console.log('[SUMMARY] Modal classes dopo remove hidden:', modal.className);
            console.log('[SUMMARY] Modal style display:', modal.style.display);
            console.log('[SUMMARY] Modal offsetParent:', modal.offsetParent);
            document.getElementById('summaryContinue').onclick = function(){
                console.log('[SUMMARY] Conferma riepilogo -> apro conferma finale');
                modal.classList.add('hidden');
                openFinalConfirmModal(async ()=>{
                    await doSaveLezione(formData, presenze);
                });
            };
            document.getElementById('summaryCancel').onclick = function(){ 
                console.log('[SUMMARY] Annulla - chiudo modale');
                modal.classList.add('hidden');
                modal.style.display = 'none';
            };
        }

        function buildSummaryHtml(formData, presenze){
            const moduloText = (function(){
                const opt = document.querySelector('#lezione_modulo option:checked');
                return opt ? opt.textContent : '';
            })();
            let studentiHtml = '';
            if (presenze.length>0){
                studentiHtml += '<div class="max-h-56 overflow-y-auto border border-base-300 rounded-md">';
                studentiHtml += '<table class="w-full text-sm"><thead class="bg-base-200"><tr><th class="px-3 py-2 text-left">Studente</th><th class="px-3 py-2 text-center w-24">Stato</th><th class="px-3 py-2 text-center w-20">Ore</th></tr></thead><tbody>';
                        presenze.forEach(p=>{
                            const nome = `${p.cognome} ${p.nome}`;
                            const stato = p.stato;
                            const ore = parseFloat(p.ore_presenza) || 0;
                            studentiHtml += `<tr class="border-t border-base-300"><td class="px-3 py-2">${nome}</td><td class="px-3 py-2 text-center">${stato}</td><td class="px-3 py-2 text-center">${ore}</td></tr>`;
                        });
                studentiHtml += '</tbody></table></div>';
            } else {
                studentiHtml = '<p class="text-sm text-content/70">Nessuna presenza selezionata.</p>';
            }
            return `
                <div class="space-y-3">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div><div class="text-content/70">Modulo</div><div class="font-medium">${moduloText}</div></div>
                        <div><div class="text-content/70">Data</div><div class="font-medium">${formatDateEuropean(formData.data)}</div></div>
                        <div><div class="text-content/70">Orario</div><div class="font-medium">${formData.ora_inizio} - ${formData.ora_fine} (${formData.durata}h)</div></div>
                        <div><div class="text-content/70">Note</div><div class="font-medium">${formData.note || 'Nessuna'}</div></div>
                    </div>
                    <div>
                        <div class="font-semibold mb-2">Presenze studenti</div>
                        ${studentiHtml}
                    </div>
                </div>`;
        }

        function openFinalConfirmModal(onConfirm){
            console.log('[FINAL] Apro modale conferma finale');
            const modal = document.getElementById('finalConfirmModal');
            const checkbox = document.getElementById('finalConfirmCheckbox');
            const btn = document.getElementById('finalConfirmBtn');
            checkbox.checked = false;
            btn.disabled = true;
            btn.classList.add('opacity-50','pointer-events-none');
            checkbox.onchange = function(){
                const enabled = checkbox.checked;
                btn.disabled = !enabled;
                btn.classList.toggle('opacity-50', !enabled);
                btn.classList.toggle('pointer-events-none', !enabled);
            };
            document.getElementById('finalCancelBtn').onclick = function(){ 
                console.log('[FINAL] Annulla - chiudo modale');
                modal.classList.add('hidden');
                modal.style.display = 'none';
            };
            btn.onclick = async function(){ console.log('[FINAL] Confermato, salvo...'); modal.classList.add('hidden'); await onConfirm(); };
            modal.classList.remove('hidden');
        }

        async function doSaveLezione(formData, presenze){
            console.log('[SAVE API] Invio create_lezione', formData);
            try {
                const response = await fetch('api/create_lezione.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });
                console.log('[SAVE API] Response status:', response.status);
                const data = await response.json();
                console.log('[SAVE API] Risposta create_lezione:', data);
                if (data.success) {
                    const lezioneId = data.data.id;
                    console.log('[SAVE API] Lezione creata con ID:', lezioneId);
                    if (presenze.length > 0) {
                        console.log('[SAVE API] Invio save_presenze', {lezioneId, presenze});
                        await savePresenze(lezioneId, presenze);
                    } else {
                        console.log('[SAVE API] Nessuna presenza da salvare');
                    }
                    showAppModal({ type:'success', title:'Lezione creata', message:'La lezione è stata registrata con successo.', confirmText:'OK' });
                    closeLezioneModal();
                    // Aggiorna il grafico delle ore
                    await aggiornaGraficoOre();
                    location.reload();
                } else {
                    console.error('[SAVE API] Errore creazione lezione:', data.message);
                    showAppModal({ type:'error', title:'Errore creazione lezione', message:data.message || 'Impossibile creare la lezione.', confirmText:'OK' });
                }
            } catch (error) {
                console.error('[SAVE API] Errore', error);
                showAppModal({ type:'error', title:'Errore', message:'Errore di connessione.', confirmText:'OK' });
            }
        }
        
        // Raccoglie i dati delle presenze dal form
        function collectPresenze() {
            const presenze = [];
            
            studentiCorso.forEach(studente => {
                const checkbox = document.getElementById(`studente_${studente.id}`);
                const oreInput = document.getElementById(`ore_${studente.id}`);
                
                if (checkbox) {
                    const stato = checkbox.checked ? 'Presente' : 'Assente';
                    const orePresenza = parseFloat(oreInput?.value) || 0;
                    
                    presenze.push({
                        id_studente: studente.id,
                        stato: stato,
                        ore_presenza: orePresenza,
                        note: ''
                    });
                }
            });
            
            return presenze;
        }
        
        // Salva le presenze
        async function savePresenze(lezioneId, presenze) {
            try {
                console.log('[SAVE PRESENZE] Invio dati:', {lezioneId, presenze});
                const response = await fetch('api/save_presenze.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        lezione_id: lezioneId,
                        presenze: presenze
                    })
                });
                
                console.log('[SAVE PRESENZE] Response status:', response.status);
                const data = await response.json();
                console.log('[SAVE PRESENZE] Risposta:', data);
                if (!data.success) {
                    console.error('[SAVE PRESENZE] Errore salvataggio presenze:', data.message);
                } else {
                    console.log('[SAVE PRESENZE] Presenze salvate con successo');
                }
            } catch (error) {
                console.error('[SAVE PRESENZE] Errore salvataggio presenze:', error);
            }
        }
        
        function editLezione(id){ showAppModal({ type:'info', title:'Modifica Lezione', message:'Funzionalità in sviluppo', suggestion:'La modifica delle lezioni sarà disponibile prossimamente.', confirmText:'OK' }); }
        function managePresenze(id){ showAppModal({ type:'info', title:'Gestisci Presenze', message:'Funzionalità in sviluppo', suggestion:'La gestione delle presenze sarà disponibile prossimamente.', confirmText:'OK' }); }
        function deleteLezione(id){ showAppModal({ type:'warning', title:'Conferma eliminazione', message:'Eliminare la lezione selezionata?', cancelText:'Annulla', confirmText:'Elimina', onConfirm: ()=>{ showAppModal({ type:'info', title:'Funzionalità in sviluppo', message:'L\'eliminazione delle lezioni sarà disponibile prossimamente.', confirmText:'OK' }); } }); }
        
        // Visualizza studenti presenti alla lezione
        async function visualizzaStudenti(lezioneId) {
            console.log('[DETTAGLI] Apertura modale per lezione ID:', lezioneId);
            try {
                // Carica informazioni lezione e presenze
                console.log('[DETTAGLI] Caricamento dati...');
                const [lezioneResponse, presenzeResponse] = await Promise.all([
                    fetch(`api/get_lezione.php?id=${lezioneId}`),
                    fetch(`api/get_presenze_lezione.php?id_lezione=${lezioneId}`)
                ]);
                
                console.log('[DETTAGLI] Response status lezione:', lezioneResponse.status);
                console.log('[DETTAGLI] Response status presenze:', presenzeResponse.status);
                
                const lezioneData = await lezioneResponse.json();
                const presenzeData = await presenzeResponse.json();
                
                console.log('[DETTAGLI] Dati lezione:', lezioneData);
                console.log('[DETTAGLI] Dati presenze:', presenzeData);
                
                if (lezioneData.success && presenzeData.success) {
                    const lezione = lezioneData.data;
                    const presenze = presenzeData.data;
                    
                    // Popola informazioni lezione
                    document.getElementById('dettagliLezioneInfo').innerHTML = `
                        <div class="bg-base-200 rounded-lg p-3">
                            <div class="flex flex-wrap items-center gap-6 text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-content/70">Data:</span>
                                    <span class="text-base">${formatDateEuropean(lezione.data)}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-content/70">Durata:</span>
                                    <span class="text-base">${Math.round(lezione.ore_svolte)}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-content/70">Modulo:</span>
                                    <span class="text-base">${lezione.materia} - ${lezione.docente}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-content/70">Note:</span>
                                    <span class="text-base">${lezione.note || 'Nessuna'}</span>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    // Popola lista presenze
                    let presenzeHtml = '';
                    if (presenze.length > 0) {
                        // Calcola statistiche
                        const presenti = presenze.filter(p => p.stato === 'Presente').length;
                        const assenti = presenze.length - presenti;
                        const oreTotali = presenze.reduce((sum, p) => sum + (parseFloat(p.ore_presenza) || 0), 0);
                        const durataLezione = Math.round(lezione.ore_svolte || 0);
                        
                        presenzeHtml = `
                            <div class="bg-base-200 rounded-lg p-3 mb-4">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-semibold">Presenze Studenti</h4>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <tbody>
                        `;
                        
                        // Raggruppa gli studenti in gruppi di 5 per riga
                        for (let i = 0; i < presenze.length; i += 5) {
                            presenzeHtml += `<tr class="border-b border-base-300">`;
                            
                            for (let j = 0; j < 5; j++) {
                                const index = i + j;
                                if (index < presenze.length) {
                                    const studente = presenze[index];
                                    const ore = parseFloat(studente.ore_presenza) || 0;
                                    const isPresente = ore > 0;
                                    let badgeColorClass = '';
                                    if (ore === 0) {
                                        badgeColorClass = 'bg-error text-error-content';
                                    } else if (durataLezione > 0 && ore === durataLezione) {
                                        badgeColorClass = 'bg-success text-success-content';
                                    } else if (durataLezione > 0 && ore < durataLezione) {
                                        badgeColorClass = 'bg-info text-info-content';
                                    } else {
                                        badgeColorClass = 'bg-info text-info-content';
                                    }
                                    
                                    presenzeHtml += `
                                        <td class="px-2 py-2 text-center border-r border-base-300 last:border-r-0 ${isPresente ? 'bg-success/5' : 'bg-error/5'}">
                                            <div class="flex items-center justify-center gap-1">
                                                <span class="font-medium text-xs">${studente.cognome} ${studente.nome}</span>
                                                <span class="inline-flex items-center justify-center w-6 h-5 rounded font-bold text-xs ${badgeColorClass}">
                                                    ${ore}
                                                </span>
                                            </div>
                                        </td>
                                    `;
                                } else {
                                    // Cella vuota se non c'è il quinto studente
                                    presenzeHtml += `<td class="px-2 py-2 text-center border-r border-base-300 last:border-r-0"></td>`;
                                }
                            }
                            
                            presenzeHtml += `</tr>`;
                        }
                        
                        presenzeHtml += `
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        `;
                    } else {
                        presenzeHtml = '<p class="text-center text-content/70 py-8">Nessuna presenza registrata</p>';
                    }
                    
                    document.getElementById('dettagliPresenzeList').innerHTML = presenzeHtml;
                    
                    // Mostra modale
                    document.getElementById('dettagliPresenzeModal').classList.remove('hidden');
                } else {
                    showAppModal({
                        type: 'error',
                        title: 'Errore',
                        message: 'Impossibile caricare i dettagli della lezione',
                        confirmText: 'OK'
                    });
                }
            } catch (error) {
                console.error('Errore caricamento dettagli:', error);
                showAppModal({
                    type: 'error',
                    title: 'Errore',
                    message: 'Errore di connessione',
                    confirmText: 'OK'
                });
            }
        }
        
        // Chiudi modale dettagli presenze
        function closeDettagliPresenzeModal() {
            document.getElementById('dettagliPresenzeModal').classList.add('hidden');
        }
        
        // Gestione tab
        function switchTab(tabName) {
            // Nascondi tutti i contenuti dei tab
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Rimuovi classe active da tutti i tab
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active', 'border-primary');
                button.classList.add('border-transparent', 'text-content/70');
            });
            
            // Nascondi tutti i pulsanti
            document.getElementById('pulsanti-didattica').classList.add('hidden');
            
            // Mostra il contenuto del tab selezionato
            document.getElementById(`tab-content-${tabName}`).classList.remove('hidden');
            
            // Attiva il tab selezionato
            const activeTab = document.getElementById(`tab-${tabName}`);
            activeTab.classList.add('active', 'border-primary');
            activeTab.classList.remove('border-transparent', 'text-content/70');
            
            // Mostra i pulsanti appropriati
            if (tabName === 'didattica') {
                document.getElementById('pulsanti-didattica').classList.remove('hidden');
                updateSaveButtonState();
            } else if (tabName === 'presenze') {
                // Controlla se la durata supera le ore rimanenti
                if (!checkDurataOreRimanenti(true)) {
                    // Se il controllo fallisce, torna al tab didattica
                    switchTab('didattica');
                    return;
                }
                
                loadStudentiCorso();
                // Imposta i valori delle ore per tutti gli studenti
                setTimeout(() => {
                    setOreStudenti();
                    updateSaveButtonState();
                }, 100);
            }
        }
        
        // Variabili globali
        let oreLezione = 0;
        let studentiCorso = [];
        
        
        // Carica studenti del corso
        async function loadStudentiCorso() {
            try {
                console.log('Caricamento studenti per corso:', <?php echo $corso_id; ?>);
                const response = await fetch(`api/list_studenti_corso.php?id_corso=<?php echo $corso_id; ?>`);
                const data = await response.json();
                
                console.log('Risposta API studenti:', data);
                
                const container = document.getElementById('lista-studenti');
                console.log('Container trovato:', container);
                
                if (data.success && data.data && data.data.length > 0) {
                    console.log('Studenti trovati:', data.data.length);
                    studentiCorso = data.data;
                    container.innerHTML = '';
                    
                    // Aggiungi intestazione
                    const headerRow = document.createElement('div');
                    headerRow.className = 'lista-studenti-header px-4 py-2 bg-base-200 border-b border-base-300 font-medium text-sm';
                    headerRow.innerHTML = `
                        <div class="colonna-studente">Studente</div>
                        <div class="colonna-studente">Studente</div>
                    `;
                    container.appendChild(headerRow);
                    
                    // Assicurati che oreLezione sia aggiornato
                    const durataInput = document.getElementById('lezione_durata');
                    if (durataInput && durataInput.value) {
                        oreLezione = parseFloat(durataInput.value);
                    }
                    
                    // Crea righe con due colonne affiancate
                    for (let i = 0; i < data.data.length; i += 2) {
                        const studentRow = document.createElement('div');
                        studentRow.className = 'lista-studenti-row px-4 py-3 border-b border-base-300 last:border-b-0 hover:bg-base-100';
                        
                        // Studente di sinistra
                        const studenteSx = data.data[i];
                        const studenteDx = data.data[i + 1];
                        
                        let rowContent = `
                            <!-- Colonna sinistra -->
                            <div class="colonna-studente">
                                <input type="checkbox" 
                                       id="studente_${studenteSx.id}" 
                                       class="w-4 h-4 text-primary bg-base-100 border-base-300 rounded focus:ring-primary focus:ring-2" 
                                       checked 
                                       onchange="togglePresenza(${studenteSx.id})">
                                <label for="studente_${studenteSx.id}" class="text-sm cursor-pointer flex-1">
                                    <div class="font-medium">${studenteSx.cognome} ${studenteSx.nome}</div>
                                    <div class="text-xs text-content/70">${studenteSx.email || ''}</div>
                                </label>
                                <input type="number" 
                                       id="ore_${studenteSx.id}" 
                                       step="1" 
                                       value="0" 
                                       class="w-20 bg-base-100 border border-base-300 rounded px-2 py-1 text-xs text-center [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                       onchange="validaOre(${studenteSx.id})"
                                       onkeydown="handleOreInput(${studenteSx.id}, event)"
                                       onfocus="this.select()">
                                <span class="text-xs text-content/70">ore</span>
                            </div>
                        `;
                        
                        // Studente di destra (se esiste)
                        if (studenteDx) {
                            rowContent += `
                                <!-- Colonna destra -->
                                <div class="colonna-studente">
                                    <input type="checkbox" 
                                           id="studente_${studenteDx.id}" 
                                           class="w-4 h-4 text-primary bg-base-100 border-base-300 rounded focus:ring-primary focus:ring-2" 
                                           checked 
                                           onchange="togglePresenza(${studenteDx.id})">
                                    <label for="studente_${studenteDx.id}" class="text-sm cursor-pointer flex-1">
                                        <div class="font-medium">${studenteDx.cognome} ${studenteDx.nome}</div>
                                        <div class="text-xs text-content/70">${studenteDx.email || ''}</div>
                                    </label>
                                    <input type="number" 
                                           id="ore_${studenteDx.id}" 
                                           step="1" 
                                           value="0" 
                                           class="w-20 bg-base-100 border border-base-300 rounded px-2 py-1 text-xs text-center [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                           onchange="validaOre(${studenteDx.id})"
                                           onkeydown="handleOreInput(${studenteDx.id}, event)"
                                           onfocus="this.select()">
                                    <span class="text-xs text-content/70">ore</span>
                                </div>
                            `;
                        } else {
                            // Spazio vuoto se non c'è il secondo studente
                            rowContent += `
                                <div class="colonna-studente">
                                    <!-- Spazio vuoto -->
                                </div>
                            `;
                        }
                        
                        studentRow.innerHTML = rowContent;
                        container.appendChild(studentRow);
                        console.log(`Riga studenti ${i + 1}-${i + 2} aggiunta al DOM`);
                    }
                    console.log('Tutte le righe studenti create');
                } else {
                    console.log('Nessuno studente trovato o errore API');
                    container.innerHTML = '<p class="p-4 text-center text-content/70">Nessuno studente iscritto al corso</p>';
                }
            } catch (error) {
                console.error('Errore caricamento studenti:', error);
                document.getElementById('lista-studenti').innerHTML = '<p class="p-4 text-center text-error">Errore nel caricamento degli studenti</p>';
            }
        }
        
        // Imposta le ore per tutti gli studenti
        function setOreStudenti() {
            // Ottieni la durata dal campo "Durata (ore)" del tab didattica
            const durataInput = document.getElementById('lezione_durata');
            if (durataInput && durataInput.value) {
                oreLezione = parseFloat(durataInput.value);
                
                // Imposta le ore per tutti gli studenti
                studentiCorso.forEach(studente => {
                    const checkbox = document.getElementById(`studente_${studente.id}`);
                    const oreInput = document.getElementById(`ore_${studente.id}`);
                    
                    if (checkbox && oreInput) {
                        // Tutti i checkbox spuntati di default
                        checkbox.checked = true;
                        // Tutte le ore impostate alla durata della lezione
                        oreInput.value = oreLezione;
                        oreInput.disabled = false;
                    }
                });
                updateSaveButtonState();
            }
        }
        
        // Toggle presenza studente
        function togglePresenza(studenteId) {
            const checkbox = document.getElementById(`studente_${studenteId}`);
            const oreInput = document.getElementById(`ore_${studenteId}`);
            
            if (checkbox.checked) {
                oreInput.value = oreLezione;
                oreInput.disabled = false;
            } else {
                oreInput.value = 0;
                oreInput.disabled = true;
            }
            updateSaveButtonState();
        }
        
        // Deseleziona tutti gli studenti
        function deselezionaTuttiStudenti() {
            studentiCorso.forEach(studente => {
                const checkbox = document.getElementById(`studente_${studente.id}`);
                const oreInput = document.getElementById(`ore_${studente.id}`);
                
                if (checkbox && oreInput) {
                    checkbox.checked = false;
                    oreInput.value = 0;
                    oreInput.disabled = true;
                }
            });
            updateSaveButtonState();
        }
        
        // Seleziona tutti gli studenti
        function selezionaTuttiStudenti() {
            studentiCorso.forEach(studente => {
                const checkbox = document.getElementById(`studente_${studente.id}`);
                const oreInput = document.getElementById(`ore_${studente.id}`);
                
                if (checkbox && oreInput) {
                    checkbox.checked = true;
                    oreInput.value = oreLezione;
                    oreInput.disabled = false;
                }
            });
            updateSaveButtonState();
        }
        
        // Valida ore presenza
        function validaOre(studenteId) {
            const oreInput = document.getElementById(`ore_${studenteId}`);
            let ore = parseFloat(oreInput.value);
            
            // Se il campo è vuoto o non valido, imposta a 0
            if (isNaN(ore) || ore < 0) {
                ore = 0;
            } else if (ore > oreLezione) {
                ore = oreLezione;
                showAppModal({ type:'warning', title:'Ore non valide', message:`Le ore di presenza non possono superare ${oreLezione} ore.`, confirmText:'OK' });
            } else {
                // Arrotonda al numero intero più vicino
                ore = Math.round(ore);
            }
            
            oreInput.value = ore;
            
            // Aggiorna checkbox
            const checkbox = document.getElementById(`studente_${studenteId}`);
            checkbox.checked = ore > 0;
            updateSaveButtonState();
        }

        // Abilita/disabilita Salva Lezione in base a: tab1 valido e almeno uno studente presente
        function updateSaveButtonState(){
            const btn = document.getElementById('btnSaveLezione');
            // Verifica Tab 1
            const modulo = document.getElementById('lezione_modulo').value;
            const data = document.getElementById('lezione_data').value;
            const oraInizio = document.getElementById('lezione_ora_inizio').value;
            const oraFine = document.getElementById('lezione_ora_fine').value;
            const argomenti = document.getElementById('lezione_argomenti').value.trim();
            const durata = document.getElementById('lezione_durata').value;
            let tab1Ok = modulo && data && oraInizio && oraFine && argomenti.length >= 10 && durata && Number(durata) > 0;
            
            // Aggiorna oreLezione se non è ancora impostato
            if (durata && Number(durata) > 0) {
                oreLezione = Number(durata);
            }
            
            // Verifica se siamo nel tab Presenze
            const tabPresenze = document.getElementById('tab-presenze');
            const isPresenzeTab = tabPresenze && tabPresenze.classList.contains('active');
            
            // Verifica almeno uno studente presente (solo se siamo nel tab Presenze e ci sono studenti caricati)
            let anyPresent = false;
            if (isPresenzeTab && studentiCorso.length > 0) {
                for (const studente of studentiCorso){
                    const cb = document.getElementById(`studente_${studente.id}`);
                    if (cb && cb.checked){ anyPresent = true; break; }
                }
            }
            
            const enable = tab1Ok && isPresenzeTab && anyPresent;
            btn.disabled = !enable;
            btn.classList.toggle('opacity-50', !enable);
            btn.classList.toggle('pointer-events-none', !enable);
            console.log('[SAVE BTN] Stato:', {tab1Ok, isPresenzeTab, anyPresent, enable});
        }
        
        // Gestisce le frecce su/giù dei campi ore
        function handleOreInput(studenteId, event) {
            const oreInput = document.getElementById(`ore_${studenteId}`);
            const checkbox = document.getElementById(`studente_${studenteId}`);
            
            // Se è un evento di freccia (up/down arrow)
            if (event.type === 'keydown') {
                if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    let currentValue = parseFloat(oreInput.value) || 0;
                    if (currentValue < oreLezione) {
                        currentValue = Math.min(currentValue + 1, oreLezione);
                        oreInput.value = currentValue;
                        checkbox.checked = currentValue > 0;
                    }
                } else if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    let currentValue = parseFloat(oreInput.value) || 0;
                    if (currentValue > 0) {
                        currentValue = Math.max(currentValue - 1, 0);
                        oreInput.value = currentValue;
                        checkbox.checked = currentValue > 0;
                    }
                }
            }
        }
        
        
        // Calcola durata lezione
        function calculateDuration() {
            const oraInizio = document.getElementById('lezione_ora_inizio').value;
            const oraFine = document.getElementById('lezione_ora_fine').value;
            const durataField = document.getElementById('lezione_durata');
            
            if (oraInizio && oraFine) {
                // Verifica che i minuti siano uguali
                const minutiInizio = oraInizio.split(':')[1];
                const minutiFine = oraFine.split(':')[1];
                
                if (minutiInizio !== minutiFine) {
                    durataField.value = '';
                    return;
                }
                
                const inizio = new Date(`2000-01-01T${oraInizio}`);
                const fine = new Date(`2000-01-01T${oraFine}`);
                
                if (fine > inizio) {
                    // Calcola la differenza in ore intere
                    const diffMs = fine - inizio;
                    const diffHours = Math.round(diffMs / (1000 * 60 * 60)); // ore intere
                    durataField.value = diffHours;
                    
                    // Controlla se la durata supera le ore rimanenti
                    checkOreRimanenti(diffHours);
                } else {
                    durataField.value = '';
                }
            } else {
                durataField.value = '';
            }
        }
        
        // Funzione per controllare durata vs ore rimanenti (per tab presenze)
        function checkDurataOreRimanenti(showModal = false) {
            const moduloId = document.getElementById('lezione_modulo').value;
            const durata = parseFloat(document.getElementById('lezione_durata').value) || 0;
            
            if (!moduloId || durata <= 0) {
                return true; // Se non c'è modulo o durata, permette il passaggio
            }
            
            const modulo = moduliCorso.find(m => m.id == moduloId);
            if (!modulo) {
                return true; // Se non trova il modulo, permette il passaggio
            }
            
            const minutiSvolti = modulo.minuti_svolti || 0;
            const oreSvolte = minutiSvolti / 60;
            const orePreviste = parseFloat(modulo.ore_previste) || 0;
            const oreRimanenti = Math.max(0, orePreviste - oreSvolte);
            
            if (durata > oreRimanenti) {
                if (showModal) {
                    // Blocca il tab presenze
                    const tabPresenze = document.getElementById('tab-presenze');
                    tabPresenze.classList.add('opacity-50', 'pointer-events-none');
                    tabPresenze.disabled = true;
                    
                    // Mostra il modale di errore
                    showAppModal({ 
                        type:'error', 
                        title:'Ore previste superate', 
                        message:`Non puoi procedere al tab Presenze. La durata di ${durata} ore supera le ore rimanenti (${Math.round(oreRimanenti)}). Ore già svolte: ${Math.round(oreSvolte)}, ore previste: ${Math.round(orePreviste)}, ore rimanenti: ${Math.round(oreRimanenti)}. Modifica l'orario o abbandona l'operazione.`,
                        confirmText:'OK' 
                    });
                }
                
                return false; // Blocca il passaggio
            }
            
            return true; // Permette il passaggio
        }
        
        // Funzione per controllare se la durata supera le ore rimanenti
        function checkOreRimanenti(durata) {
            const moduloId = document.getElementById('lezione_modulo').value;
            if (!moduloId) return;
            
            const modulo = moduliCorso.find(m => m.id == moduloId);
            if (!modulo) return;
            
            const minutiSvolti = modulo.minuti_svolti || 0;
            const oreSvolte = minutiSvolti / 60;
            const orePreviste = parseFloat(modulo.ore_previste) || 0;
            const oreRimanenti = Math.max(0, orePreviste - oreSvolte);
            
            if (durata > oreRimanenti) {
                showAppModal({ 
                    type:'error', 
                    title:'Ore previste superate', 
                    message:`La durata di ${durata} ore supera le ore rimanenti (${Math.round(oreRimanenti)}). Ore già svolte: ${Math.round(oreSvolte)}, ore previste: ${Math.round(orePreviste)}, ore rimanenti: ${Math.round(oreRimanenti)}.`,
                    confirmText:'OK' 
                });
            }
        }
        
        // Funzione per aggiornare il contatore delle ore del modulo
        function aggiornaContatoreOreModulo() {
            const moduloId = document.getElementById('lezione_modulo').value;
            const contatore = document.getElementById('contatoreOreModulo');
            const oreSvolte = document.getElementById('oreSvolteModulo');
            const oreRimanenti = document.getElementById('oreRimanentiModulo');
            const orePreviste = document.getElementById('orePrevisteModulo');
            
            if (!moduloId || !contatore) return;
            
            // Trova il modulo selezionato nei dati
            const modulo = moduliCorso.find(m => m.id == moduloId);
            if (!modulo) {
                contatore.classList.add('hidden');
                return;
            }
            
            // Calcola le ore
            const minutiSvolti = modulo.minuti_svolti || 0;
            const oreSvolteModulo = minutiSvolti / 60;
            const orePrevisteModulo = parseFloat(modulo.ore_previste) || 0;
            const oreRimanentiModulo = Math.max(0, orePrevisteModulo - oreSvolteModulo);
            
            // Aggiorna i valori (numeri interi senza "h")
            oreSvolte.textContent = `${Math.round(oreSvolteModulo)}`;
            oreRimanenti.textContent = `${Math.round(oreRimanentiModulo)}`;
            orePreviste.textContent = `${Math.round(orePrevisteModulo)}`;
            
            // Mostra il contatore
            contatore.classList.remove('hidden');
            
            // Avvisa se le ore sono esaurite
            if (oreRimanentiModulo <= 0) {
                oreRimanenti.classList.add('text-error');
                oreRimanenti.classList.remove('text-warning');
            } else if (oreRimanentiModulo <= 2) {
                oreRimanenti.classList.add('text-warning');
                oreRimanenti.classList.remove('text-error');
            } else {
                oreRimanenti.classList.remove('text-error', 'text-warning');
            }
        }
        
        // Validazione automatica per abilitare/disabilitare tab presenze
        function validaCampiTab1() {
            const modulo = document.getElementById('lezione_modulo').value;
            const data = document.getElementById('lezione_data').value;
            const oraInizio = document.getElementById('lezione_ora_inizio').value;
            const oraFine = document.getElementById('lezione_ora_fine').value;
            const argomenti = document.getElementById('lezione_argomenti').value.trim();
            const durata = document.getElementById('lezione_durata').value;
            
            // Aggiorna il contatore delle ore
            aggiornaContatoreOreModulo();
            
            console.log('Validazione campi:', {
                modulo: !!modulo,
                data: !!data,
                oraInizio: !!oraInizio,
                oraFine: !!oraFine,
                argomenti: argomenti.length,
                durata: durata
            });
            
            // Validazione base
            let isValid = modulo && data && oraInizio && oraFine && argomenti.length >= 10;
            
            // Validazione data nel range del corso
            if (isValid && data) {
                const dataLezione = new Date(data);
                const dataInizioCorso = new Date('<?php echo $corso['data_inizio'] ?? ''; ?>');
                const dataFineCorso = new Date('<?php echo $corso['data_fine'] ?? ''; ?>');
                
                if (dataLezione < dataInizioCorso || dataLezione > dataFineCorso) {
                    isValid = false;
                    console.log('Data fuori range');
                }
            }
            
            // Validazione minuti
            if (isValid && oraInizio && oraFine) {
                const minutiInizio = oraInizio.split(':')[1];
                const minutiFine = oraFine.split(':')[1];
                
                if (minutiInizio !== '00' && minutiInizio !== '30') {
                    isValid = false;
                    console.log('Minuti inizio non validi:', minutiInizio);
                }
                
                if (minutiFine !== '00' && minutiFine !== '30') {
                    isValid = false;
                    console.log('Minuti fine non validi:', minutiFine);
                }
                
                if (minutiInizio !== minutiFine) {
                    isValid = false;
                    console.log('Minuti diversi:', minutiInizio, minutiFine);
                }
                
                // Verifica che la durata sia calcolata correttamente
                if (!durata || durata <= 0) {
                    isValid = false;
                    console.log('Durata non valida:', durata);
                }
            }
            
            console.log('Risultato validazione:', isValid);
            
            // Abilita/disabilita tab presenze
            const tabPresenze = document.getElementById('tab-presenze');
            if (isValid) {
                // Controlla anche se la durata supera le ore rimanenti
                if (checkDurataOreRimanenti()) {
                    tabPresenze.classList.remove('opacity-50', 'pointer-events-none');
                    tabPresenze.disabled = false;
                    console.log('Tab presenze abilitato');
                } else {
                    tabPresenze.classList.add('opacity-50', 'pointer-events-none');
                    tabPresenze.disabled = true;
                    console.log('Tab presenze disabilitato - ore superate');
                }
            } else {
                tabPresenze.classList.add('opacity-50', 'pointer-events-none');
                tabPresenze.disabled = true;
                console.log('Tab presenze disabilitato');
            }
            updateSaveButtonState();
        }
        
        // Carica moduli al caricamento della pagina
        document.addEventListener('DOMContentLoaded', function() {
            loadModuliCorso();
            
            // Calcola durata iniziale con i valori di default
            calculateDuration();
            
            // Aggiungi eventi per calcolo durata
            document.getElementById('lezione_ora_inizio').addEventListener('change', function() {
                calculateDuration();
                validaCampiTab1();
                updateSaveButtonState();
            });
            document.getElementById('lezione_ora_fine').addEventListener('change', function() {
                calculateDuration();
                validaCampiTab1();
                updateSaveButtonState();
            });
            
            // Aggiungi eventi per validazione in tempo reale su tutti i campi
            document.getElementById('lezione_ora_inizio').addEventListener('input', validaCampiTab1);
            document.getElementById('lezione_ora_fine').addEventListener('input', validaCampiTab1);
            
            // Aggiungi eventi per validazione in tempo reale
            document.getElementById('lezione_modulo').addEventListener('change', validaCampiTab1);
            document.getElementById('lezione_data').addEventListener('change', validaCampiTab1);
            document.getElementById('lezione_argomenti').addEventListener('input', function(){ validaCampiTab1(); updateSaveButtonState(); });
            
            // Validazione iniziale
            validaCampiTab1(); updateSaveButtonState();
        });
    </script>
    
    <!-- Modali -->
    <div id="appModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-base-100 rounded-lg shadow-xl w-full max-w-md modal-content">
                <div class="p-4 border-b border-base-300 flex items-center gap-2">
                    <i id="appModalIcon" class="fas fa-circle-info text-info"></i>
                    <h3 id="appModalTitle" class="text-lg font-bold">Avviso</h3>
                </div>
                <div class="p-4">
                    <p id="appModalMessage" class="text-sm"></p>
                    <p id="appModalSuggestion" class="text-xs text-content/70 mt-2 hidden"></p>
                </div>
                <div class="p-3 bg-base-200/50 flex justify-end gap-2">
                    <button id="appModalCancel" onclick="closeAppModal()" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold hidden">Annulla</button>
                    <button id="appModalOk" onclick="handleAppModalOk()" class="bg-info text-info-content px-4 py-2 rounded-md text-sm font-semibold">OK</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modale per visualizzare i moduli -->
    <div id="moduliModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-start justify-center min-h-screen p-4 pt-8">
            <div class="bg-base-100 rounded-lg shadow-xl w-full max-w-7xl modal-content" style="max-height: 90vh;">
                <div class="p-4 border-b border-base-300 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-book text-primary"></i>
                        <h3 class="text-lg font-bold">Moduli del Corso</h3>
                    </div>
                    <button onclick="closeModuliModal()" class="text-content/60 hover:text-content">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="p-4 overflow-y-auto" style="max-height: calc(90vh - 120px);">
                    <div id="moduliModalContent" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3">
                        <!-- I moduli verranno popolati qui -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modale Riepilogo Salvataggio -->
    <div id="summaryModal" class="fixed inset-0 bg-black bg-opacity-50 z-[60] hidden flex items-center justify-center">
        <div class="w-full max-w-3xl p-4">
            <div class="bg-base-100 rounded-lg shadow-xl w-full max-w-3xl modal-content">
                <div class="p-4 border-b border-base-300 flex items-center gap-2">
                    <i class="fas fa-list-check text-info"></i>
                    <h3 class="text-lg font-bold">Conferma dati lezione</h3>
                </div>
                <div id="summaryContent" class="p-4 text-sm space-y-3">
                </div>
                <div class="p-3 bg-base-200/50 flex justify-end gap-2">
                    <button id="summaryCancel" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Annulla</button>
                    <button id="summaryContinue" class="bg-info text-info-content px-4 py-2 rounded-md text-sm font-semibold">Continua</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modale Conflitto Data -->
    <div id="conflictModal" class="fixed inset-0 bg-black bg-opacity-50 z-[65] hidden flex items-center justify-center">
        <div class="w-full max-w-2xl p-4">
            <div class="bg-base-100 rounded-lg shadow-xl w-full modal-content">
                <div class="p-4 border-b border-base-300 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle text-warning"></i>
                    <h3 class="text-lg font-bold">Conflitto di Data</h3>
                </div>
                <div id="conflictContent" class="p-4 text-sm space-y-3">
                    <!-- Contenuto dinamico -->
                </div>
                <div class="p-3 bg-base-200/50 flex justify-end gap-2">
                    <button id="conflictCancel" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Annulla</button>
                    <button id="conflictDelete" class="bg-error text-error-content px-4 py-2 rounded-md text-sm font-semibold">Elimina e Procedi</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modale Conferma Finale -->
    <div id="finalConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-[70] hidden flex items-center justify-center">
        <div class="w-full max-w-md p-4">
            <div class="bg-base-100 rounded-lg shadow-xl w-full max-w-md modal-content">
                <div class="p-4 border-b border-base-300 flex items-center gap-2">
                    <i class="fas fa-lock text-warning"></i>
                    <h3 class="text-lg font-bold">Conferma definitiva</h3>
                </div>
                <div class="p-4 text-sm space-y-3">
                    <label class="flex items-start gap-3">
                        <input id="finalConfirmCheckbox" type="checkbox" class="mt-1">
                        <span>Confermo di aver verificato tutti i dati e le presenze/ore degli studenti.</span>
                    </label>
                </div>
                <div class="p-3 bg-base-200/50 flex justify-end gap-2">
                    <button id="finalCancelBtn" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Annulla</button>
                    <button id="finalConfirmBtn" class="bg-success text-success-content px-4 py-2 rounded-md text-sm font-semibold">Conferma e salva</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modale doppia conferma eliminazione lezione -->
    <div id="deleteLessonModal" class="fixed inset-0 bg-black bg-opacity-50 z-[70] hidden flex items-center justify-center">
        <div class="w-full max-w-md p-4">
            <div class="bg-base-100 rounded-lg shadow-xl w-full max-w-md modal-content">
                <div class="p-4 border-b border-base-300 flex items-center gap-2">
                    <i class="fas fa-trash-can text-error"></i>
                    <h3 class="text-lg font-bold">Conferma eliminazione</h3>
                </div>
                <div class="p-4 text-sm space-y-3">
                    <p class="text-content/80">Questa azione eliminerà definitivamente la lezione e tutte le relative presenze dal database.</p>
                    <label class="flex items-start gap-3">
                        <input id="deleteConfirmCheckbox" type="checkbox" class="mt-1">
                        <span>Confermo di voler eliminare definitivamente questa lezione.</span>
                    </label>
                </div>
                <div class="p-3 bg-base-200/50 flex justify-end gap-2">
                    <button id="deleteCancelBtn" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Annulla</button>
                    <button id="deleteConfirmBtn" class="bg-error text-error-content px-4 py-2 rounded-md text-sm font-semibold opacity-50 pointer-events-none" disabled>Elimina definitivamente</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modale Lezione -->
    <div id="modalLezione" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-base-100 rounded-lg shadow-xl w-full max-w-6xl modal-content">
                <div class="p-4 border-b border-base-300 flex justify-between items-center">
                    <h2 id="modalLezioneTitle" class="text-xl font-bold">Nuova Lezione</h2>
                    <button onclick="closeLezioneModal()" class="text-2xl leading-none p-1 rounded-full hover:bg-base-200">&times;</button>
                </div>
                
                <!-- Tab Navigation -->
                <div class="border-b border-base-300">
                    <nav class="flex justify-between items-center px-6" aria-label="Tabs">
                        <div class="flex space-x-8">
                            <button onclick="switchTab('didattica')" id="tab-didattica" class="tab-button active py-4 px-1 border-b-2 border-primary font-medium text-sm">
                                <i class="fas fa-chalkboard-teacher mr-2"></i>Didattica
                            </button>
                            <button onclick="switchTab('presenze')" id="tab-presenze" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-content/70 hover:text-content opacity-50 pointer-events-none" disabled>
                                <i class="fas fa-users mr-2"></i>Presenze
                            </button>
                        </div>
                        <button type="button" id="btnSaveLezione" onclick="saveLezione(event)" class="bg-success text-success-content px-4 py-2 rounded-md text-sm font-semibold opacity-50 pointer-events-none" disabled>
                            <i class="fas fa-save mr-2"></i>Salva Lezione
                        </button>
                    </nav>
                </div>
                
                <form id="lezioneForm" onsubmit="saveLezione(event)">
                    <div class="p-6">
                        <input type="hidden" id="lezioneId">
                        
                        <!-- Tab Didattica -->
                        <div id="tab-content-didattica" class="tab-content space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Modulo *</label>
                                <select id="lezione_modulo" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm">
                                    <option value="">Caricamento moduli...</option>
                                </select>
                                <!-- Contatore ore modulo -->
                                <div id="contatoreOreModulo" class="mt-2 p-2 bg-base-200 rounded-md text-xs hidden">
                                    <div class="flex items-center gap-1">
                                        <span class="text-content/70">Ore svolte:</span>
                                        <span id="oreSvolteModulo" class="font-semibold text-success">0</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="text-content/70">Ore rimanenti:</span>
                                        <span id="oreRimanentiModulo" class="font-semibold text-error">0</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="text-content/70">Ore previste:</span>
                                        <span id="orePrevisteModulo" class="font-semibold text-info">0</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Data *</label>
                                    <input id="lezione_data" type="date" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm" min="<?php echo $corso['data_inizio'] ?? ''; ?>" max="<?php echo $corso['data_fine'] ?? ''; ?>">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Ora inizio *</label>
                                    <input id="lezione_ora_inizio" type="time" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm" value="08:30" step="1800">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Ora fine *</label>
                                    <input id="lezione_ora_fine" type="time" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm" value="12:30" step="1800">
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Durata (ore)</label>
                                    <input type="number" readonly class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm" id="lezione_durata" value="4" step="1" min="0">
                                </div>
                                <div class="md:col-span-3">
                                    <!-- Spazio vuoto per allineamento -->
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Argomenti trattati</label>
                                    <textarea id="lezione_argomenti" rows="2" class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm" placeholder="Descrivi gli argomenti trattati durante la lezione..."></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Note aggiuntive</label>
                                    <textarea id="lezione_note" rows="2" class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm" placeholder="Note particolari...">Nessuna</textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Tab Presenze -->
                        <div id="tab-content-presenze" class="tab-content hidden space-y-4">
                            
                            <div>
                                <label class="block text-sm font-medium mb-1">Lista studenti del corso</label>
                                <div class="border border-base-300 rounded-md bg-base-200">
                                    <!-- Header con due colonne -->
                                    <div class="bg-base-300 px-4 py-2 text-sm font-medium border-b border-base-300">
                                        <div class="lista-studenti-header">
                                            <div class="colonna-studente">
                                                <span class="w-4 text-center">✓</span>
                                                <span>Studente</span>
                                            </div>
                                            <div class="colonna-ore">
                                                <span>Ore Presenza</span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Lista studenti con due colonne -->
                                    <div id="lista-studenti" class="max-h-64 overflow-y-auto">
                                        <p class="p-4 text-center text-content/70">Caricamento studenti...</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Pulsanti di controllo selezione -->
                            <div class="flex justify-center gap-4">
                                <button type="button" onclick="deselezionaTuttiStudenti()" 
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm font-semibold transition-colors">
                                    <i class="fas fa-square mr-2"></i>Deseleziona tutti
                                </button>
                                <button type="button" onclick="selezionaTuttiStudenti()" 
                                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md text-sm font-semibold transition-colors">
                                    <i class="fas fa-check-square mr-2"></i>Seleziona tutti
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pulsanti per Tab Didattica -->
                    <div id="pulsanti-didattica" class="p-4 bg-base-200/50 flex justify-end gap-2">
                        <button type="button" onclick="closeLezioneModal()" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Annulla</button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>

    <!-- Modale Dettagli Presenze -->
    <div id="dettagliPresenzeModal" class="fixed inset-0 bg-black bg-opacity-50 z-[80] hidden flex items-start justify-center pt-2 pb-2 px-4">
        <div class="w-full max-w-7xl h-[96vh] overflow-hidden">
            <div class="bg-base-100 rounded-lg shadow-xl w-full h-full flex flex-col" style="border:4px solid hsl(var(--wa));">
                <div class="p-4 border-b border-base-300 flex-shrink-0">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold">Dettagli Presenze Lezione</h3>
                        <button onclick="closeDettagliPresenzeModal()" class="text-content/70 hover:text-content">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
                <div class="flex-1 overflow-hidden flex flex-col">
                    <div id="dettagliLezioneInfo" class="p-4 border-b border-base-300 flex-shrink-0">
                        <!-- Informazioni lezione -->
                    </div>
                    <div id="dettagliPresenzeList" class="flex-1 overflow-auto p-4">
                        <!-- Lista presenze studenti -->
                    </div>
                </div>
                <div class="p-4 bg-base-200/50 flex justify-end flex-shrink-0">
                    <button onclick="closeDettagliPresenzeModal()" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Chiudi</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
