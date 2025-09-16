<?php
require_once 'includes/config.php';

// Recupera tutte le materie
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT id, codice, nome, descrizione, tipologia, created_at, updated_at FROM materie ORDER BY nome ASC");
    $materie = $stmt->fetchAll();
} catch (Exception $e) {
    $materie = [];
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionale - Materie</title>
    <?php $localCss=__DIR__.'/assets/app.css'; $useLocalCss=file_exists($localCss)&&filesize($localCss)>10000; ?>
    <?php if ($useLocalCss): ?>
    <link rel="stylesheet" href="assets/app.css">
    <?php else: ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bgr: 0 0% 100%;
            --content: 240 10% 3.9%;
            --p: 240 5.9% 10%;
            --pc: 0 0% 98%;
            --s: 240 4.8% 95.9%;
            --sc: 240 5.9% 10%;
            --a: 240 3.7% 15.9%;
            --ac: 0 0% 98%;
            --n: 240 3.7% 15.9%;
            --nc: 0 0% 98%;
            --b1: 0 0% 100%;
            --b2: 240 5.9% 90%;
            --b3: 240 5% 85%;
            --in: 199 98% 48%;
            --inc: 0 0% 100%;
            --su: 142 71% 45%;
            --suc: 0 0% 100%;
            --wa: 43 96% 56%;
            --wac: 240 5.9% 10%;
            --er: 0 84% 60%;
            --erc: 0 0% 100%;
        }

        .dark {
            --bgr: 240 10% 3.9%;
            --content: 0 0% 98%;
            --p: 0 0% 98%;
            --pc: 240 5.9% 10%;
            --s: 240 3.7% 15.9%;
            --sc: 0 0% 98%;
            --a: 240 4.8% 95.9%;
            --ac: 240 5.9% 10%;
            --n: 240 3.7% 15.9%;
            --nc: 0 0% 98%;
            --b1: 240 10% 3.9%;
            --b2: 240 3.7% 20%;
            --b3: 240 5% 30%;
            --in: 199 98% 48%;
            --inc: 0 0% 100%;
            --su: 142 71% 45%;
            --suc: 0 0% 100%;
            --wa: 43 96% 56%;
            --wac: 240 5.9% 10%;
            --er: 0 84% 60%;
            --erc: 0 0% 100%;
        }

        body {
            background-color: hsl(var(--bgr));
            color: hsl(var(--content));
        }

        .bg-base-100 { background-color: hsl(var(--b1)); }
        .bg-base-200 { background-color: hsl(var(--b2)); }
        .bg-base-300 { background-color: hsl(var(--b3)); }
        .bg-primary { background-color: hsl(var(--p)); }
        .bg-success { background-color: hsl(var(--su)); }
        .bg-warning { background-color: hsl(var(--wa)); }
        .bg-error { background-color: hsl(var(--er)); }
        .bg-info { background-color: hsl(var(--in)); }

        .text-primary-content { color: hsl(var(--pc)); }
        .text-success-content { color: hsl(var(--suc)); }
        .text-warning-content { color: hsl(var(--wac)); }
        .text-error-content { color: hsl(var(--erc)); }
        .text-info-content { color: hsl(var(--inc)); }
        .text-content { color: hsl(var(--content)); }

        .border-base-300 { border-color: hsl(var(--b3)); }
        .border-info { border-color: hsl(var(--in)); }
        .border-warning { border-color: hsl(var(--wa)); }

        .hover\:bg-base-200:hover { background-color: hsl(var(--b2)); }
        .hover\:bg-base-200\/50:hover { background-color: hsl(var(--b2) / 0.5); }

        /* Stili tabella personalizzati */
        .table-container {
            max-height: 70vh;
            overflow-y: auto;
        }

        .table-header {
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table-row:nth-child(even) {
            background-color: hsl(var(--b2) / 0.3);
        }

        .table-row:hover {
            background-color: hsl(var(--b2) / 0.5);
        }

        /* Stili modal personalizzati */
        .modal-overlay {
            backdrop-filter: blur(4px);
        }

        /* Perimetro modali: blu in chiaro, giallo in scuro */
        .modal-content { border:4px solid hsl(var(--in)); }
        .dark .modal-content { border-color: hsl(var(--wa)); }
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
        <div class="flex items-center gap-2 shrink-0"><i class="fas fa-graduation-cap text-2xl text-primary"></i><h1 class="text-xl font-bold">Gestionale Agorà</h1></div>
        <nav class="flex items-center gap-3 overflow-x-auto ml-10">
            <a href="index.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-home"></i> Dashboard</a>
            <a href="materie.php" class="px-4 py-2 rounded-md text-sm font-medium bg-primary text-primary-content flex items-center gap-2"><i class="fas fa-book"></i> Materie</a>
            <a href="docenti.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-chalkboard-teacher"></i> Docenti</a>
            <a href="studenti.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-users"></i> Studenti</a>
            <a href="corsi.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-school"></i> Corsi</a>
            <a href="backup.php" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-base-200 flex items-center gap-2"><i class="fas fa-database"></i> Backup</a>
        </nav>
        <div class="ml-auto flex items-center gap-3">
            <span id="clock" class="font-mono text-sm clock-text">--:--:--</span>
            <span id="themeLabel" class="text-sm font-medium theme-label">Tema:</span>
            <button id="themeToggle" class="p-2 rounded-full hover:bg-base-200"><i class="fas fa-moon text-lg"></i></button>
        </div>
    </header>

    <main class="flex-1 p-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-2xl font-bold">Anagrafica Materie</h2>
                <p class="text-sm text-content/80">Definisci le materie di insegnamento, teoriche e pratiche.</p>
            </div>
            <button onclick="openModal('nuova')" class="bg-primary text-primary-content px-4 py-2 rounded-md text-sm font-semibold flex items-center gap-2"><i class="fas fa-plus"></i> Nuova Materia</button>
        </div>
        <div class="bg-base-100 rounded-lg border border-base-300" style="max-height:70vh;overflow-y:auto;">
            <table class="w-full text-sm text-left text-content">
                <thead class="bg-base-200 text-xs uppercase text-content/80" style="position:sticky;top:0;z-index:10;">
                    <tr>
                        <th class="px-6 py-3">N.</th>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Codice</th>
                        <th class="px-6 py-3">Nome Materia</th>
                        <th class="px-6 py-3">Tipologia</th>
                        <th class="px-6 py-3">Descrizione</th>
                        <th class="px-6 py-3">Azioni</th>
                    </tr>
                </thead>
                <tbody id="materieTableBody">
                    <?php foreach ($materie as $index => $materia): ?>
                    <tr class="border-b border-base-200">
                        <td class="px-6 py-4"><?php echo $index + 1; ?></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars($materia['id']); ?></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars($materia['codice']); ?></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars($materia['nome']); ?></td>
                        <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full <?php echo $materia['tipologia'] === 'Teoria' ? 'bg-info/20 text-info' : 'bg-success/20 text-success'; ?>"><?php echo htmlspecialchars($materia['tipologia']); ?></span></td>
                        <td class="px-6 py-4 max-w-xs truncate" title="<?php echo htmlspecialchars($materia['descrizione']); ?>"><?php echo htmlspecialchars($materia['descrizione'] ?: '-'); ?></td>
                        <td class="px-6 py-4"><div class="flex gap-2"><button onclick="viewMateria(<?php echo $materia['id']; ?>)" class="text-info p-1 rounded-full hover:bg-info/10" title="Visualizza"><i class="fas fa-eye"></i></button><button onclick="editMateria(<?php echo $materia['id']; ?>)" class="text-warning p-1 rounded-full hover:bg-warning/10" title="Modifica"><i class="fas fa-pencil"></i></button><button onclick="deleteMateria(<?php echo $materia['id']; ?>)" class="text-error p-1 rounded-full hover:bg-error/10" title="Elimina"><i class="fas fa-trash"></i></button></div></td>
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
        let currentMateriaId = null; let allMaterie = <?php echo json_encode($materie); ?>;
        function openModal(type, materia) { const m=document.getElementById('modalMateria'); const t=document.getElementById('modalTitle'); const f=document.getElementById('materiaForm'); if(type==='nuova'){ t.textContent='Nuova Materia'; f.reset(); currentMateriaId=null; } else if(type==='modifica' && materia){ t.textContent='Modifica Materia'; currentMateriaId=materia.id; document.getElementById('materiaId').value=materia.id; document.getElementById('codice').value=materia.codice; document.getElementById('nome').value=materia.nome; document.getElementById('tipologia').value=materia.tipologia; document.getElementById('descrizione').value=materia.descrizione||''; } m.classList.remove('hidden'); }
        function closeModal(){ document.getElementById('modalMateria').classList.add('hidden'); }
        function openDeleteModal(id){ currentMateriaId=id; document.getElementById('modalConfermaElimina').classList.remove('hidden'); }
        function closeDeleteModal(){ document.getElementById('modalConfermaElimina').classList.add('hidden'); }
        async function saveMateria(e){ e.preventDefault(); const d={ codice:e.target.codice.value, nome:e.target.nome.value, tipologia:e.target.tipologia.value, descrizione:e.target.descrizione.value }; const url=currentMateriaId?'api/update_materia.php':'api/create_materia.php'; if(currentMateriaId) d.id=currentMateriaId; const r=await fetch(url,{ method: currentMateriaId?'PUT':'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(d)}); const j=await r.json(); if(j.success){ closeModal(); location.reload(); } else { alert('Errore: '+j.message); }}
        function viewMateria(id){ const m=allMaterie.find(x=>x.id==id); if(m){ alert(`Materia: ${m.nome}\nCodice: ${m.codice}\nTipologia: ${m.tipologia}\nDescrizione: ${m.descrizione||'Nessuna descrizione'}`); }}
        function editMateria(id){ const m=allMaterie.find(x=>x.id==id); if(m) openModal('modifica',m); }
        function deleteMateria(id){ openDeleteModal(id); }
        async function confirmDelete(){ if(!currentMateriaId) return; const r=await fetch('api/delete_materia.php',{ method:'DELETE', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ id: currentMateriaId })}); const j=await r.json(); if(j.success){ closeDeleteModal(); location.reload(); } else { alert('Errore: '+j.message); }}
        function updateThemeIcon(theme) {
            if (theme === 'light') {
                icon.className = 'fas fa-moon text-lg';
            } else {
                icon.className = 'fas fa-sun text-lg';
            }
        }
        function updateHeaderColors(){ const isDark = html.classList.contains('dark'); document.getElementById('themeLabel').style.color = isDark ? 'hsl(var(--b1))' : '#ffffff'; document.getElementById('clock').style.color = isDark ? 'hsl(var(--wa))' : '#1d4ed8'; }
        function tickClock(){ const el=document.getElementById('clock'); const now=new Date(); const hh=String(now.getHours()).padStart(2,'0'); const mm=String(now.getMinutes()).padStart(2,'0'); const ss=String(now.getSeconds()).padStart(2,'0'); el.textContent = `${hh}:${mm}:${ss}`; }
        updateHeaderColors(); tickClock(); setInterval(tickClock,1000);
        new MutationObserver(updateHeaderColors).observe(document.documentElement,{ attributes:true, attributeFilter:['class'] });

        // Modal Functions
    </script>
    <!-- Modals -->
    <div id="modalMateria" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden"><div class="flex items-center justify-center min-h-screen p-4"><div class="bg-base-100 rounded-lg shadow-xl w-full max-w-2xl modal-content"><div class="p-4 border-b border-base-300 flex justify-between items-center"><h2 id="modalTitle" class="text-xl font-bold">Nuova Materia</h2><button onclick="closeModal()" class="text-2xl leading-none p-1 rounded-full hover:bg-base-200">&times;</button></div><form id="materiaForm" onsubmit="saveMateria(event)"><div class="p-6 space-y-4"><input type="hidden" id="materiaId" name="id"><div class="grid grid-cols-1 md:grid-cols-2 gap-4"><div><label class="block text-sm font-medium mb-1">Codice Materia *</label><input type="text" id="codice" name="codice" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div><div><label class="block text-sm font-medium mb-1">Nome Materia *</label><input type="text" id="nome" name="nome" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></div></div><div><label class="block text-sm font-medium mb-1">Tipologia *</label><select id="tipologia" name="tipologia" required class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"><option value="Teoria">Teoria</option><option value="Pratica">Pratica</option></select></div><div><label class="block text-sm font-medium mb-1">Descrizione</label><textarea id="descrizione" name="descrizione" rows="3" class="w-full bg-base-200 border border-base-300 rounded-md p-2 text-sm"></textarea></div></div><div class="p-4 bg-base-200/50 flex justify-end gap-2"><button type="button" onclick="closeModal()" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Annulla</button><button type="submit" class="bg-success text-success-content px-4 py-2 rounded-md text-sm font-semibold">Salva</button></div></form></div></div></div>
    <div id="modalConfermaElimina" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden"><div class="flex items-center justify-center min-h-screen p-4"><div class="bg-base-100 rounded-lg shadow-xl w-full max-w-md modal-content"><div class="p-6"><h3 class="text-lg font-bold text-error">Conferma Eliminazione</h3><p class="mt-2 text-sm text-content/80">Sei sicuro di voler eliminare questa materia? <strong>L'operazione non può essere annullata.</strong></p></div><div class="p-4 bg-base-200/50 flex justify-end gap-2"><button onclick="closeDeleteModal()" class="bg-base-200 hover:bg-base-300 text-content px-4 py-2 rounded-md text-sm font-semibold">Annulla</button><button onclick="confirmDelete()" class="bg-error text-error-content px-4 py-2 rounded-md text-sm font-semibold">Elimina</button></div></div></div></div>
</body>
</html>
