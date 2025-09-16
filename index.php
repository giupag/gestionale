<?php
require_once 'includes/config.php';

// Controlla se il database esiste, altrimenti lo crea
if (!databaseExists()) {
    createDatabaseIfNotExists();
}

// Recupera statistiche dashboard
try {
    $pdo = getDBConnection();
    
    // Conta materie
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM materie");
    $materieCount = $stmt->fetch()['count'];
    
    // Conta docenti
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM docenti");
    $docentiCount = $stmt->fetch()['count'];
    
    // Conta studenti
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM studenti");
    $studentiCount = $stmt->fetch()['count'];
    
    // Conta corsi
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM corsi");
    $corsiCount = $stmt->fetch()['count'];
    
} catch (Exception $e) {
    $materieCount = $docentiCount = $studentiCount = $corsiCount = 0;
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Gestionale - Dashboard</title>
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
		(function(){
			var html = document.documentElement;
			var saved = localStorage.getItem('theme') || 'light';
			if(saved === 'dark') html.classList.add('dark'); else html.classList.remove('dark');
		})();
	</script>
</head>
<body>
	<header class="bg-base-100 border-b border-base-300 px-4 md:px-6 h-16 flex items-center gap-8">
		<div class="flex items-center gap-2 shrink-0">
			<i class="fas fa-graduation-cap text-2xl text-primary"></i>
			<h1 class="text-xl font-bold">Gestionale Agorà</h1>
		</div>
		<nav class="flex items-center gap-3 overflow-x-auto ml-10">
			<a href="index.php" class="px-4 py-2 rounded-md text-sm font-medium bg-primary text-primary-content flex items-center gap-2">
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
			<a href="backup.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2">
				<i class="fas fa-database"></i> Backup
			</a>
		</nav>
		<div class="ml-auto flex items-center gap-3">
			<span id="clock" class="font-mono text-sm clock-text">--:--:--</span>
			<span id="themeLabel" class="text-sm font-medium theme-label">Tema:</span>
			<button id="themeToggle" class="p-2 rounded-full hover:bg-base-200"><i class="fas fa-moon text-lg"></i></button>
		</div>
	</header>

	<main class="flex-1 p-6">
		<div class="mb-8">
			<h2 class="text-3xl font-bold mb-4">Benvenuto nel Gestionale</h2>
			<p class="text-lg text-content/80">Seleziona una voce dal menu per iniziare.</p>
		</div>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
			<div class="bg-base-100 rounded-lg border border-base-300 p-6"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-content/80">Materie</p><p class="text-2xl font-bold text-content"><?php echo $materieCount; ?></p></div><div class="p-3 bg-info/10 rounded-full"><i class="fas fa-book text-2xl text-info"></i></div></div></div>
			<div class="bg-base-100 rounded-lg border border-base-300 p-6"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-content/80">Docenti</p><p class="text-2xl font-bold text-content"><?php echo $docentiCount; ?></p></div><div class="p-3 bg-success/10 rounded-full"><i class="fas fa-chalkboard-teacher text-2xl text-success"></i></div></div></div>
			<div class="bg-base-100 rounded-lg border border-base-300 p-6"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-content/80">Studenti</p><p class="text-2xl font-bold text-content"><?php echo $studentiCount; ?></p></div><div class="p-3 bg-warning/10 rounded-full"><i class="fas fa-users text-2xl text-warning"></i></div></div></div>
			<div class="bg-base-100 rounded-lg border border-base-300 p-6"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-content/80">Corsi</p><p class="text-2xl font-bold text-content"><?php echo $corsiCount; ?></p></div><div class="p-3 bg-primary/10 rounded-full"><i class="fas fa-school text-2xl text-primary"></i></div></div></div>
		</div>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
			<a href="materie.php" class="bg-base-100 rounded-lg border border-base-300 p-6 hover:bg-base-200 transition-colors"><div class="flex items-center gap-4"><div class="p-3 bg-info/10 rounded-full"><i class="fas fa-plus text-xl text-info"></i></div><div><h3 class="font-semibold text-content">Nuova Materia</h3><p class="text-sm text-content/80">Aggiungi una nuova materia di insegnamento</p></div></div></a>
			<a href="docenti.php" class="bg-base-100 rounded-lg border border-base-300 p-6 hover:bg-base-200 transition-colors"><div class="flex items-center gap-4"><div class="p-3 bg-success/10 rounded-full"><i class="fas fa-plus text-xl text-success"></i></div><div><h3 class="font-semibold text-content">Nuovo Docente</h3><p class="text-sm text-content/80">Registra un nuovo docente</p></div></div></a>
			<a href="studenti.php" class="bg-base-100 rounded-lg border border-base-300 p-6 hover:bg-base-200 transition-colors"><div class="flex items-center gap-4"><div class="p-3 bg-warning/10 rounded-full"><i class="fas fa-plus text-xl text-warning"></i></div><div><h3 class="font-semibold text-content">Nuovo Studente</h3><p class="text-sm text-content/80">Iscrivere un nuovo studente</p></div></div></a>
			<a href="corsi.php" class="bg-base-100 rounded-lg border border-base-300 p-6 hover:bg-base-200 transition-colors"><div class="flex items-center gap-4"><div class="p-3 bg-primary/10 rounded-full"><i class="fas fa-plus text-xl text-primary"></i></div><div><h3 class="font-semibold text-content">Nuovo Corso</h3><p class="text-sm text-content/80">Crea un nuovo corso di formazione</p></div></div></a>
			<a href="backup.php" class="bg-base-100 rounded-lg border border-base-300 p-6 hover:bg-base-200 transition-colors"><div class="flex items-center gap-4"><div class="p-3 bg-info/10 rounded-full"><i class="fas fa-clipboard-list text-xl text-info"></i></div><div><h3 class="font-semibold text-content">Registro Lezioni</h3><p class="text-sm text-content/80">Gestisci lezioni e presenze</p></div></div></a>
			<a href="backup.php" class="bg-base-100 rounded-lg border border-base-300 p-6 hover:bg-base-200 transition-colors"><div class="flex items-center gap-4"><div class="p-3 bg-warning/10 rounded-full"><i class="fas fa-database text-xl text-warning"></i></div><div><h3 class="font-semibold text-content">Backup</h3><p class="text-sm text-content/80">Gestisci backup e ripristini</p></div></div></a>
		</div>
	</main>
	<footer class="bg-base-100 border-t border-base-300 px-4 md:px-6 py-4 text-center text-sm text-content/80">
		<p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?> - Versione <?php echo APP_VERSION; ?></p>
	</footer>
	<script>
		const themeToggle = document.getElementById('themeToggle');
		const html = document.documentElement;
		const icon = themeToggle.querySelector('i');
		const savedTheme = localStorage.getItem('theme') || 'light';
		updateThemeIcon(savedTheme);
		themeToggle.addEventListener('click', () => {
			const isDark = html.classList.contains('dark');
			if (isDark) { html.classList.remove('dark'); localStorage.setItem('theme','light'); updateThemeIcon('light'); }
			else { html.classList.add('dark'); localStorage.setItem('theme','dark'); updateThemeIcon('dark'); }
		});
		function updateThemeIcon(theme) { icon.className = theme === 'dark' ? 'fas fa-sun text-lg' : 'fas fa-moon text-lg'; }
		function updateHeaderColors(){ const isDark = html.classList.contains('dark'); document.getElementById('themeLabel').style.color = isDark ? 'hsl(var(--b1))' : '#ffffff'; document.getElementById('clock').style.color = isDark ? 'hsl(var(--wa))' : '#1d4ed8'; }
		function tickClock(){ const el=document.getElementById('clock'); const now=new Date(); const hh=String(now.getHours()).padStart(2,'0'); const mm=String(now.getMinutes()).padStart(2,'0'); const ss=String(now.getSeconds()).padStart(2,'0'); el.textContent = `${hh}:${mm}:${ss}`; }
		updateHeaderColors(); tickClock(); setInterval(tickClock,1000);
		new MutationObserver(updateHeaderColors).observe(document.documentElement,{ attributes:true, attributeFilter:['class'] });
	</script>
</body>
</html>
