<?php
/**
 * Script Inserimento Studenti OS/OSA - Gestionale Formazione
 * 
 * Questo script inserisce 50 studenti con dati completi
 */

require_once 'includes/config.php';

// Array dei 50 studenti con dati completi
$studenti = [
    ['Alessandro', 'Ferrari', 'FRRLSN90A01H501A', 'alessandro.ferrari@gmail.com', '3331234567', '1990-01-15'],
    ['Giulia', 'Russo', 'RSSGLI85B02H502B', 'giulia.russo@virgilio.it', '3332345678', '1985-02-20'],
    ['Marco', 'Bianchi', 'BNCMRC82C03H503C', 'marco.bianchi@libero.it', '3333456789', '1982-03-25'],
    ['Sofia', 'Romano', 'RMNSFI88D04H504D', 'sofia.romano@gmail.com', '3334567890', '1988-04-10'],
    ['Luca', 'Colombo', 'CLMLCU92E05H505E', 'luca.colombo@virgilio.it', '3335678901', '1992-05-05'],
    ['Anna', 'Ricci', 'RCCANN90F06H506F', 'anna.ricci@libero.it', '3336789012', '1990-06-12'],
    ['Francesco', 'Marino', 'MRNFRC87G07H507G', 'francesco.marino@gmail.com', '3337890123', '1987-07-18'],
    ['Elena', 'Greco', 'GRCELN84H08H508H', 'elena.greco@virgilio.it', '3338901234', '1984-08-22'],
    ['Andrea', 'Bruno', 'BRNANR91I09H509I', 'andrea.bruno@libero.it', '3339012345', '1991-09-30'],
    ['Chiara', 'Galli', 'GLLCHR89L10H510L', 'chiara.galli@gmail.com', '3340123456', '1989-10-08'],
    ['Davide', 'Conti', 'CNTDVD86M11H511M', 'davide.conti@virgilio.it', '3341234567', '1986-11-14'],
    ['Valentina', 'De Luca', 'DLCVLN93N12H512N', 'valentina.deluca@libero.it', '3342345678', '1993-12-03'],
    ['Simone', 'Costa', 'CSTSMN88O13H513O', 'simone.costa@gmail.com', '3343456789', '1988-01-28'],
    ['Federica', 'Giordano', 'GRDFDR85P14H514P', 'federica.giordano@virgilio.it', '3344567890', '1985-02-16'],
    ['Roberto', 'Mancini', 'MNCRBR92Q15H515Q', 'roberto.mancini@libero.it', '3345678901', '1992-03-07'],
    ['Martina', 'Rizzo', 'RZZMRT89R16H516R', 'martina.rizzo@gmail.com', '3346789012', '1989-04-19'],
    ['Alessandro', 'Lombardi', 'LMBLSN86S17H517S', 'alessandro.lombardi@virgilio.it', '3347890123', '1986-05-11'],
    ['Camilla', 'Moretti', 'MRTCMI93T18H518T', 'camilla.moretti@libero.it', '3348901234', '1993-06-26'],
    ['Matteo', 'Barbieri', 'BRBMTT90U19H519U', 'matteo.barbieri@gmail.com', '3349012345', '1990-07-13'],
    ['Giorgia', 'Ferrara', 'FRRGRG87V20H520V', 'giorgia.ferrara@virgilio.it', '3350123456', '1987-08-04'],
    ['Riccardo', 'Santoro', 'SNTRCC94W21H521W', 'riccardo.santoro@libero.it', '3351234567', '1994-09-21'],
    ['Sara', 'Mariani', 'MRNSRA91X22H522X', 'sara.mariani@gmail.com', '3352345678', '1991-10-09'],
    ['Nicola', 'Rinaldi', 'RNLNCL88Y23H523Y', 'nicola.rinaldi@virgilio.it', '3353456789', '1988-11-17'],
    ['Alessia', 'Caruso', 'CRSLSS95Z24H524Z', 'alessia.caruso@libero.it', '3354567890', '1995-12-01'],
    ['Gabriele', 'Leone', 'LENGAB92A25H525A', 'gabriele.leone@gmail.com', '3355678901', '1992-01-23'],
    ['Elisa', 'Longo', 'LNGELS89B26H526B', 'elisa.longo@virgilio.it', '3356789012', '1989-02-14'],
    ['Tommaso', 'Martinelli', 'MRTTMM96C27H527C', 'tommaso.martinelli@libero.it', '3357890123', '1996-03-06'],
    ['Beatrice', 'Serra', 'SRRBTRC93D28H528D', 'beatrice.serra@gmail.com', '3358901234', '1993-04-18'],
    ['Filippo', 'D\'Angelo', 'DNGFPL90E29H529E', 'filippo.dangelo@virgilio.it', '3359012345', '1990-05-29'],
    ['Vittoria', 'Conte', 'CNTVTR87F30H530F', 'vittoria.conte@libero.it', '3360123456', '1987-06-12'],
    ['Leonardo', 'Sala', 'SLALNR94G31H531G', 'leonardo.sala@gmail.com', '3361234567', '1994-07-25'],
    ['Greta', 'Palmieri', 'PLMGRT91H32H532H', 'greta.palmieri@virgilio.it', '3362345678', '1991-08-07'],
    ['Diego', 'Bernardi', 'BRNDGE88I33H533I', 'diego.bernardi@libero.it', '3363456789', '1988-09-19'],
    ['Noemi', 'Pellegrini', 'PLLNME95L34H534L', 'noemi.pellegrini@gmail.com', '3364567890', '1995-10-31'],
    ['Lorenzo', 'Palumbo', 'PLMLRN92M35H535M', 'lorenzo.palumbo@virgilio.it', '3365678901', '1992-11-13'],
    ['Arianna', 'Vitale', 'VTLARN89N36H536N', 'arianna.vitale@libero.it', '3366789012', '1989-12-05'],
    ['Christian', 'Benedetti', 'BNDCHR96O37H537O', 'christian.benedetti@gmail.com', '3367890123', '1996-01-27'],
    ['Giada', 'Massaro', 'MSSGAD93P38H538P', 'giada.massaro@virgilio.it', '3368901234', '1993-02-08'],
    ['Daniele', 'Coppola', 'CPPDNL90Q39H539Q', 'daniele.coppola@libero.it', '3369012345', '1990-03-22'],
    ['Ilaria', 'De Santis', 'DSNILA87R40H540R', 'ilaria.desantis@gmail.com', '3370123456', '1987-04-14'],
    ['Emanuele', 'D\'Amico', 'DMCNL94S41H541S', 'emanuele.damico@virgilio.it', '3371234567', '1994-05-26'],
    ['Silvia', 'Ferretti', 'FRTSLV91T42H542T', 'silvia.ferretti@libero.it', '3372345678', '1991-06-09'],
    ['Antonio', 'Gentile', 'GNTNTN88U43H543U', 'antonio.gentile@gmail.com', '3373456789', '1988-07-21'],
    ['Claudia', 'Martino', 'MRTCLD95V44H544V', 'claudia.martino@virgilio.it', '3374567890', '1995-08-03'],
    ['Stefano', 'Santini', 'SNTSTF92W45H545W', 'stefano.santini@libero.it', '3375678901', '1992-09-15'],
    ['Monica', 'Villa', 'VLLMNC89X46H546X', 'monica.villa@gmail.com', '3376789012', '1989-10-28'],
    ['Paolo', 'Marchetti', 'MRCPLO96Y47H547Y', 'paolo.marchetti@virgilio.it', '3377890123', '1996-11-10'],
    ['Cristina', 'De Rosa', 'DRSCRST93Z48H548Z', 'cristina.derosa@libero.it', '3378901234', '1993-12-02'],
    ['Fabio', 'Battaglia', 'BTTFBO90A49H549A', 'fabio.battaglia@gmail.com', '3379012345', '1990-01-24'],
    ['Sabrina', 'Testa', 'TSTSBR87B50H550B', 'sabrina.testa@virgilio.it', '3380123456', '1987-02-16']
];

