<?php
/**
 * Script Inserimento Materie OS/OSA - Gestionale Formazione
 * 
 * Questo script inserisce 50 materie di OS e OSA con ID che partono da 1
 */

require_once 'includes/config.php';

// Array delle 50 materie OS/OSA
$materie = [
    // OS - Operating Systems (Teoriche)
    ['OS001', 'Introduzione ai Sistemi Operativi', 'Teoria', 'Fondamenti teorici dei sistemi operativi, architettura e componenti principali'],
    ['OS002', 'Gestione dei Processi', 'Teoria', 'Teoria dei processi, scheduling, sincronizzazione e comunicazione inter-processo'],
    ['OS003', 'Gestione della Memoria', 'Teoria', 'Teoria della gestione memoria, paginazione, segmentazione e memoria virtuale'],
    ['OS004', 'File System e I/O', 'Teoria', 'Teoria dei file system, gestione I/O, buffer e cache'],
    ['OS005', 'Sicurezza dei Sistemi Operativi', 'Teoria', 'Teoria della sicurezza, autenticazione, autorizzazione e protezione'],
    ['OS006', 'Reti e Comunicazione', 'Teoria', 'Teoria delle reti, protocolli di comunicazione e networking'],
    ['OS007', 'Virtualizzazione', 'Teoria', 'Teoria della virtualizzazione, hypervisor e container'],
    ['OS008', 'Multiprocessing e Parallelismo', 'Teoria', 'Teoria del multiprocessing, thread e parallelismo'],
    ['OS009', 'Gestione delle Risorse', 'Teoria', 'Teoria della gestione risorse, deadlock e algoritmi di allocazione'],
    ['OS010', 'Architettura dei Sistemi', 'Teoria', 'Teoria dell\'architettura dei sistemi operativi moderni'],
    
    // OS - Operating Systems (Pratiche)
    ['OS011', 'Installazione Linux', 'Pratica', 'Installazione e configurazione di distribuzioni Linux'],
    ['OS012', 'Comandi Linux Base', 'Pratica', 'Utilizzo della shell, comandi base e navigazione file system'],
    ['OS013', 'Gestione Utenti Linux', 'Pratica', 'Creazione, modifica e gestione utenti e gruppi'],
    ['OS014', 'Permessi e Sicurezza Linux', 'Pratica', 'Gestione permessi, ACL e sicurezza del sistema'],
    ['OS015', 'Gestione Servizi Linux', 'Pratica', 'Configurazione e gestione servizi di sistema'],
    ['OS016', 'Installazione Windows Server', 'Pratica', 'Installazione e configurazione Windows Server'],
    ['OS017', 'Active Directory', 'Pratica', 'Configurazione e gestione Active Directory'],
    ['OS018', 'Gestione Utenti Windows', 'Pratica', 'Creazione e gestione utenti e gruppi Windows'],
    ['OS019', 'Politiche di Sicurezza Windows', 'Pratica', 'Configurazione Group Policy e sicurezza'],
    ['OS020', 'Gestione Servizi Windows', 'Pratica', 'Configurazione e gestione servizi Windows'],
    
    // OSA - Operating Systems Administration (Teoriche)
    ['OSA001', 'Amministrazione di Sistema', 'Teoria', 'Teoria dell\'amministrazione di sistema, ruoli e responsabilità'],
    ['OSA002', 'Monitoraggio e Performance', 'Teoria', 'Teoria del monitoraggio, metriche e ottimizzazione performance'],
    ['OSA003', 'Backup e Disaster Recovery', 'Teoria', 'Teoria del backup, strategie di recovery e business continuity'],
    ['OSA004', 'Gestione della Capacità', 'Teoria', 'Teoria della gestione capacità, pianificazione e scaling'],
    ['OSA005', 'Sicurezza Avanzata', 'Teoria', 'Teoria della sicurezza avanzata, threat modeling e risk assessment'],
    ['OSA006', 'Compliance e Audit', 'Teoria', 'Teoria della compliance, audit e conformità normativa'],
    ['OSA007', 'Automazione e Orchestrazione', 'Teoria', 'Teoria dell\'automazione, orchestrazione e DevOps'],
    ['OSA008', 'Cloud Computing', 'Teoria', 'Teoria del cloud computing, modelli di servizio e deployment'],
    ['OSA009', 'Container e Microservizi', 'Teoria', 'Teoria dei container, Docker, Kubernetes e microservizi'],
    ['OSA010', 'Monitoring e Logging', 'Teoria', 'Teoria del monitoring, logging e observability'],
    
    // OSA - Operating Systems Administration (Pratiche)
    ['OSA011', 'Configurazione Server Linux', 'Pratica', 'Configurazione avanzata server Linux per produzione'],
    ['OSA012', 'Gestione Storage Linux', 'Pratica', 'Configurazione LVM, RAID e gestione storage'],
    ['OSA013', 'Network Configuration Linux', 'Pratica', 'Configurazione rete, firewall e routing Linux'],
    ['OSA014', 'Automazione con Script', 'Pratica', 'Creazione script bash, Python per automazione'],
    ['OSA015', 'Monitoring con Nagios/Zabbix', 'Pratica', 'Configurazione e gestione sistemi di monitoring'],
    ['OSA016', 'Backup e Restore Linux', 'Pratica', 'Implementazione strategie backup e restore'],
    ['OSA017', 'Configurazione Server Windows', 'Pratica', 'Configurazione avanzata Windows Server'],
    ['OSA018', 'PowerShell e Automazione', 'Pratica', 'Utilizzo PowerShell per automazione Windows'],
    ['OSA019', 'Hyper-V e Virtualizzazione', 'Pratica', 'Configurazione Hyper-V e gestione VM'],
    ['OSA020', 'Clustering e High Availability', 'Pratica', 'Configurazione cluster e alta disponibilità'],
    
    // OS/OSA - Miste (Teoriche)
    ['OSA021', 'Architettura Enterprise', 'Teoria', 'Teoria dell\'architettura enterprise e design patterns'],
    ['OSA022', 'Gestione Identità', 'Teoria', 'Teoria della gestione identità, SSO e federazione'],
    ['OSA023', 'Sicurezza delle Reti', 'Teoria', 'Teoria della sicurezza di rete, VPN e tunneling'],
    ['OSA024', 'Database Administration', 'Teoria', 'Teoria dell\'amministrazione database e ottimizzazione'],
    ['OSA025', 'Web Server Administration', 'Teoria', 'Teoria dell\'amministrazione web server e load balancing'],
    
    // OS/OSA - Miste (Pratiche)
    ['OSA026', 'Docker e Container', 'Pratica', 'Implementazione e gestione container Docker'],
    ['OSA027', 'Kubernetes Orchestration', 'Pratica', 'Configurazione e gestione cluster Kubernetes'],
    ['OSA028', 'CI/CD Pipeline', 'Pratica', 'Implementazione pipeline CI/CD e automazione deployment'],
    ['OSA029', 'Infrastructure as Code', 'Pratica', 'Gestione infrastruttura con Terraform e Ansible'],
    ['OSA030', 'Cloud Migration', 'Pratica', 'Migrazione applicazioni e servizi su cloud'],
    
    // OS/OSA - Specializzate (Teoriche)
    ['OSA031', 'Microservizi Architecture', 'Teoria', 'Teoria dell\'architettura microservizi e design patterns'],
    ['OSA032', 'API Management', 'Teoria', 'Teoria della gestione API, gateway e versioning'],
    ['OSA033', 'Service Mesh', 'Teoria', 'Teoria del service mesh e comunicazione tra servizi'],
    ['OSA034', 'Event-Driven Architecture', 'Teoria', 'Teoria dell\'architettura event-driven e messaging'],
    ['OSA035', 'Distributed Systems', 'Teoria', 'Teoria dei sistemi distribuiti e consistency models'],
    
    // OS/OSA - Specializzate (Pratiche)
    ['OSA036', 'Istio Service Mesh', 'Pratica', 'Implementazione e configurazione Istio service mesh'],
    ['OSA037', 'Kafka e Message Queues', 'Pratica', 'Configurazione e gestione Apache Kafka'],
    ['OSA038', 'Elasticsearch e Logging', 'Pratica', 'Configurazione Elasticsearch per logging e search'],
    ['OSA039', 'Prometheus e Grafana', 'Pratica', 'Configurazione monitoring con Prometheus e Grafana'],
    ['OSA040', 'GitOps e ArgoCD', 'Pratica', 'Implementazione GitOps con ArgoCD'],
    
    // OS/OSA - Avanzate (Teoriche)
    ['OSA041', 'Security Operations Center', 'Teoria', 'Teoria del SOC, threat hunting e incident response'],
    ['OSA042', 'Compliance Framework', 'Teoria', 'Teoria dei framework di compliance (ISO, NIST, GDPR)'],
    ['OSA043', 'Risk Management', 'Teoria', 'Teoria del risk management e business impact analysis'],
    ['OSA044', 'Disaster Recovery Planning', 'Teoria', 'Teoria della pianificazione disaster recovery'],
    ['OSA045', 'Business Continuity', 'Teoria', 'Teoria della business continuity e resilience'],
    
    // OS/OSA - Avanzate (Pratiche)
    ['OSA046', 'SIEM Implementation', 'Pratica', 'Implementazione e configurazione SIEM'],
    ['OSA047', 'Penetration Testing', 'Pratica', 'Esecuzione penetration test e vulnerability assessment'],
    ['OSA048', 'Forensic Analysis', 'Pratica', 'Analisi forense e incident investigation'],
    ['OSA049', 'Security Automation', 'Pratica', 'Automazione della sicurezza e response playbooks'],
    ['OSA050', 'Compliance Automation', 'Pratica', 'Automazione della compliance e audit']
];

