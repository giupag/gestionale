<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifica Materia Stage - Gestionale Formazione</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-6">Verifica Materia Stage</h1>
                
                <div class="space-y-6">
                    <!-- Status della materia -->
                    <div id="materiaStatus" class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h2 class="text-xl font-semibold text-blue-800 mb-4">Stato Materia Stage</h2>
                        <div id="statusContent">
                            <div class="text-center">
                                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                                <p class="mt-2 text-gray-600">Verifica in corso...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Lista di tutte le materie -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Tutte le Materie</h2>
                        <div id="materieList">
                            <div class="text-center">
                                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-gray-500"></div>
                                <p class="mt-2 text-gray-600">Caricamento in corso...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Azioni -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <h2 class="text-xl font-semibold text-green-800 mb-4">Azioni</h2>
                        <div class="space-x-4">
                            <button id="refreshBtn" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                                Aggiorna Lista
                            </button>
                            <button id="goToMaterieBtn" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                                Vai a Gestione Materie
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Carica i dati all'avvio
        document.addEventListener('DOMContentLoaded', function() {
            checkMateriaStage();
            loadAllMaterie();
        });

        // Pulsante aggiorna
        document.getElementById('refreshBtn').addEventListener('click', function() {
            checkMateriaStage();
            loadAllMaterie();
        });

        // Pulsante vai a gestione materie
        document.getElementById('goToMaterieBtn').addEventListener('click', function() {
            window.location.href = 'materie.php';
        });

        function checkMateriaStage() {
            fetch('api/list_materie.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const stageMateria = data.data.find(materia => materia.codice === 'STA');
                        displayMateriaStatus(stageMateria);
                    } else {
                        displayMateriaStatus(null, 'Errore nel caricamento delle materie');
                    }
                })
                .catch(error => {
                    console.error('Errore:', error);
                    displayMateriaStatus(null, 'Errore di connessione');
                });
        }

        function loadAllMaterie() {
            fetch('api/list_materie.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayAllMaterie(data.data);
                    } else {
                        displayAllMaterie([], 'Errore nel caricamento delle materie');
                    }
                })
                .catch(error => {
                    console.error('Errore:', error);
                    displayAllMaterie([], 'Errore di connessione');
                });
        }

        function displayMateriaStatus(materia, error = null) {
            const statusContent = document.getElementById('statusContent');
            
            if (error) {
                statusContent.innerHTML = `
                    <div class="bg-red-100 border border-red-300 rounded p-3">
                        <p class="text-red-700">${error}</p>
                    </div>
                `;
            } else if (materia) {
                statusContent.innerHTML = `
                    <div class="bg-green-100 border border-green-300 rounded p-3">
                        <h3 class="font-semibold text-green-800 mb-2">✅ Materia Stage Trovata</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <p><strong>ID:</strong> ${materia.id}</p>
                                <p><strong>Codice:</strong> ${materia.codice}</p>
                                <p><strong>Nome:</strong> ${materia.nome}</p>
                            </div>
                            <div>
                                <p><strong>Tipologia:</strong> ${materia.tipologia}</p>
                                <p><strong>Descrizione:</strong> ${materia.descrizione}</p>
                                <p><strong>Creata:</strong> ${new Date(materia.created_at).toLocaleString('it-IT')}</p>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                statusContent.innerHTML = `
                    <div class="bg-yellow-100 border border-yellow-300 rounded p-3">
                        <p class="text-yellow-700">⚠️ Materia Stage non trovata nel database</p>
                    </div>
                `;
            }
        }

        function displayAllMaterie(materie, error = null) {
            const materieList = document.getElementById('materieList');
            
            if (error) {
                materieList.innerHTML = `
                    <div class="bg-red-100 border border-red-300 rounded p-3">
                        <p class="text-red-700">${error}</p>
                    </div>
                `;
            } else if (materie.length === 0) {
                materieList.innerHTML = `
                    <div class="bg-yellow-100 border border-yellow-300 rounded p-3">
                        <p class="text-yellow-700">Nessuna materia trovata</p>
                    </div>
                `;
            } else {
                let html = '<div class="overflow-x-auto"><table class="min-w-full table-auto">';
                html += '<thead class="bg-gray-200"><tr>';
                html += '<th class="px-4 py-2 text-left">ID</th>';
                html += '<th class="px-4 py-2 text-left">Codice</th>';
                html += '<th class="px-4 py-2 text-left">Nome</th>';
                html += '<th class="px-4 py-2 text-left">Tipologia</th>';
                html += '<th class="px-4 py-2 text-left">Descrizione</th>';
                html += '</tr></thead><tbody>';
                
                materie.forEach(materia => {
                    const isStage = materia.codice === 'STA';
                    const rowClass = isStage ? 'bg-green-50 font-semibold' : 'bg-white';
                    html += `<tr class="${rowClass}">`;
                    html += `<td class="px-4 py-2">${materia.id}</td>`;
                    html += `<td class="px-4 py-2">${materia.codice}</td>`;
                    html += `<td class="px-4 py-2">${materia.nome}</td>`;
                    html += `<td class="px-4 py-2">${materia.tipologia}</td>`;
                    html += `<td class="px-4 py-2">${materia.descrizione}</td>`;
                    html += '</tr>';
                });
                
                html += '</tbody></table></div>';
                materieList.innerHTML = html;
            }
        }
    </script>
</body>
</html>
