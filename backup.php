<?php
require_once 'includes/config.php';

// Gestione backup
$backupResult = null;
$backupError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        switch ($action) {
            case 'database':
                $backupResult = backupDatabase();
                break;
            case 'files':
                $backupResult = backupFiles();
                break;
            case 'completo':
                $backupResult = backupCompleto();
                break;
            case 'cleanup':
                $cleanedCount = cleanupOldBackups();
                $backupResult = ['success' => true, 'message' => "Puliti $cleanedCount backup vecchi"];
                break;
        }
    } catch (Exception $e) {
        $backupError = $e->getMessage();
    }
}

// Recupera lista backup
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM backup_log ORDER BY created_at DESC LIMIT 50");
    $backupLogs = $stmt->fetchAll();
} catch (Exception $e) {
    $backupLogs = [];
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Gestionale - Backup</title>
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
	</style>
	<script>
		(function(){ var html=document.documentElement; var saved=localStorage.getItem('theme')||'light'; if(saved==='dark') html.classList.add('dark'); else html.classList.remove('dark'); })();
	</script>
</head>
<body>
	<header class="bg-base-100 border-b border-base-300 px-4 md:px-6 h-16 flex items-center gap-8">
		<div class="flex items-center gap-2 shrink-0"><i class="fas fa-graduation-cap text-2xl text-primary"></i><h1 class="text-xl font-bold">Gestionale Agorà</h1></div>
		<nav class="flex items-center gap-3 overflow-x-auto ml-10">
			<a href="index.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2">
				<i class="fas fa-home"></i> Dashboard
			</a>
			<a href="materie.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2">
				<i class="fas fa-book"></i> Materie
			</a>
			<a href="docenti.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2">
				<i class="fas fa-chalkboard-teacher"></i> Docenti
			</a>
			<a href="studenti.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2">
				<i class="fas fa-users"></i> Studenti
			</a>
			<a href="corsi.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2">
				<i class="fas fa-school"></i> Corsi
			</a>
			<a href="backup.php" class="px-4 py-2 rounded-md text-sm font-medium bg-primary text-primary-content flex items-center gap-2">
				<i class="fas fa-database"></i> Backup
			</a>
		</nav>
		<div class="ml-auto"><button id="themeToggle" class="p-2 rounded-full hover:bg-base-200"><i class="fas fa-moon text-lg"></i></button></div>
	</header>
	<main class="flex-1 p-6">
		<div class="space-y-6">
			<div><h2 class="text-2xl font-bold">Sistema Backup</h2><p class="text-sm text-content/80">Gestisci backup di file, database e backup completi del sistema.</p></div>
			<?php if ($backupResult): ?><div class="bg-success/20 border border-success text-success-content px-4 py-3 rounded-md"><?php echo htmlspecialchars($backupResult['message'] ?? 'Operazione completata con successo'); ?><?php if(isset($backupResult['filename'])): ?><div class="mt-2 text-sm"><strong>File:</strong> <?php echo htmlspecialchars($backupResult['filename']); ?> | <strong>Dimensione:</strong> <?php echo formatFileSize($backupResult['size_bytes']); ?></div><?php endif; ?></div><?php endif; ?>
			<?php if ($backupError): ?><div class="bg-error/20 border border-error text-error-content px-4 py-3 rounded-md">Errore: <?php echo htmlspecialchars($backupError); ?></div><?php endif; ?>
			<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
				<div class="bg-base-100 rounded-lg border border-base-300 p-6"><div class="flex items-center gap-4 mb-4"><div class="p-3 bg-info/10 rounded-full"><i class="fas fa-database text-2xl text-info"></i></div><div><h3 class="text-lg font-semibold">Backup Database</h3><p class="text-sm text-content/80">Esporta il database MySQL completo</p></div></div><form method="POST" class="space-y-3"><input type="hidden" name="action" value="database"><button type="submit" class="w-full bg-info text-info-content px-4 py-2 rounded-md text-sm font-semibold hover:bg-info/90"><i class="fas fa-download mr-2"></i>Esegui Backup Database</button></form></div>
				<div class="bg-base-100 rounded-lg border border-base-300 p-6"><div class="flex items-center gap-4 mb-4"><div class="p-3 bg-success/10 rounded-full"><i class="fas fa-file-archive text-2xl text-success"></i></div><div><h3 class="text-lg font-semibold">Backup Files</h3><p class="text-sm text-content/80">Comprimi tutti i file dell'applicazione</p></div></div><form method="POST" class="space-y-3"><input type="hidden" name="action" value="files"><button type="submit" class="w-full bg-success text-success-content px-4 py-2 rounded-md text-sm font-semibold hover:bg-success/90"><i class="fas fa-download mr-2"></i>Esegui Backup Files</button></form></div>
				<div class="bg-base-100 rounded-lg border border-base-300 p-6"><div class="flex items-center gap-4 mb-4"><div class="p-3 bg-primary/10 rounded-full"><i class="fas fa-archive text-2xl text-primary"></i></div><div><h3 class="text-lg font-semibold">Backup Completo</h3><p class="text-sm text-content/80">Database + Files in un unico archivio</p></div></div><form method="POST" class="space-y-3"><input type="hidden" name="action" value="completo"><button type="submit" class="w-full bg-primary text-primary-content px-4 py-2 rounded-md text-sm font-semibold hover:bg-primary/90"><i class="fas fa-download mr-2"></i>Esegui Backup Completo</button></form></div>
			</div>
			<div class="bg-base-100 rounded-lg border border-base-300"><div class="p-4 border-b border-base-300"><h3 class="text-lg font-semibold">Log Backup</h3><p class="text-sm text-content/80">Ultimi 50 backup eseguiti</p></div><div style="max-height:60vh;overflow-y:auto;"><table class="w-full text-sm text-left text-content"><thead class="bg-base-200 text-xs uppercase text-content/80" style="position:sticky;top:0;z-index:10;"><tr><th class="px-6 py-3">Data/Ora</th><th class="px-6 py-3">Tipo</th><th class="px-6 py-3">File</th><th class="px-6 py-3">Dimensione</th><th class="px-6 py-3">Stato</th><th class="px-6 py-3">Messaggio</th></tr></thead><tbody><?php if(empty($backupLogs)): ?><tr><td colspan="6" class="px-6 py-4 text-center text-content/60">Nessun backup registrato</td></tr><?php else: ?><?php foreach($backupLogs as $log): ?><tr class="border-b border-base-200"><td class="px-6 py-4"><?php echo formatDate($log['created_at'],'d/m/Y H:i:s'); ?></td><td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full <?php echo $log['tipo']==='Database'?'bg-info/20 text-info':($log['tipo']==='File'?'bg-success/20 text-success':'bg-primary/20 text-primary'); ?>"><?php echo htmlspecialchars($log['tipo']); ?></span></td><td class="px-6 py-4 font-mono text-xs"><?php echo htmlspecialchars($log['filename']); ?></td><td class="px-6 py-4"><?php echo formatFileSize($log['size_bytes']); ?></td><td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full <?php echo $log['status']==='Success'?'bg-success/20 text-success':'bg-error/20 text-error'; ?>"><?php echo $log['status']==='Success'?'Successo':'Fallito'; ?></span></td><td class="px-6 py-4 max-w-xs truncate" title="<?php echo htmlspecialchars($log['message']); ?>"><?php echo htmlspecialchars($log['message']?:'-'); ?></td></tr><?php endforeach; ?><?php endif; ?></tbody></table></div></div>
		</div>
	</main>
	<footer class="bg-base-100 border-t border-base-300 px-4 md:px-6 py-4 text-center text-sm text-content/80"><p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?> - Versione <?php echo APP_VERSION; ?></p></footer>
	<script>
		const themeToggle=document.getElementById('themeToggle'); const html=document.documentElement; const icon=themeToggle.querySelector('i'); const savedTheme=localStorage.getItem('theme')||'light'; icon.className=savedTheme==='dark'?'fas fa-sun text-lg':'fas fa-moon text-lg'; themeToggle.addEventListener('click',()=>{ const isDark=html.classList.contains('dark'); if(isDark){ html.classList.remove('dark'); localStorage.setItem('theme','light'); icon.className='fas fa-moon text-lg'; } else { html.classList.add('dark'); localStorage.setItem('theme','dark'); icon.className='fas fa-sun text-lg'; }});
	</script>
</body>
</html>