echo "🎓 INSERIMENTO MATERIE OS/OSA - GESTIONALE FORMAZIONE\n";
echo "==================================================\n\n";

try {
    $pdo = getDBConnection();
    
    // Verifica che la tabella materie esista
    $stmt = $pdo->query("SHOW TABLES LIKE 'materie'");
    if ($stmt->rowCount() == 0) {
        echo "❌ ERRORE: Tabella 'materie' non trovata!\n";
        echo "🔧 Assicurati che il database sia stato creato correttamente.\n";
        exit;
    }
    
    echo "📋 FASE 1: Inserimento materie\n";
    echo "------------------------------\n";
    
    $inserted = 0;
    $errors = 0;
    
    foreach ($materie as $index => $materia) {
        $codice = $materia[0];
        $nome = $materia[1];
        $tipo = $materia[2];
        $descrizione = $materia[3];
        
        try {
            $stmt = $pdo->prepare("INSERT INTO materie (codice, nome, descrizione, tipologia) VALUES (?, ?, ?, ?)");
            $stmt->execute([$codice, $nome, $descrizione, $tipo]); // Inserisce codice, nome, descrizione, tipologia
            
            $inserted++;
            echo "✅ [$codice] $nome ($tipo) - Inserita\n";
            
        } catch (PDOException $e) {
            $errors++;
            echo "❌ [$codice] $nome - Errore: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n📋 FASE 2: Verifica risultati\n";
    echo "----------------------------\n";
    
    // Conta le materie inserite
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM materie");
    $total = $stmt->fetch()['count'];
    
    // Conta per tipologia
    $stmt = $pdo->query("SELECT tipologia, COUNT(*) as count FROM materie GROUP BY tipologia");
    $tipi = $stmt->fetchAll();
    
    echo "📊 Totale materie nel database: $total\n";
    foreach ($tipi as $tipo) {
        echo "📊 $tipo[tipologia]: $tipo[count] materie\n";
    }
    
    echo "\n🎉 INSERIMENTO COMPLETATO!\n";
    echo "========================\n";
    echo "✅ Materie inserite con successo: $inserted\n";
    echo "❌ Errori: $errors\n";
    echo "📊 Totale nel database: $total\n\n";
    
    if ($inserted > 0) {
        echo "🚀 PROSSIMI PASSI:\n";
        echo "1. Inserisci i docenti\n";
        echo "2. Inserisci gli studenti\n";
        echo "3. Crea i corsi\n";
        echo "4. Aggiungi i moduli ai corsi\n";
        echo "5. Iscrivi gli studenti ai corsi\n\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERRORE CRITICO: " . $e->getMessage() . "\n";
    echo "🔧 Controlla la connessione al database e riprova\n";
}

echo "📝 Script completato alle " . date('H:i:s d/m/Y') . "\n";
?>
