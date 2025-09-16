Installazione locale (XAMPP) – Gestionale Agorà

Questa guida spiega come installare l’app in locale su Windows con XAMPP. Sono previste due modalità:

- Modalità A: Portabile (senza Node/Tailwind sul PC di destinazione)
- Modalità B: Con toolchain (Node + Tailwind locale)

Requisiti
- XAMPP installato (Apache + MySQL attivi)
- Cartella del progetto: C:\xampp\htdocs\gestionale

1) Modalità A – Portabile (senza Node)
Questa è la via più semplice: il progetto funziona subito usando il CDN di Tailwind se il CSS locale non è presente.

1. Copia la cartella gestionale in C:\xampp\htdocs\.
2. Importa il database corsi_agora usando il file database.sql:
   - Apri PowerShell e lancia:
     cmd /c "C:\xampp\mysql\bin\mysql.exe" -u root < C:\xampp\htdocs\gestionale\database.sql
   - Se l’utente root ha password:
     cmd /c "C:\xampp\mysql\bin\mysql.exe" -u root -p < C:\xampp\htdocs\gestionale\database.sql
     (ti verrà chiesta la password in una finestra separata o nel prompt)
3. Verifica/aggiorna includes\config.php (host DB, utente, password, timezone).
4. Avvia Apache e MySQL da XAMPP.
5. Apri il browser su http://localhost/gestionale/

Nota: tutte le pagine PHP caricano automaticamente il CSS locale assets/app.css se esiste; in caso contrario ricadono sul CDN di Tailwind e l’app è comunque utilizzabile.

2) Modalità B – Con Tailwind locale (Node)
Questa modalità genera un CSS locale minificato (assets/app.css). Serve Node.js (LTS) installato.

1. Installa Node LTS (se assente), ad esempio con winget:
   cmd /c winget install --id OpenJS.NodeJS.LTS --silent --accept-package-agreements --accept-source-agreements
2. Nella cartella del progetto:
   npm init -y
   npm i -D tailwindcss postcss autoprefixer
   npx tailwindcss init -p
3. Configura tailwind.config.js impostando i file da scansionare:
   // tailwind.config.js
   module.exports = {
     content: [
       "./**/*.php",
       "./**/*.html",
       "./**/*.js"
     ],
     theme: { extend: {} },
     plugins: [],
   }
4. Costruisci il CSS locale (input e output già predisposti):
   npx tailwindcss -i assets/tailwind.css -o assets/app.css --minify
5. Riavvia/ricarica il browser. Le pagine useranno assets/app.css al posto del CDN.

File di riferimento per Tailwind
- assets/tailwind.css (input)
- assets/app.css (output generato)
- assets/README_TAILWIND.txt (promemoria comandi)

Import database – note
- Il comando in PowerShell usa cmd /c per evitare problemi di redirezione <.
- Se hai un utente MySQL diverso da root o una password, modifica di conseguenza il comando e includes\config.php.

Primo avvio e verifica
- Dashboard: http://localhost/gestionale/
- Se il database non esiste, includes/config.php può creare e popolare lo schema usando database.sql (se configurato).

Aggiornamenti futuri
- Per aggiornare il CSS locale dopo modifiche ai template, riesegui il comando di build Tailwind:
  npx tailwindcss -i assets/tailwind.css -o assets/app.css --minify
- In alternativa, puoi lasciare il CDN abilitato (fallback già previsto nelle pagine).

Assistenza: in caso di errore, controlla i log di Apache/PHP e le credenziali in includes\config.php.