echo "👨‍🎓 INSERIMENTO STUDENTI OS/OSA - GESTIONALE FORMAZIONE\n";
echo "====================================================\n\n";

try {
    $pdo = getDBConnection();
    
    // Verifica che la tabella studenti esista
    $stmt = $pdo->query("SHOW TABLES LIKE 'studenti'");
    if ($stmt->rowCount() == 0) {
        echo "❌ ERRORE: Tabella 'studenti' non trovata!\n";
        echo "🔧 Assicurati che il database sia stato creato correttamente.\n";
        exit;
    }
    
    echo "📋 FASE 1: Inserimento studenti\n";
    echo "-------------------------------\n";
    
    $inserted = 0;
    $errors = 0;
    
    foreach ($studenti as $index => $studente) {
        $nome = $studente[0];
        $cognome = $studente[1];
        $codiceFiscale = $studente[2];
        $email = $studente[3];
        $telefono = $studente[4];
        $dataNascita = $studente[5];
        
        try {
            $stmt = $pdo->prepare("INSERT INTO studenti (nome, cognome, codice_fiscale, email, telefono, data_nascita) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $cognome, $codiceFiscale, $email, $telefono, $dataNascita]);
            
            $inserted++;
            echo "✅ [$codiceFiscale] $nome $cognome ($dataNascita) - Inserito\n";
            
        } catch (PDOException $e) {
            $errors++;
            echo "❌ [$codiceFiscale] $nome $cognome - Errore: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n📋 FASE 2: Verifica risultati\n";
    echo "----------------------------\n";
    
    // Conta gli studenti inseriti
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM studenti");
    $total = $stmt->fetch()['count'];
    
    // Conta per anno di nascita (decenni)
    $stmt = $pdo->query("
        SELECT 
            CASE 
                WHEN YEAR(data_nascita) BETWEEN 1980 AND 1989 THEN 'Anni 80'
                WHEN YEAR(data_nascita) BETWEEN 1990 AND 1999 THEN 'Anni 90'
                WHEN YEAR(data_nascita) BETWEEN 2000 AND 2009 THEN 'Anni 2000'
                ELSE 'Altri'
            END as decade,
            COUNT(*) as count 
        FROM studenti 
        GROUP BY decade
        ORDER BY decade
    ");
    $decadi = $stmt->fetchAll();
    
    // Conta per dominio email
    $stmt = $pdo->query("
        SELECT 
            SUBSTRING_INDEX(email, '@', -1) as dominio,
            COUNT(*) as count 
        FROM studenti 
        GROUP BY dominio
        ORDER BY count DESC
    ");
    $domini = $stmt->fetchAll();
    
    echo "📊 Totale studenti nel database: $total\n";
    echo "\n📊 Distribuzione per decennio di nascita:\n";
    foreach ($decadi as $decade) {
        echo "📊 $decade[decade]: $decade[count] studenti\n";
    }
    
    echo "\n📊 Distribuzione per dominio email:\n";
    foreach ($domini as $dominio) {
        echo "📊 $dominio[dominio]: $dominio[count] studenti\n";
    }
    
    echo "\n🎉 INSERIMENTO COMPLETATO!\n";
    echo "========================\n";
    echo "✅ Studenti inseriti con successo: $inserted\n";
    echo "❌ Errori: $errors\n";
    echo "📊 Totale nel database: $total\n\n";
    
    if ($inserted > 0) {
        echo "🚀 PROSSIMI PASSI:\n";
        echo "1. Crea i corsi\n";
        echo "2. Aggiungi i moduli ai corsi\n";
        echo "3. Iscrivi gli studenti ai corsi\n";
        echo "4. Registra le lezioni\n\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERRORE CRITICO: " . $e->getMessage() . "\n";
    echo "🔧 Controlla la connessione al database e riprova\n";
}

echo "📝 Script completato alle " . date('H:i:s d/m/Y') . "\n";
?>
