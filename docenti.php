<?php
require_once 'includes/config.php';

try {
	$pdo = getDBConnection();
	// Docenti
	$stmt = $pdo->query("SELECT id, nome, cognome, codice_fiscale, email, telefono, titolo_studio, created_at, updated_at FROM docenti ORDER BY cognome, nome");
	$docenti = $stmt->fetchAll();
	// Materie per abilitazioni
	$stmt = $pdo->query("SELECT id, nome, tipologia FROM materie ORDER BY nome");
	$materie = $stmt->fetchAll();
	// Mappa abilitazioni docente->lista id_materia
	$stmt = $pdo->query("SELECT id_docente, id_materia FROM materie_docenti");
	$rows = $stmt->fetchAll();
	$abilitazioni = [];
	foreach ($rows as $r) {
		$abilitazioni[$r['id_docente']][] = (int)$r['id_materia'];
	}
} catch (Exception $e) {
	$docenti = [];
	$materie = [];
	$abilitazioni = [];
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Gestionale - Docenti</title>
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
		.modal-content { border:4px solid hsl(var(--in)); }
		.dark .modal-content { border-color: hsl(var(--wa)); }
	</style>
	<script>
		(function(){ var html = document.documentElement; var saved = localStorage.getItem('theme') || 'light'; if(saved==='dark') html.classList.add('dark'); else html.classList.remove('dark'); })();
	</script>
</head>
<body>
	<header class="bg-base-100 border-b border-base-300 px-4 md:px-6 h-16 flex items-center gap-8">
		<div class="flex items-center gap-2 shrink-0"><i class="fas fa-graduation-cap text-2xl text-primary"></i><h1 class="text-xl font-bold">Gestionale Agorà</h1></div>
		<nav class="flex items-center gap-3 overflow-x-auto ml-10">
			<a href="index.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-home"></i> Dashboard</a>
			<a href="materie.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-book"></i> Materie</a>
			<a href="docenti.php" class="px-4 py-2 rounded-md text-sm font-medium bg-primary text-primary-content flex items-center gap-2"><i class="fas fa-chalkboard-teacher"></i> Docenti</a>
			<a href="studenti.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-users"></i> Studenti</a>
			<a href="corsi.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-school"></i> Corsi</a>
			<a href="backup.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-database"></i> Backup</a>
		</nav>
		<div class="ml-auto flex items-center gap-3"><span id="clock" class="font-mono text-sm clock-text">--:--:--</span><span id="themeLabel" class="text-sm font-medium theme-label">Tema:</span><button id="themeToggle" class="p-2 rounded-full hover:bg-base-200"><i class="fas fa-moon text-lg"></i></button></div>
	</header>

	<main class="flex-1 p-6">
		<div class="flex justify-between items-center mb-4">
			<div>
				<h2 class="text-2xl font-bold">Anagrafica Docenti</h2>
				<p class="text-sm text-content/80">Gestisci i dati dei docenti e le loro abilitazioni.</p>
			</div>
			<button onclick="openDocenteModal('nuovo')" class="bg-primary text-primary-content px-4 py-2 rounded-md text-sm font-semibold flex items-center gap-2"><i class="fas fa-plus"></i> Nuovo Docente</button>
		</div>
		<div class="bg-base-100 rounded-lg border border-base-300" style="max-height:70vh;overflow-y:auto;">
			<table class="w-full text-sm text-left text-content">
				<thead class="bg-base-200 text-xs uppercase text-content/80" style="position:sticky;top:0;z-index:10;">
					<tr>
						<th class="px-6 py-3">N.</th>
						<th class="px-6 py-3">ID</th>
						<th class="px-6 py-3">Cognome</th>
						<th class="px-6 py-3">Nome</th>
						<th class="px-6 py-3">Email</th>
						<th class="px-6 py-3">Azioni</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($docenti as $index => $d): ?>
					<tr class="border-b border-base-200">
						<td class="px-6 py-4"><?php echo $index + 1; ?></td>
						<td class="px-6 py-4"><?php echo htmlspecialchars($d['id']); ?></td>
						<td class="px-6 py-4"><?php echo htmlspecialchars($d['cognome']); ?></td>
						<td class="px-6 py-4"><?php echo htmlspecialchars($d['nome']); ?></td>
						<td class="px-6 py-4"><?php echo htmlspecialchars($d['email']); ?></td>
						<td class="px-6 py-4">
							<div class="flex gap-2">
								<button onclick='viewDocente(<?php echo json_encode($d, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>, <?php echo json_encode($abilitazioni[$d['id']] ?? []); ?>)' class="text-info p-1 rounded-full hover:bg-info/10" title="Visualizza"><i class="fas fa-eye"></i></button>
								<button onclick='editDocente(<?php echo json_encode($d, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>, <?php echo json_encode($abilitazioni[$d['id']] ?? []); ?>)' class="text-warning p-1 rounded-full hover:bg-warning/10" title="Modifica"><i class="fas fa-pencil"></i></button>
								<button onclick='deleteDocente(<?php echo (int)$d['id']; ?>)' class="text-error p-1 rounded-full hover:bg-error/10" title="Elimina"><i class="fas fa-trash"></i></button>
							</div>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</main>
	<footer class="bg-base-100 border-t border-base-300 px-4 md:px-6 py-4 text-center text-sm text-content/80"><p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?> - Versione <?php echo APP_VERSION; ?></p></footer>

	<script>
		const themeToggle = document.getElementById('themeToggle');
		const html = document.documentElement; const icon = themeToggle.querySelector('i');
		const savedTheme = localStorage.getItem('theme') || 'light';
		icon.className = savedTheme === 'dark' ? 'fas fa-sun text-lg' : 'fas fa-moon text-lg';
		themeToggle.addEventListener('click', () => {
			const isDark = html.classList.contains('dark');
			if (isDark) { html.classList.remove('dark'); localStorage.setItem('theme','light'); icon.className = 'fas fa-moon text-lg'; }
			else { html.classList.add('dark'); localStorage.setItem('theme','dark'); icon.className = 'fas fa-sun text-lg'; }
		});

		function updateThemeIcon(theme) { icon.className = theme === 'dark' ? 'fas fa-sun text-lg' : 'fas fa-moon text-lg'; }
		function updateHeaderColors(){ const isDark = html.classList.contains('dark'); document.getElementById('themeLabel').style.color = isDark ? 'hsl(var(--b1))' : '#ffffff'; document.getElementById('clock').style.color = isDark ? 'hsl(var(--wa))' : '#1d4ed8'; }
		function tickClock(){ const el=document.getElementById('clock'); const now=new Date(); const hh=String(now.getHours()).padStart(2,'0'); const mm=String(now.getMinutes()).padStart(2,'0'); const ss=String(now.getSeconds()).padStart(2,'0'); el.textContent = `${hh}:${mm}:${ss}`; }
		updateHeaderColors(); tickClock(); setInterval(tickClock,1000);
		new MutationObserver(updateHeaderColors).observe(document.documentElement,{ attributes:true, attributeFilter:['class'] });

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

		const allMaterie = <?php echo json_encode($materie); ?>;

		function openDocenteModal(mode, docente = null, abilitati = []) {
			const modal = document.getElementById('modalDocente');
			const title = document.getElementById('modalDocenteTitle');
			const form = document.getElementById('docenteForm');
			form.reset();
			document.getElementById('docenteId').value = '';
			// Pulisci check
			document.querySelectorAll('.materia-checkbox').forEach(cb => cb.checked = false);
			if (mode === 'nuovo') {
				title.textContent = 'Nuovo Docente';
			} else {
				title.textContent = 'Modifica Docente';
				document.getElementById('docenteId').value = docente.id;
				document.getElementById('nome').value = docente.nome;
				document.getElementById('cognome').value = docente.cognome;
				document.getElementById('codice_fiscale').value = docente.codice_fiscale;
				document.getElementById('email').value = docente.email;
				document.getElementById('telefono').value = docente.telefono;
				document.getElementById('titolo_studio').value = docente.titolo_studio;
				abilitati.forEach(id => {
					const cb = document.getElementById('materia_' + id);
					if (cb) cb.checked = true;
				});
			}
			modal.classList.remove('hidden');
		}
		function closeDocenteModal(){ document.getElementById('modalDocente').classList.add('hidden'); }
		function openDeleteDocenteModal(id){ window.__toDelete = id; document.getElementById('modalConfermaEliminaDocente').classList.remove('hidden'); }
		function closeDeleteDocenteModal(){ window.__toDelete=null; document.getElementById('modalConfermaEliminaDocente').classList.add('hidden'); }

		async function saveDocente(event){
			event.preventDefault();
			const id = document.getElementById('docenteId').value;
			const data = {
				nome: document.getElementById('nome').value.trim(),
				cognome: document.getElementById('cognome').value.trim(),
				codice_fiscale: document.getElementById('codice_fiscale').value.trim(),
				email: document.getElementById('email').value.trim(),
				telefono: document.getElementById('telefono').value.trim(),
				titolo_studio: document.getElementById('titolo_studio').value.trim(),
				materie_ids: Array.from(document.querySelectorAll('.materia-checkbox:checked')).map(cb => parseInt(cb.value,10))
			};
			const url = id ? 'api/update_docente.php' : 'api/create_docente.php';
			if (id) data.id = parseInt(id,10);
			const res = await fetch(url, { method: id ? 'PUT' : 'POST', headers: { 'Content-Type':'application/json' }, body: JSON.stringify(data) });
			const j = await res.json();
			if (j.success){ closeDocenteModal(); location.reload(); } else { showAppModal({ type:'error', title:'Errore salvataggio docente', message:j.message||'Impossibile salvare il docente', suggestion:'Controlla i dati inseriti e riprova.' }); }
		}
		function editDocente(docente, abilitati){ openDocenteModal('modifica', docente, abilitati); }
		function viewDocente(docente, abilitati){
			const materie = allMaterie.filter(m => abilitati.includes(m.id)).map(m => m.nome + ' (' + m.tipologia + ')').join(', ') || 'Nessuna';
			showAppModal({ type:'info', title:'Dettagli docente', message:`Docente: ${docente.nome} ${docente.cognome}\nEmail: ${docente.email}\nTelefono: ${docente.telefono}\nCF: ${docente.codice_fiscale}\nTitolo: ${docente.titolo_studio}\nMaterie abilitate: ${materie}`, confirmText:'Chiudi' });
		}
		function deleteDocente(id){ openDeleteDocenteModal(id); }
		async function confirmDeleteDocente(){
			if (!window.__toDelete) return;
			const res = await fetch('api/delete_docente.php', { method:'DELETE', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ id: window.__toDelete }) });
			const j = await res.json();
			if (j.success){ closeDeleteDocenteModal(); location.reload(); } else { showAppModal({ type:'error', title:'Errore eliminazione docente', message:j.message||'Impossibile eliminare il docente', suggestion:'Riprova più tardi o contatta l\'amministratore.' }); }
		}
		// Converti codice fiscale in maiuscolo
		document.addEventListener('DOMContentLoaded', function() {
			const codiceFiscaleField = document.getElementById('codice_fiscale');
			if (codiceFiscaleField) {
				codiceFiscaleField.addEventListener('input', function() {
					this.value = this.value.toUpperCase();
				});
			}
		});
	</script>

	<!-- Modal Docente -->
	<div id="modalDocente" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden"><div class="flex items-center justify-center min-h-screen p-4"><div class="bg-base-100 rounded-lg shadow-xl w-full max-w-4xl modal-content"><div class="p-4 border-b border-base-300 flex justify-between items-center"><h2 id="modalDocenteTitle" class="text-xl font-bold">Nuovo Docente</h2><button onclick="closeDocenteModal()" class="text-2xl leading-none p-1 rounded-full hover:bg-base-200">&times;</button></div><form id="docenteForm" onsubmit="saveDocente(event)"><div class="p-6 space-y-4"><input type="hidden" id="docenteId"><div class="grid grid-cols-1 md:grid-cols-3 gap-4"><div><label class="block text-sm font-medium mb-1">Nome *</label><input id="nome" type="text" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div><div><label class="block text-sm font-medium mb-1">Cognome *</label><input id="cognome" type="text" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div><div><label class="block text-sm font-medium mb-1">Codice Fiscale *</label><input id="codice_fiscale" type="text" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div></div><div class="grid grid-cols-1 md:grid-cols-3 gap-4"><div><label class="block text-sm font-medium mb-1">Email *</label><input id="email" type="email" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div><div><label class="block text-sm font-medium mb-1">Telefono *</label><input id="telefono" type="tel" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div><div><label class="block text-sm font-medium mb-1">Titolo di Studio *</label><input id="titolo_studio" type="text" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div></div><div><h3 class="text-md font-medium mb-2">Materie abilitate</h3><div class="bg-base-200 rounded-lg p-3 max-h-48 overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-2"><?php foreach ($materie as $m): ?><label class="flex items-center gap-2 p-2 rounded-md hover:bg-base-300/50 cursor-pointer"><input type="checkbox" id="materia_<?php echo (int)$m['id']; ?>" class="materia-checkbox h-4 w-4 rounded border-base-300 text-primary focus:ring-primary" value="<?php echo (int)$m['id']; ?>"><span><?php echo htmlspecialchars($m['nome']); ?> (<?php echo htmlspecialchars($m['tipologia']); ?>)</span></label><?php endforeach; ?></div></div></div><div class="p-4 bg-base-200/50 flex justify-end gap-2"><button type="button" onclick="closeDocenteModal()" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Annulla</button><button type="submit" class="bg-success text-success-content px-4 py-2 rounded-md text-sm font-semibold">Salva</button></div></form></div></div></div>
	<!-- Modal Conferma Eliminazione Docente -->
	<div id="modalConfermaEliminaDocente" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden"><div class="flex items-center justify-center min-h-screen p-4"><div class="bg-base-100 rounded-lg shadow-xl w-full max-w-md" style="border:4px solid hsl(var(--in));"><div class="p-6"><h3 class="text-lg font-bold text-error">Conferma Eliminazione</h3><p class="mt-2 text-sm text-content/80">Sei sicuro di voler eliminare questo docente? <strong>L'operazione non può essere annullata.</strong></p></div><div class="p-4 bg-base-200/50 flex justify-end gap-2"><button onclick="closeDeleteDocenteModal()" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Annulla</button><button onclick="confirmDeleteDocente()" class="bg-error text-error-content px-4 py-2 rounded-md text-sm font-semibold">Elimina</button></div></div></div></div>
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
</body>
</html>
