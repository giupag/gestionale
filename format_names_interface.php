<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formattazione Nomi - Gestionale Formazione</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-6">Formattazione Nomi</h1>
                <p class="text-gray-600 mb-8">
                    Questo strumento formatta automaticamente i nomi e cognomi nelle tabelle studenti e docenti 
                    per avere solo la prima lettera maiuscola e il resto minuscolo.
                </p>

                <div class="space-y-6">
                    <!-- Preview Section -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h2 class="text-xl font-semibold text-blue-800 mb-4">Anteprima Modifiche</h2>
                        <p class="text-blue-700 mb-4">
                            Clicca il pulsante qui sotto per vedere quali nomi verranno modificati senza apportare alcun cambiamento al database.
                        </p>
                        <button id="previewBtn" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                            Mostra Anteprima
                        </button>
                        <div id="previewResults" class="mt-4 hidden">
                            <!-- Preview results will be displayed here -->
                        </div>
                    </div>

                    <!-- Execute Section -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <h2 class="text-xl font-semibold text-green-800 mb-4">Esegui Formattazione</h2>
                        <p class="text-green-700 mb-4">
                            Clicca il pulsante qui sotto per formattare tutti i nomi nel database. Questa operazione modificherà i dati esistenti.
                        </p>
                        <button id="executeBtn" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                            Esegui Formattazione
                        </button>
                        <div id="executeResults" class="mt-4 hidden">
                            <!-- Execute results will be displayed here -->
                        </div>
                    </div>

                    <!-- Loading indicator -->
                    <div id="loading" class="hidden text-center">
                        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                        <p class="mt-2 text-gray-600">Elaborazione in corso...</p>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">Informazioni</h3>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li>• La formattazione gestisce correttamente i prefissi italiani (D', De, Di, Da, Del, Della, Dello, Degli, Delle)</li>
                        <li>• I nomi vengono convertiti automaticamente: "MARIO ROSSI" → "Mario Rossi"</li>
                        <li>• I nomi composti vengono gestiti correttamente: "d'angelo" → "D'Angelo"</li>
                        <li>• L'operazione è reversibile tramite backup del database</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('previewBtn').addEventListener('click', function() {
            showLoading();
            fetch('update_names_capitalization.php?dry_run=1')
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    displayPreviewResults(data);
                })
                .catch(error => {
                    hideLoading();
                    console.error('Errore:', error);
                    alert('Errore durante l\'anteprima: ' + error.message);
                });
        });

        document.getElementById('executeBtn').addEventListener('click', function() {
            if (!confirm('Sei sicuro di voler formattare tutti i nomi nel database? Questa operazione modificherà i dati esistenti.')) {
                return;
            }
            
            showLoading();
            fetch('update_names_capitalization.php')
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    displayExecuteResults(data);
                })
                .catch(error => {
                    hideLoading();
                    console.error('Errore:', error);
                    alert('Errore durante l\'esecuzione: ' + error.message);
                });
        });

        function showLoading() {
            document.getElementById('loading').classList.remove('hidden');
            document.getElementById('previewBtn').disabled = true;
            document.getElementById('executeBtn').disabled = true;
        }

        function hideLoading() {
            document.getElementById('loading').classList.add('hidden');
            document.getElementById('previewBtn').disabled = false;
            document.getElementById('executeBtn').disabled = false;
        }

        function displayPreviewResults(data) {
            const resultsDiv = document.getElementById('previewResults');
            resultsDiv.classList.remove('hidden');
            
            let html = '<div class="space-y-4">';
            
            if (data.success) {
                html += `<div class="bg-blue-100 border border-blue-300 rounded p-3">
                    <h3 class="font-semibold text-blue-800">Anteprima Completata</h3>
                    <p class="text-blue-700">Studenti da modificare: ${data.data.total_studenti_changes}</p>
                    <p class="text-blue-700">Docenti da modificare: ${data.data.total_docenti_changes}</p>
                </div>`;
                
                if (data.data.studenti_changes.length > 0) {
                    html += '<div class="mt-4"><h4 class="font-semibold text-gray-800 mb-2">Studenti:</h4><div class="space-y-2">';
                    data.data.studenti_changes.forEach(change => {
                        html += `<div class="bg-gray-50 p-3 rounded border">
                            <p><strong>ID:</strong> ${change.id}</p>
                            <p><strong>Nome:</strong> "${change.current.nome}" → "${change.formatted.nome}"</p>
                            <p><strong>Cognome:</strong> "${change.current.cognome}" → "${change.formatted.cognome}"</p>
                        </div>`;
                    });
                    html += '</div></div>';
                }
                
                if (data.data.docenti_changes.length > 0) {
                    html += '<div class="mt-4"><h4 class="font-semibold text-gray-800 mb-2">Docenti:</h4><div class="space-y-2">';
                    data.data.docenti_changes.forEach(change => {
                        html += `<div class="bg-gray-50 p-3 rounded border">
                            <p><strong>ID:</strong> ${change.id}</p>
                            <p><strong>Nome:</strong> "${change.current.nome}" → "${change.formatted.nome}"</p>
                            <p><strong>Cognome:</strong> "${change.current.cognome}" → "${change.formatted.cognome}"</p>
                        </div>`;
                    });
                    html += '</div></div>';
                }
            } else {
                html += `<div class="bg-red-100 border border-red-300 rounded p-3">
                    <p class="text-red-700">Errore: ${data.message}</p>
                </div>`;
            }
            
            html += '</div>';
            resultsDiv.innerHTML = html;
        }

        function displayExecuteResults(data) {
            const resultsDiv = document.getElementById('executeResults');
            resultsDiv.classList.remove('hidden');
            
            let html = '<div class="space-y-4">';
            
            if (data.success) {
                html += `<div class="bg-green-100 border border-green-300 rounded p-3">
                    <h3 class="font-semibold text-green-800">Formattazione Completata</h3>
                    <p class="text-green-700">Studenti aggiornati: ${data.data.studenti.updated_count}</p>
                    <p class="text-green-700">Docenti aggiornati: ${data.data.docenti.updated_count}</p>
                    <p class="text-green-700">Totale record modificati: ${data.data.total_updated}</p>
                </div>`;
            } else {
                html += `<div class="bg-red-100 border border-red-300 rounded p-3">
                    <p class="text-red-700">Errore: ${data.message}</p>
                </div>`;
            }
            
            html += '</div>';
            resultsDiv.innerHTML = html;
        }
    </script>
</body>
</html>
