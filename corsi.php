<?php
require_once 'includes/config.php';

try {
	$pdo = getDBConnection();
	$stmt = $pdo->query("SELECT id, titolo, descrizione, data_inizio, data_fine, ore_teoria, ore_pratica, ore_totali, max_percentuale_assenze, stato, created_at, updated_at FROM corsi ORDER BY created_at DESC");
	$corsi = $stmt->fetchAll();
} catch (Exception $e) {
	$corsi = [];
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Gestionale Agorà - Corsi</title>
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
		body { background-color: hsl(var(--bgr)); color: hsl(var(--content)); height: 100vh; overflow: hidden; }
		.bg-base-100 { background-color: hsl(var(--b1)); } .bg-base-200 { background-color: hsl(var(--b2)); } .bg-base-300 { background-color: hsl(var(--b3)); }
		.bg-primary { background-color: hsl(var(--p)); } .bg-success { background-color: hsl(var(--su)); } .bg-warning { background-color: hsl(var(--wa)); } .bg-error { background-color: hsl(var(--er)); } .bg-info { background-color: hsl(var(--in)); }
		.text-primary-content { color: hsl(var(--pc)); } .text-success-content { color: hsl(var(--suc)); } .text-warning-content { color: hsl(var(--wac)); } .text-error-content { color: hsl(var(--erc)); } .text-info-content { color: hsl(var(--inc)); } .text-content { color: hsl(var(--content)); }
		.border-base-300 { border-color: hsl(var(--b3)); } .hover\:bg-base-200:hover { background-color: hsl(var(--b2)); }
		.modal-content { border:4px solid hsl(var(--in)); } .dark .modal-content { border-color: hsl(var(--wa)); }
		@keyframes blink-red { 0%,100% { opacity: 1; } 50% { opacity: 0.25; } }
		.blink-red { color: hsl(var(--er)); animation: blink-red .8s linear infinite; }
		.corso-row { height: 60px; }
		.corso-row td { height: 60px; vertical-align: middle; }
		.table-header { height: 50px; }
		.table-header th { height: 50px; vertical-align: middle; }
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
			<a href="corsi.php" class="px-4 py-2 rounded-md text-sm font-medium bg-primary text-primary-content flex items-center gap-2"><i class="fas fa-school"></i> Corsi</a>
			<a href="backup.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-database"></i> Backup</a>
		</nav>
		<div class="ml-auto flex items-center gap-3"><span id="clock" class="font-mono text-sm clock-text">--:--:--</span><span id="themeLabel" class="text-sm font-medium theme-label">Tema:</span><button id="themeToggle" class="p-2 rounded-full hover:bg-base-200"><i class="fas fa-moon text-lg"></i></button></div>
	</header>
	<main class="flex-1 p-6 flex flex-col overflow-hidden">
		<div class="flex items-center mb-4">
			<!-- Sezione sinistra -->
			<div class="flex-1">
				<h2 class="text-2xl font-bold">Gestione Corsi</h2>
				<p class="text-sm text-content/80">Crea e gestisci i corsi di formazione.</p>
			</div>
			
			<!-- Sezione centrale - Sistema di ricerca -->
			<div class="flex-1 flex justify-end">
				<div class="bg-base-200 rounded-lg p-3 flex items-center gap-3">
					<!-- Toggle modalità ricerca -->
					<div class="flex items-center gap-3">
						<span class="text-sm font-medium text-content/80">Anno</span>
						<label class="relative inline-flex items-center cursor-pointer">
							<input type="checkbox" id="searchModeToggle" class="sr-only peer" checked>
							<div class="w-16 h-8 bg-base-300 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-primary/30 rounded-full peer peer-checked:after:translate-x-8 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-base-300 after:border after:rounded-full after:h-7 after:w-7 after:transition-all peer-checked:bg-primary hover:bg-base-300/80"></div>
						</label>
						<span class="text-sm font-medium text-content/80">Range</span>
					</div>
					
					<!-- Input anno singolo -->
					<div id="searchYear" class="search-input hidden">
						<input type="number" id="yearInput" placeholder="<?php echo date('Y'); ?>" min="2020" max="2030" value="<?php echo date('Y'); ?>" class="w-20 px-3 py-2 text-sm bg-base-100 border border-base-300 rounded-md text-content placeholder-content/50 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors">
					</div>
					
					<!-- Input range temporale -->
					<div id="searchRange" class="search-input">
						<div class="flex items-center gap-1">
							<input type="date" id="dateFrom" class="w-32 px-2 py-2 text-sm bg-base-100 border border-base-300 rounded-md text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors">
							<span class="text-xs text-content/60 font-medium">→</span>
							<input type="date" id="dateTo" class="w-32 px-2 py-2 text-sm bg-base-100 border border-base-300 rounded-md text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors">
						</div>
					</div>
					
					<!-- Pulsanti azione -->
					<div class="flex gap-2">
						<button onclick="applyFilter()" class="bg-primary text-primary-content px-3 py-2 rounded-md text-sm font-medium flex items-center gap-2 hover:bg-primary/90 transition-colors">
							<i class="fas fa-search"></i> Cerca
						</button>
						<button onclick="showAllCorsi()" class="bg-info text-info-content px-3 py-2 rounded-md text-sm font-medium flex items-center gap-2 hover:bg-info/90 transition-colors">
							<i class="fas fa-list"></i> Tutti
						</button>
						<button onclick="clearFilter()" class="bg-base-300 text-content px-3 py-2 rounded-md text-sm font-medium flex items-center gap-2 hover:bg-base-300/80 transition-colors">
							<i class="fas fa-times"></i> Reset
						</button>
					</div>
				</div>
			</div>
			
			<!-- Sezione destra -->
			<div class="flex-1 flex justify-end">
				<button onclick="openCorsoModal('nuovo')" class="bg-primary text-primary-content px-4 py-2 rounded-md text-sm font-semibold flex items-center gap-2"><i class="fas fa-plus"></i> Nuovo Corso</button>
			</div>
		</div>
		<div class="bg-base-100 rounded-lg border border-base-300 overflow-hidden" style="height: 350px;">
			<div class="overflow-y-auto h-full">
				<table id="corsiTable" class="w-full text-sm text-left text-content">
					<thead class="bg-base-200 text-xs uppercase text-content/80 sticky top-0 z-10 table-header">
					<tr>
						<th class="px-6 py-3">N.</th>
						<th class="px-6 py-3">ID</th>
						<th class="px-6 py-3">Titolo</th>
						<th class="px-6 py-3">Inizio</th>
						<th class="px-6 py-3">Fine</th>
						<th class="px-6 py-3">Ore totali</th>
						<th class="px-6 py-3">Stato</th>
						<th class="px-6 py-3">Azioni</th>
					</tr>
				</thead>
				<tbody id="corsiTableBody">
					<?php foreach ($corsi as $index => $c): ?>
					<tr class="border-b border-base-200 corso-row" 
						data-year-inizio="<?php echo date('Y', strtotime($c['data_inizio'])); ?>"
						data-year-fine="<?php echo date('Y', strtotime($c['data_fine'])); ?>"
						data-date-inizio="<?php echo $c['data_inizio']; ?>"
						data-date-fine="<?php echo $c['data_fine']; ?>">
						<td class="px-6 py-4"><?php echo $index + 1; ?></td>
						<td class="px-6 py-4"><?php echo htmlspecialchars($c['id']); ?></td>
						<td class="px-6 py-4"><?php echo htmlspecialchars($c['titolo']); ?></td>
						<td class="px-6 py-4"><?php echo date('d/m/Y', strtotime($c['data_inizio'])); ?></td>
						<td class="px-6 py-4"><?php echo date('d/m/Y', strtotime($c['data_fine'])); ?></td>
						<td class="px-6 py-4"><?php echo (int)$c['ore_totali']; ?></td>
						<td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full <?php echo $c['stato']==='Attivo'?'bg-info/20 text-info':($c['stato']==='Completato'?'bg-success/20 text-success':'bg-warning/20 text-warning'); ?>"><?php echo htmlspecialchars($c['stato']); ?></span></td>
						<td class="px-6 py-4"><div class="flex gap-2"><button onclick='viewCorso(<?php echo json_encode($c, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>)' class="text-info p-1 rounded-full hover:bg-info/10" title="Visualizza"><i class="fas fa-eye"></i></button><button onclick='editCorso(<?php echo json_encode($c, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>)' class="text-warning p-1 rounded-full hover:bg-warning/10" title="Modifica"><i class="fas fa-pencil"></i></button><button onclick='manageLezioni(<?php echo (int)$c['id']; ?>)' class="text-success p-1 rounded-full hover:bg-success/10" title="Gestisci Lezioni"><i class="fas fa-calendar-alt"></i></button><button onclick='deleteCorso(<?php echo (int)$c['id']; ?>)' class="text-error p-1 rounded-full hover:bg-error/10" title="Elimina"><i class="fas fa-trash"></i></button></div></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			</div>
		</div>
	</main>
	<footer class="bg-base-100 border-t border-base-300 px-4 md:px-6 py-4 text-center text-sm text-content/80"><p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?> - Versione <?php echo APP_VERSION; ?></p></footer>
	<script>
		const themeToggle=document.getElementById('themeToggle'); const html=document.documentElement; const icon=themeToggle.querySelector('i');
		const savedTheme=localStorage.getItem('theme')||'light'; icon.className=savedTheme==='dark'?'fas fa-sun text-lg':'fas fa-moon text-lg';
		themeToggle.addEventListener('click',()=>{ const isDark=html.classList.contains('dark'); if(isDark){ html.classList.remove('dark'); localStorage.setItem('theme','light'); icon.className='fas fa-moon text-lg'; } else { html.classList.add('dark'); localStorage.setItem('theme','dark'); icon.className='fas fa-sun text-lg'; }});
		function updateHeaderColors(){ const isDark = html.classList.contains('dark'); document.getElementById('themeLabel').style.color = isDark ? 'hsl(var(--b1))' : '#ffffff'; document.getElementById('clock').style.color = isDark ? 'hsl(var(--wa))' : '#1d4ed8'; }
		function tickClock(){ const el=document.getElementById('clock'); const now=new Date(); const hh=String(now.getHours()).padStart(2,'0'); const mm=String(now.getMinutes()).padStart(2,'0'); const ss=String(now.getSeconds()).padStart(2,'0'); el.textContent = `${hh}:${mm}:${ss}`; }
		updateHeaderColors(); tickClock(); setInterval(tickClock,1000); new MutationObserver(updateHeaderColors).observe(document.documentElement,{ attributes:true, attributeFilter:['class'] });

		// Modale generico messaggi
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

		// Modale checkbox di conferma finale
		let __checkConfirmHandler = null;
		function showCheckModal({ title='Conferma finale', message='', checkboxLabel='Confermo di procedere', confirmText='Conferma', cancelText='Annulla', onConfirm=null }){
			const modal = document.getElementById('checkModal');
			document.getElementById('checkModalTitle').textContent = title;
			document.getElementById('checkModalMessage').textContent = message;
			document.getElementById('checkModalLabel').textContent = checkboxLabel;
			const btn = document.getElementById('checkModalOk');
			btn.textContent = confirmText;
			document.getElementById('checkModalCancel').textContent = cancelText;
			document.getElementById('checkConfirm').checked = false;
			btn.classList.add('opacity-50','pointer-events-none'); btn.disabled=true;
			__checkConfirmHandler = onConfirm || null;
			modal.classList.remove('hidden');
		}
		function onCheckConfirmChange(){ const c=document.getElementById('checkConfirm'); const b=document.getElementById('checkModalOk'); if(c.checked){ b.classList.remove('opacity-50','pointer-events-none'); b.disabled=false; } else { b.classList.add('opacity-50','pointer-events-none'); b.disabled=true; } }
		function closeCheckModal(){ document.getElementById('checkModal').classList.add('hidden'); __checkConfirmHandler=null; }
		function handleCheckModalOk(){ if(__checkConfirmHandler){ const cb=__checkConfirmHandler; __checkConfirmHandler=null; closeCheckModal(); cb(); } else { closeCheckModal(); } }

		function openCorsoModal(mode, corso=null){ const m=document.getElementById('modalCorso'); const t=document.getElementById('modalCorsoTitle'); const f=document.getElementById('corsoForm'); f.reset(); document.getElementById('corsoId').value=''; if(mode==='nuovo'){ t.textContent='Nuovo Corso'; } else if(corso){ t.textContent='Modifica Corso'; corsoId.value=corso.id; titolo.value=corso.titolo; descrizione.value=corso.descrizione||''; data_inizio.value=corso.data_inizio; data_fine.value=corso.data_fine; ore_teoria.value=corso.ore_teoria; ore_pratica.value=corso.ore_pratica; ore_totali.value=corso.ore_totali; max_percentuale_assenze.value=corso.max_percentuale_assenze; } m.classList.remove('hidden'); updateTabs(); if(corsoId.value){ enableTab(2,true); enableTab(3,true); loadModuli(); loadIscritti(); loadMaterie(); } else { enableTab(2,false); enableTab(3,false); } switchTab(1); }
		function closeCorsoModal(){ document.getElementById('modalCorso').classList.add('hidden'); }
		// Tabs
		function enableTab(idx, enabled){ const btn=document.querySelector(`[data-tabbtn="${idx}"]`); if(!btn) return; if(enabled){ btn.classList.remove('opacity-50','pointer-events-none'); } else { btn.classList.add('opacity-50','pointer-events-none'); } }
		function switchTab(idx){ document.querySelectorAll('[data-tab]').forEach(el=>{ el.classList.add('hidden'); }); document.querySelectorAll('[data-tabbtn]').forEach(el=>{ el.classList.remove('bg-primary','text-primary-content'); }); const panel=document.querySelector(`[data-tab="${idx}"]`); const btn=document.querySelector(`[data-tabbtn="${idx}"]`); if(panel) panel.classList.remove('hidden'); if(btn) btn.classList.add('bg-primary','text-primary-content'); }
		function isAnagraficaValid(){ const t=(titolo.value||'').trim(); const di=data_inizio.value||''; const df=data_fine.value||''; let te=parseInt(ore_teoria.value||'0',10); let pr=parseInt(ore_pratica.value||'0',10); let mx=parseInt(max_percentuale_assenze.value||'0',10); if(isNaN(te)||te<0) te=0; if(isNaN(pr)||pr<0) pr=0; if(isNaN(mx)||mx<0) mx=0; const tot=te+pr; const maxOk = mx>=0 && mx<=100; return t && di && df && maxOk && tot>0; }
		async function saveAnagraficaIfNeeded(){ if(corsoId.value){ return true; } if(!isAnagraficaValid()){ showAppModal({ type:'warning', title:'Dati mancanti', message:'Compila tutti i campi obbligatori del corso.', suggestion:'Inserisci titolo, date e ore (totali > 0).', confirmText:'OK' }); return false; } let t=parseInt(ore_teoria.value||'0',10); let p=parseInt(ore_pratica.value||'0',10); const tot=t+p; const payload={ titolo:titolo.value.trim(), descrizione:descrizione.value.trim(), data_inizio:data_inizio.value, data_fine:data_fine.value, ore_teoria:t, ore_pratica:p, ore_totali:tot, max_percentuale_assenze:parseInt(max_percentuale_assenze.value||'0',10) }; const r=await fetch('api/create_corso.php',{ method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload)}); const j=await r.json(); if(j.success){ corsoId.value=j.data.id; enableTab(2,true); enableTab(3,true); await loadMaterie(); await loadModuli(); await loadIscritti(); return true; } else { showAppModal({ type:'error', title:'Errore creazione corso', message:j.message||'Impossibile creare il corso', suggestion:'Riprova più tardi o contatta l\'amministratore.' }); return false; } }
		async function tabClick(idx){ if(idx===1){ switchTab(1); return; } if(idx===2){ const ok=await saveAnagraficaIfNeeded(); if(!ok) return; switchTab(2); recomputeModuliProgressFromDOM(); return; } if(idx===3){ const ok=await saveAnagraficaIfNeeded(); if(!ok) return; switchTab(3); recomputeModuliProgressFromDOM(); return; } }
		function updateTabs(){ /* placeholder for future rules */ }
		async function finalSave(){ if(!validateAllBeforeSave()) return; const t=titolo.value.trim(); const di=data_inizio.value; const df=data_fine.value; const tot=parseInt(ore_totali.value||'0',10)||0; const mods=getModulesCount(); const studs=getStudentsCount(); const summary=`Titolo: ${t}\nPeriodo: ${di} → ${df}\nOre totali: ${tot}\nModuli: ${mods}\nIscritti: ${studs}`; showAppModal({ type:'info', title:'Conferma salvataggio', message:'Stai per salvare il corso con i seguenti dati:', suggestion: summary, confirmText:'Continua', cancelText:'Annulla', onConfirm: ()=>{ showCheckModal({ title:'Conferma finale', message:'Spunta la casella per confermare il salvataggio definitivo.', checkboxLabel:'Confermo di voler salvare i dati del corso', confirmText:'Conferma e salva', cancelText:'Annulla', onConfirm: ()=>{ // dati già salvati step-by-step, ricarico
					closeCorsoModal(); window.location.reload(); } }); } }); }
		// Fetch helpers
		function getUsedMateriaIdsFromDOM(){ const rows=document.querySelectorAll('#tbl_moduli tr'); const used=[]; rows.forEach(r=>{ const id=r.getAttribute('data-materia-id'); if(id) used.push(parseInt(id,10)); }); return used; }
		async function loadMaterie(){ return loadMaterieFiltered(); }
		async function loadMaterieFiltered(){ const r=await fetch('api/list_materie.php'); const j=await r.json(); const sel=document.getElementById('mod_materia'); sel.innerHTML='<option value="">Seleziona materia</option>'; if(j.success){ const used=new Set(getUsedMateriaIdsFromDOM()); j.data.forEach(m=>{ if(!used.has(parseInt(m.id,10))){ const o=document.createElement('option'); o.value=m.id; o.textContent=`${m.nome}`; sel.appendChild(o); } }); } }
		async function loadDocentiForMateria(){ const idm=document.getElementById('mod_materia').value||''; const sel=document.getElementById('mod_docente'); sel.innerHTML='<option value="">Seleziona docente</option>'; sel.disabled=!idm; if(!idm) return; const r=await fetch('api/list_docenti_abilitati.php?id_materia='+encodeURIComponent(idm)); const j=await r.json(); if(j.success){ j.data.forEach(d=>{ const o=document.createElement('option'); o.value=d.id; o.textContent=`${d.cognome} ${d.nome}`; sel.appendChild(o); }); } }
		async function loadModuli(){ const idc = document.getElementById('corsoId').value; if(!idc) return; const r=await fetch('api/list_moduli_corso.php?id_corso='+encodeURIComponent(idc)); const j=await r.json(); const tbody=document.getElementById('tbl_moduli'); tbody.innerHTML=''; let somma=0; let count=0; if(j.success){ j.data.forEach(mod=>{ count++; somma += parseInt(mod.ore_previste||'0',10); const tr=document.createElement('tr'); tr.className='border-b border-base-200'; tr.setAttribute('data-materia-id', mod.id_materia); tr.setAttribute('data-docente-id', mod.id_docente); tr.innerHTML=`<td class=\"px-4 py-2\">${mod.materia}</td><td class=\"px-4 py-2\">${mod.docente}</td><td class=\"px-4 py-2\">${mod.ore_previste}</td><td class=\"px-4 py-2\"><button class=\"text-error p-1 rounded hover:bg-error/10\" onclick=\"removeModulo(${mod.id})\" title=\"Elimina\"><i class=\"fas fa-trash\"></i></button></td>`; tbody.appendChild(tr); }); }
		// gestisci scroll oltre 5 elementi
		const wrap=document.getElementById('moduliTableWrap'); if(wrap){ if(count>5){ wrap.style.maxHeight='240px'; wrap.style.overflowY='auto'; } else { wrap.style.maxHeight=''; wrap.style.overflowY=''; } }
		updateModuliProgress(somma, count);
		await loadMaterieFiltered();
		}
		function setBtnToTab3Enabled(enabled){ const b=document.getElementById('btnToTab3'); if(!b) return; if(enabled){ b.classList.remove('opacity-50','pointer-events-none'); b.disabled=false; } else { b.classList.add('opacity-50','pointer-events-none'); b.disabled=true; } }
		function setSaveEnabled(enabled){ const b=document.getElementById('btnFinalSave'); if(!b) return; if(enabled){ b.classList.remove('opacity-50','pointer-events-none'); b.disabled=false; } else { b.classList.add('opacity-50','pointer-events-none'); b.disabled=true; } }
		function updateModuliProgress(somma, count){ const prog=document.getElementById('moduliProgress'); const cnt=document.getElementById('moduliCount'); if(cnt){ cnt.textContent = `Inseriti ${count||0} moduli`; }
			if(!prog) return; const tot = parseInt((document.getElementById('ore_totali').value||'0'),10) || 0; const remaining = tot - (somma||0);
			if(remaining < 0){ prog.className='blink-red font-semibold'; prog.textContent = `${somma} / ${remaining}`; setBtnToTab3Enabled(false); setSaveEnabled(false); return; }
			prog.className='font-semibold'; const green = 'hsl(var(--su))'; const red = 'hsl(var(--er))'; if(remaining === 0){ prog.innerHTML = `<span style=\"color:${green}\">${somma}</span> <span style=\"color:${green}\">/ ${remaining}</span>`; setBtnToTab3Enabled(true); setSaveEnabled(true); } else { prog.innerHTML = `<span style=\"color:${green}\">${somma}</span> <span>/</span> <span style=\"color:${red}\">${remaining}</span>`; setBtnToTab3Enabled(false); setSaveEnabled(false); } }
		function recomputeModuliProgressFromDOM(){ let somma=0; const rows=[...document.querySelectorAll('#tbl_moduli tr')]; rows.forEach(r=>{ const td=r.querySelectorAll('td'); if(td[2]){ const v=parseInt((td[2].textContent||'0').trim(),10); if(!isNaN(v)) somma+=v; } }); updateModuliProgress(somma, rows.length); }
		function getStudentsCount(){ return document.querySelectorAll('#tbl_iscritti tr').length; }
		function getModulesCount(){ return document.querySelectorAll('#tbl_moduli tr').length; }
		function getRemainingHours(){ const prog=document.getElementById('moduliProgress'); if(!prog) return null; // better compute fresh
			let somma=0; document.querySelectorAll('#tbl_moduli tr').forEach(r=>{ const td=r.querySelectorAll('td'); if(td[2]){ const v=parseInt((td[2].textContent||'0').trim(),10); if(!isNaN(v)) somma+=v; } }); const tot=parseInt((document.getElementById('ore_totali').value||'0'),10)||0; return tot - somma; }
		function validateAllBeforeSave(){ if(!isAnagraficaValid()){ showAppModal({ type:'warning', title:'Dati corso incompleti', message:'Completa tutti i campi dell\'Anagrafica.', suggestion:'Titolo, date, ore e max % assenze studenti.' }); return false; } const rem=getRemainingHours(); if(rem===null || rem!==0){ showAppModal({ type:'warning', title:'Ore moduli non coerenti', message:'Le ore dei moduli non corrispondono alle ore totali del corso.', suggestion:'Aggiungi o rimuovi moduli fino a raggiungere 0 ore rimanenti.' }); return false; } const modCount=getModulesCount(); if(modCount<=0){ showAppModal({ type:'warning', title:'Nessun modulo', message:'Devi inserire almeno un modulo.' }); return false; } const studCount=getStudentsCount(); if(studCount<5){ showAppModal({ type:'warning', title:'Troppi pochi iscritti', message:'Devi selezionare almeno 5 studenti.' }); return false; } return true; }
		async function loadIscritti(){ const idc = document.getElementById('corsoId').value; if(!idc) return; const r=await fetch('api/list_iscritti_corso.php?id_corso='+encodeURIComponent(idc)); const j=await r.json(); const tbody=document.getElementById('tbl_iscritti'); tbody.innerHTML=''; let count=0; if(j.success){ j.data.forEach(iscr=>{ count++; const tr=document.createElement('tr'); tr.className='border-b border-base-200'; tr.innerHTML=`<td class=\"px-4 py-2\">${iscr.cognome} ${iscr.nome}</td><td class=\"px-4 py-2\">${iscr.email||''}</td><td class=\"px-4 py-2\"><button class=\"text-error p-1 rounded hover:bg-error/10\" onclick=\"removeIscritto(${iscr.id})\" title=\"Rimuovi\"><i class=\"fas fa-trash\"></i></button></td>`; tbody.appendChild(tr); }); }
		// aggiorna contatore
		const cnt = document.getElementById('iscrittiCount'); if(cnt){ cnt.textContent = `Iscritti ${count} iscritti:`; }
		// gestisci scroll oltre 5 elementi
		const wrap=document.getElementById('iscrittiTableWrap'); if(wrap){ if(count>5){ wrap.style.maxHeight='240px'; wrap.style.overflowY='auto'; } else { wrap.style.maxHeight=''; wrap.style.overflowY=''; } }
		await loadStudentiDisponibili(); }
		async function loadStudentiDisponibili(){ const idc = document.getElementById('corsoId').value; const sel=document.getElementById('ins_studente'); if(!idc){ sel.innerHTML='<option value="">Salva anagrafica prima</option>'; sel.disabled=true; return; } sel.disabled=false; const r=await fetch('api/list_studenti_disponibili.php?id_corso='+encodeURIComponent(idc)); const j=await r.json(); sel.innerHTML='<option value="">Seleziona studente</option>'; if(j.success){ j.data.forEach(s=>{ const o=document.createElement('option'); o.value=s.id; o.textContent=`${s.cognome} ${s.nome}`; sel.appendChild(o); }); } }
		// Azioni
		function recalcOre(){ const tRaw=ore_teoria.value; const pRaw=ore_pratica.value; let t=parseInt(tRaw||'0',10); let p=parseInt(pRaw||'0',10); if(isNaN(t) || t<0) t=0; if(isNaN(p) || p<0) p=0; ore_teoria.value = t; ore_pratica.value = p; ore_totali.value = t + p; // aggiorna progress moduli
			recomputeModuliProgressFromDOM(); }
		async function saveCorso(e){ e.preventDefault(); const id=corsoId.value?parseInt(corsoId.value,10):null; let t=parseInt(ore_teoria.value||'0',10); let p=parseInt(ore_pratica.value||'0',10); if(isNaN(t) || t<0) t=0; if(isNaN(p) || p<0) p=0; const tot=t+p; ore_totali.value=tot; if(tot<=0){ showAppModal({ type:'warning', title:'Ore totali non valide', message:'Le ore totali devono essere maggiori di zero.', suggestion:'Imposta ore teoria e/o pratica in modo che la somma sia > 0.' }); return; } const data={ titolo:titolo.value.trim(), descrizione:descrizione.value.trim(), data_inizio:data_inizio.value, data_fine:data_fine.value, ore_teoria:t, ore_pratica:p, ore_totali:tot, max_percentuale_assenze:parseInt(max_percentuale_assenze.value||'0',10) }; const url=id?'api/update_corso.php':'api/create_corso.php'; if(id) data.id=id; const r=await fetch(url,{ method:id?'PUT':'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(data)}); const j=await r.json(); if(j.success){ if(!id){ corsoId.value=j.data.id; } enableTab(2,true); enableTab(3,true); await loadMaterie(); await loadModuli(); await loadIscritti(); switchTab(2); } else { showAppModal({ type:'error', title:'Errore salvataggio', message:j.message||'Impossibile salvare il corso', suggestion:'Riprova o contatta l\'amministratore.' }); } }
		async function addModulo(){ const idc=corsoId.value; const idm=document.getElementById('mod_materia').value; const idd=document.getElementById('mod_docente').value; const ore=parseInt(document.getElementById('mod_ore').value||'0',10); if(!idc){ showAppModal({ type:'warning', title:'Anagrafica non salvata', message:'Salva prima l\'anagrafica del corso.', confirmText:'OK' }); return; } if(!idm||!idd||!ore){ showAppModal({ type:'warning', title:'Dati modulo incompleti', message:'Seleziona materia, docente e ore previste.', confirmText:'OK' }); return; } const r=await fetch('api/add_modulo_corso.php',{ method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ id_corso:parseInt(idc,10), id_materia:parseInt(idm,10), id_docente:parseInt(idd,10), ore_previste:ore })}); const j=await r.json(); if(j.success){ document.getElementById('mod_materia').value=''; document.getElementById('mod_docente').innerHTML='<option value="">Seleziona docente</option>'; document.getElementById('mod_docente').disabled=true; document.getElementById('mod_ore').value=''; await loadModuli(); } else { showAppModal({ type:'error', title:'Errore aggiunta modulo', message:j.message||'Impossibile aggiungere il modulo', suggestion:'Controlla che le ore totali non vengano superate e che il docente sia abilitato.' }); }
		}
		async function removeModulo(id){ showAppModal({ type:'warning', title:'Conferma eliminazione', message:'Eliminare il modulo selezionato?', cancelText:'Annulla', confirmText:'Elimina', onConfirm: async ()=>{ const r=await fetch('api/delete_modulo_corso.php',{ method:'DELETE', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ id })}); const j=await r.json(); if(j.success){ await loadModuli(); } else { showAppModal({ type:'error', title:'Errore eliminazione modulo', message:j.message||'Impossibile eliminare il modulo', suggestion:'Rimuovi eventuali lezioni collegate o contatta l\'amministratore.' }); } } }); }
		async function addIscritto(){ const idc=corsoId.value; const ids=document.getElementById('ins_studente').value; if(!ids){ showAppModal({ type:'warning', title:'Selezione studente', message:'Seleziona uno studente da iscrivere.' }); return; } const r=await fetch('api/add_iscritto_corso.php',{ method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ id_corso:parseInt(idc,10), id_studente:parseInt(ids,10) })}); const j=await r.json(); if(j.success){ await loadIscritti(); } else { showAppModal({ type:'error', title:'Errore iscrizione', message:j.message||'Impossibile iscrivere lo studente', suggestion:'Verifica che non abbia sovrapposizioni con altri corsi attivi.' }); } }
		async function removeIscritto(id){ showAppModal({ type:'warning', title:'Conferma rimozione', message:'Rimuovere lo studente dal corso?', cancelText:'Annulla', confirmText:'Rimuovi', onConfirm: async ()=>{ const r=await fetch('api/delete_iscritto_corso.php',{ method:'DELETE', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ id })}); const j=await r.json(); if(j.success){ await loadIscritti(); } else { showAppModal({ type:'error', title:'Errore rimozione', message:j.message||'Impossibile rimuovere lo studente' }); } } }); }
		// Azioni riga tabella corsi
		function viewCorso(c){ 
			const dataInizio = new Date(c.data_inizio).toLocaleDateString('it-IT');
			const dataFine = new Date(c.data_fine).toLocaleDateString('it-IT');
			const summary = `Titolo: ${c.titolo} | Periodo: ${dataInizio} → ${dataFine} | Ore totali: ${c.ore_totali} | Max % assenze studenti: ${c.max_percentuale_assenze}`; 
			showAppModal({ type:'info', title:'Dettagli corso', message: summary, confirmText:'Chiudi' }); 
		}
		function editCorso(c){ openCorsoModal('mod', c); }
		function manageLezioni(corsoId){ window.location.href = 'lezioni.php?corso_id=' + corsoId; }
		async function deleteCorso(id){ showAppModal({ type:'warning', title:'Conferma eliminazione corso', message:'Eliminare definitivamente il corso selezionato?', cancelText:'Annulla', confirmText:'Elimina', onConfirm: async ()=>{ const r=await fetch('api/delete_corso.php',{ method:'DELETE', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ id })}); const j=await r.json(); if(j.success){ window.location.reload(); } else { showAppModal({ type:'error', title:'Errore eliminazione corso', message:j.message||'Impossibile eliminare il corso', suggestion:'Assicurati che non esistano moduli o lezioni collegate.' }); } } }); }
		
		// Sistema di ricerca corsi
		document.addEventListener('DOMContentLoaded', function() {
			const searchModeToggle = document.getElementById('searchModeToggle');
			const searchYear = document.getElementById('searchYear');
			const searchRange = document.getElementById('searchRange');
			
			// Imposta modalità "Range" di default (toggle attivo = Range)
			searchModeToggle.checked = true;
			searchYear.classList.add('hidden');
			searchRange.classList.remove('hidden');
			
			// Imposta range di default: anno precedente a anno corrente
			const currentYear = new Date().getFullYear();
			const previousYear = currentYear - 1;
			document.getElementById('dateFrom').value = `${previousYear}-01-01`;
			document.getElementById('dateTo').value = `${currentYear}-12-31`;
			
			// Gestione cambio modalità ricerca
			searchModeToggle.addEventListener('change', function() {
				console.log('Toggle cambiato:', this.checked ? 'Range' : 'Anno');
				
				if (this.checked) {
					// Toggle attivo = Range
					searchYear.classList.add('hidden');
					searchRange.classList.remove('hidden');
					console.log('Modalità Range attivata');
				} else {
					// Toggle spento = Anno
					searchYear.classList.remove('hidden');
					searchRange.classList.add('hidden');
					console.log('Modalità Anno attivata');
				}
				
				// Applica il filtro
				applyFilter();
			});
			
			// Applica automaticamente il filtro range al caricamento
			applyFilter();
		});
		
		function applyFilter() {
			const searchModeToggle = document.getElementById('searchModeToggle');
			const searchMode = searchModeToggle.checked ? 'range' : 'year';
			const rows = document.querySelectorAll('.corso-row');
			
			rows.forEach(row => {
				let show = false;
				
				if (searchMode === 'year') {
					const yearInput = document.getElementById('yearInput').value;
					if (yearInput) {
						const yearInizio = parseInt(row.dataset.yearInizio);
						const yearFine = parseInt(row.dataset.yearFine);
						const searchYear = parseInt(yearInput);
						
						// Mostra se il corso inizia o finisce nell'anno specificato
						show = (yearInizio === searchYear || yearFine === searchYear);
					} else {
						show = true; // Se non c'è input, mostra tutto
					}
				} else if (searchMode === 'range') {
					const dateFrom = document.getElementById('dateFrom').value;
					const dateTo = document.getElementById('dateTo').value;
					
					if (dateFrom && dateTo) {
						const corsoInizio = row.dataset.dateInizio;
						const corsoFine = row.dataset.dateFine;
						
						// Converti le date in oggetti Date per confronti più precisi
						const dateFromObj = new Date(dateFrom);
						const dateToObj = new Date(dateTo);
						const corsoInizioObj = new Date(corsoInizio);
						const corsoFineObj = new Date(corsoFine);
						
						// Debug: log per verificare i dati
						console.log('Range check:', {
							corsoInizio,
							corsoFine,
							dateFrom,
							dateTo,
							corsoInizioObj: corsoInizioObj.toISOString(),
							corsoFineObj: corsoFineObj.toISOString(),
							dateFromObj: dateFromObj.toISOString(),
							dateToObj: dateToObj.toISOString(),
							condizione1: corsoInizioObj <= dateToObj,
							condizione2: corsoFineObj >= dateFromObj
						});
						
						// Mostra se il corso si sovrappone al range selezionato
						// Un corso si sovrappone se: inizia prima o alla fine del range E finisce dopo o all'inizio del range
						show = (corsoInizioObj <= dateToObj && corsoFineObj >= dateFromObj);
					} else {
						show = true; // Se non ci sono date, mostra tutto
					}
				}
				
				row.style.display = show ? '' : 'none';
			});
			
			// Debug: conta le righe visibili
			const visibleRows = document.querySelectorAll('.corso-row:not([style*="display: none"])');
			console.log(`Righe visibili: ${visibleRows.length} su ${rows.length} totali`);
			
			// Aggiorna numerazione
			updateRowNumbers();
		}
		
		function showAllCorsi() {
			const rows = document.querySelectorAll('.corso-row');
			rows.forEach((row, index) => {
				row.style.display = '';
				// Debug: mostra i data attributes di ogni riga
				console.log(`Corso ${index + 1}:`, {
					yearInizio: row.dataset.yearInizio,
					yearFine: row.dataset.yearFine,
					dateInizio: row.dataset.dateInizio,
					dateFine: row.dataset.dateFine
				});
			});
			
			// Debug: conta le righe visibili
			console.log(`Mostrati tutti i corsi: ${rows.length} totali`);
			
			updateRowNumbers();
		}
		
		function clearFilter() {
			// Reset al range di default: anno precedente a anno corrente
			const currentYear = new Date().getFullYear();
			const previousYear = currentYear - 1;
			document.getElementById('yearInput').value = currentYear;
			document.getElementById('dateFrom').value = `${previousYear}-01-01`;
			document.getElementById('dateTo').value = `${currentYear}-12-31`;
			
			// Reset modalità a "Range"
			document.getElementById('searchModeToggle').checked = true;
			document.getElementById('searchYear').classList.add('hidden');
			document.getElementById('searchRange').classList.remove('hidden');
			
			// Applica il filtro range
			applyFilter();
		}
		
		function updateRowNumbers() {
			const visibleRows = document.querySelectorAll('.corso-row:not([style*="display: none"])');
			visibleRows.forEach((row, index) => {
				const numberCell = row.querySelector('td:first-child');
				if (numberCell) {
					numberCell.textContent = index + 1;
				}
			});
		}
	</script>
	<!-- Modali -->
	<div id="modalCorso" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden"><div class="flex items-center justify-center min-h-screen p-2"><div class="bg-base-100 rounded-lg shadow-xl w-full max-w-4xl modal-content">
		<div class="p-3 border-b border-base-300 flex justify-between items-center"><h2 id="modalCorsoTitle" class="text-lg font-bold">Nuovo Corso</h2><button onclick="closeCorsoModal()" class="text-2xl leading-none p-1 rounded-full hover:bg-base-200">&times;</button></div>
		<div class="px-3 pt-3">
			<div class="flex gap-2 mb-3">
				<button type="button" data-tabbtn="1" onclick="tabClick(1)" class="px-3 py-1.5 rounded-md text-sm font-semibold hover:bg-base-200">Anagrafica</button>
				<button type="button" data-tabbtn="2" onclick="tabClick(2)" class="px-3 py-1.5 rounded-md text-sm font-semibold hover:bg-base-200 opacity-50 pointer-events-none">Inserimento moduli</button>
				<button type="button" data-tabbtn="3" onclick="tabClick(3)" class="px-3 py-1.5 rounded-md text-sm font-semibold hover:bg-base-200 opacity-50 pointer-events-none">Iscrizioni studenti</button>
			</div>
		</div>
		<div data-tab="1" class="p-4" >
			<form id="corsoForm" onsubmit="return false"><div class="space-y-3"><input type="hidden" id="corsoId">
				<div class="grid grid-cols-1 md:grid-cols-3 gap-3">
					<div><label class="block text-sm font-medium mb-1">Codice</label><input id="codice" type="text" class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div>
					<div class="md:col-span-2"><label class="block text-sm font-medium mb-1">Titolo *</label><input id="titolo" type="text" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div>
				</div>
				<div><label class="block text-sm font-medium mb-1">Descrizione</label><textarea id="descrizione" rows="2" class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></textarea></div>
				<div class="grid grid-cols-1 md:grid-cols-2 gap-3">
					<div><label class="block text-sm font-medium mb-1">Data inizio *</label><input id="data_inizio" type="date" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div>
					<div><label class="block text-sm font-medium mb-1">Data fine *</label><input id="data_fine" type="date" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
					<div class="w-32"><label class="block text-sm font-medium mb-1">Ore teoria *</label><input id="ore_teoria" type="number" min="0" step="1" value="0" oninput="recalcOre()" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div>
					<div class="w-32"><label class="block text-sm font-medium mb-1">Ore pratica *</label><input id="ore_pratica" type="number" min="0" step="1" value="0" oninput="recalcOre()" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div>
					<div class="w-32"><label class="block text-sm font-medium mb-1">Ore totali</label><input id="ore_totali" type="number" min="0" step="1" value="0" readonly class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div>
					<div class="w-32"><label class="block text-sm font-medium mb-1">Max % assenze studenti*</label><input id="max_percentuale_assenze" type="number" min="0" max="100" step="1" value="0" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div>
				</div>
			</div></form>
			<div class="mt-3 flex justify-end"><button type="button" class="px-3 py-2 rounded-md text-sm font-semibold bg-info text-info-content" onclick="tabClick(2)">Prosegui ai moduli <i class="fas fa-arrow-right"></i></button></div>
		</div>
		<div data-tab="2" class="p-4 hidden">
			<div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end mb-2">
				<div><label class="block text-sm font-medium mb-1">Materia *</label><select id="mod_materia" class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm" onchange="loadDocentiForMateria()"></select></div>
				<div><label class="block text-sm font-medium mb-1">Docente *</label><select id="mod_docente" disabled class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"><option value="">Seleziona docente</option></select></div>
				<div><label class="block text-sm font-medium mb-1">Ore previste *</label><input id="mod_ore" type="number" min="1" step="1" class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div>
				<div class="flex"><button onclick="addModulo()" class="self-end bg-primary text-primary-content px-4 py-2 rounded-md text-sm font-semibold w-full md:w-auto"><i class="fas fa-plus"></i> Aggiungi</button></div>
			</div>
			<div class="text-sm mb-2 flex items-center justify-between"><span id="moduliProgress" class="font-semibold">0 h / 0 h</span><span id="moduliCount" class="text-content/80">Inseriti 0 moduli</span></div>
			<div id="moduliTableWrap" class="bg-base-100 rounded border border-base-300">
				<table class="w-full text-sm text-left text-content"><thead class="bg-base-200 text-xs uppercase text-content/80" style="position: sticky; top: 0; z-index: 10;"><tr><th class="px-3 py-2">Materia</th><th class="px-3 py-2">Docente</th><th class="px-3 py-2">Ore</th><th class="px-3 py-2">Azioni</th></tr></thead><tbody id="tbl_moduli"></tbody></table>
			</div>
			<div class="mt-3 flex justify-between"><button type="button" class="px-3 py-2 rounded-md text-sm font-semibold hover:bg-base-200" onclick="tabClick(1)"><i class="fas fa-arrow-left"></i> Indietro</button><button id="btnToTab3" type="button" class="px-3 py-2 rounded-md text-sm font-semibold bg-info text-info-content opacity-50 pointer-events-none" onclick="tabClick(3)" disabled>Avanti <i class="fas fa-arrow-right"></i></button></div>
		</div>
		<div data-tab="3" class="p-4 hidden">
			<div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end mb-3">
				<div class="md:col-span-2"><label class="block text-sm font-medium mb-1">Studente *</label><select id="ins_studente" class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></select></div>
				<div class="flex"><button onclick="addIscritto()" class="self-end bg-primary text-primary-content px-4 py-2 rounded-md text-sm font-semibold w-full md:w-auto"><i class="fas fa-user-plus"></i> Iscrivi</button></div>
			</div>
			<div class="text-sm mb-2 text-right"><span id="iscrittiCount" class="font-semibold">Iscritti 0 iscritti:</span></div>
			<div id="iscrittiTableWrap" class="bg-base-100 rounded border border-base-300 ml-auto md:w-2/3">
				<table class="w-full text-sm text-left text-content"><tbody id="tbl_iscritti"></tbody></table>
			</div>
			<div class="mt-3 flex justify-between"><button type="button" class="px-3 py-2 rounded-md text-sm font-semibold hover:bg-base-200" onclick="tabClick(2)"><i class="fas fa-arrow-left"></i> Indietro</button><div class="flex gap-2"><button type="button" class="px-3 py-2 rounded-md text-sm font-semibold bg-base-200 hover:bg-base-300" onclick="closeCorsoModal()">Annulla</button><button id="btnFinalSave" type="button" class="px-3 py-2 rounded-md text-sm font-semibold bg-success text-success-content opacity-50 pointer-events-none" onclick="finalSave()" disabled><i class="fas fa-check"></i> Salva</button></div></div>
		</div>
	</div></div></div>
	<div id="modalConfermaEliminaCorso" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden"><div class="flex items-center justify-center min-h-screen p-4"><div class="bg-base-100 rounded-lg shadow-xl w-full max-w-md modal-content"><div class="p-6"><h3 class="text-lg font-bold text-error">Conferma Eliminazione</h3><p class="mt-2 text-sm text-content/80">Eliminare il corso selezionato? <strong>Operazione irreversibile.</strong></p></div><div class="p-4 bg-base-200/50 flex justify-end gap-2"><button onclick="closeDeleteCorsoModal()" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Annulla</button><button onclick="confirmDeleteCorso()" class="bg-error text-error-content px-4 py-2 rounded-md text-sm font-semibold">Elimina</button></div></div></div></div>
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
	<div id="checkModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
		<div class="flex items-center justify-center min-h-screen p-4">
			<div class="bg-base-100 rounded-lg shadow-xl w-full max-w-md modal-content">
				<div class="p-4 border-b border-base-300"><h3 id="checkModalTitle" class="text-lg font-bold">Conferma finale</h3></div>
				<div class="p-4 space-y-3">
					<p id="checkModalMessage" class="text-sm"></p>
					<label class="flex items-center gap-2 text-sm"><input id="checkConfirm" type="checkbox" onchange="onCheckConfirmChange()"><span id="checkModalLabel">Confermo</span></label>
				</div>
				<div class="p-3 bg-base-200/50 flex justify-end gap-2">
					<button id="checkModalCancel" onclick="closeCheckModal()" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Annulla</button>
					<button id="checkModalOk" onclick="handleCheckModalOk()" class="bg-success text-success-content px-4 py-2 rounded-md text-sm font-semibold">Conferma</button>
				</div>
			</div>
		</div>
	</div>
</body>
</html>

