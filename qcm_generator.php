<?php
// qcm_generator.php - Tableau de bord avec générateur de QCM
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Récupérer les informations de l'utilisateur
$user_nom = $_SESSION['user_nom'];
$user_email = $_SESSION['user_email'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Générateur de QCM - Université Norbert ZONGO</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') center/cover no-repeat fixed;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 30px;
            position: relative;
        }

        .header-content {
            display: flex;
            align-items: center;
            gap: 20px;
            max-width: 100%;
        }

        .logo-section {
            flex-shrink: 0;
        }

        .user-info {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            padding: 15px 0;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .user-details {
            color: white;
            font-size: 1em;
            font-weight: 500;
            text-align: center;
        }

        .logout-btn {
            padding: 8px 16px;
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.9em;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: linear-gradient(135deg, #c0392b, #a93226);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .logo-placeholder {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border-radius: 50%;
        }

        .logo-icon {
            font-size: 2.5em;
        }

        .title-section {
            flex-grow: 1;
            text-align: center;
        }

        .university-name {
            font-size: 1.1em;
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
        }

        h1 {
            font-size: 2.2em;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }

        .form-container {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 1.1em;
        }

        input[type="file"] {
            width: 100%;
            padding: 15px;
            border: 2px dashed #3498db;
            border-radius: 12px;
            background: #f8f9fa;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        input[type="file"]:hover {
            border-color: #2980b9;
            background: #e3f2fd;
            transform: translateY(-2px);
        }

        input[type="number"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-size: 1.1em;
            transition: all 0.3s ease;
            background: white;
        }

        input[type="number"]:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
        }

        button {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.2em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
            background: linear-gradient(135deg, #2980b9, #1f4e79);
        }

        button:active {
            transform: translateY(-1px);
        }

        #results {
            padding: 0 40px 40px;
        }

        .results-header {
            margin-bottom: 25px;
            padding: 20px 0;
            border-bottom: 2px solid #e1e8ed;
        }

        .results-title {
            font-size: 1.5em;
            font-weight: 600;
            color: #2c3e50;
            text-align: center;
        }

        .export-section {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e1e8ed;
        }

        .export-container {
            position: relative;
        }

        .export-btn {
            padding: 12px 20px;
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 150px;
            justify-content: center;
        }

        .export-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(39, 174, 96, 0.3);
            background: linear-gradient(135deg, #229954, #27ae60);
        }

        .export-dropdown {
            position: absolute;
            bottom: 100%;
            right: 0;
            background: white;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            min-width: 150px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            margin-bottom: 5px;
        }

        .export-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .export-option {
            padding: 12px 16px;
            color: #2c3e50;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .export-option:hover {
            background: #f8f9fa;
            color: #3498db;
        }

        .export-option:first-child {
            border-radius: 6px 6px 0 0;
        }

        .export-option:last-child {
            border-radius: 0 0 6px 6px;
        }

        /* STYLES SIMPLIFIÉS POUR LES QCM */
        .qcm-list {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e1e8ed;
        }

        .qcm-item {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #3498db;
            transition: all 0.3s ease;
        }

        .qcm-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .qcm-item:last-child {
            margin-bottom: 0;
        }

        .qcm-content {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #2c3e50;
            white-space: pre-wrap;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .loading {
            text-align: center;
            padding: 40px;
            font-size: 1.2em;
            color: #3498db;
            animation: pulse 2s ease-in-out infinite;
        }

        .error {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .header, .form-container, #results {
                padding: 20px;
            }
            
            h1 {
                font-size: 1.8em;
            }

            .results-header {
                margin-bottom: 25px;
                padding: 20px 0;
                border-bottom: 2px solid #e1e8ed;
            }

            .export-section {
                justify-content: center;
                margin-top: 30px;
                padding-top: 20px;
                border-top: 2px solid #e1e8ed;
            }
        }
    </style>
</head>
<body>
    <div class="container">
       <div class="header">
    <div class="header-content">
        <div class="logo-section">
            <div class="logo-placeholder">
                <img src="images/logo-universite.png" alt="Logo Université Norbert ZONGO" class="logo">
            </div>
        </div>
        <div class="title-section">
            <div class="university-name">Université Norbert ZONGO</div>
            <h1>📘 Générateur Automatique de QCM</h1>
        </div>
    </div>
            
            <!-- Informations utilisateur et déconnexion -->
            <div class="user-info">
                <div class="user-details">
                    👤 Connecté en tant que : <strong><?php echo htmlspecialchars($user_nom); ?></strong><br>
                    📧 Email : <?php echo htmlspecialchars($user_email); ?>
                </div>
                <a href="index.php?logout=1" class="logout-btn">🚪 Déconnexion</a>
            </div>
        </div>

        <div class="form-container">
            <form id="qcmForm">
                <div class="form-group">
                    <label for="file">Importer votre cours (.txt) :</label>
                    <input type="file" id="file" accept=".txt" required>
                </div>

                <div class="form-group">
                    <label for="nb_qcm">Nombre de QCM à générer :</label>
                    <input type="number" id="nb_qcm" value="2" min="1" required>
                </div>

                <button type="submit">Générer les QCM</button>
            </form>
        </div>

        <div id="results"></div>
    </div>

    <script>
        let qcmData = [];

        document.getElementById("qcmForm").addEventListener("submit", async function(e) {
            e.preventDefault();

            const fileInput = document.getElementById("file");
            const nbQcm = document.getElementById("nb_qcm").value;
            const results = document.getElementById("results");
            results.innerHTML = '<div class="loading">⏳ Génération en cours...</div>';

            const formData = new FormData();
            formData.append("file", fileInput.files[0]);
            formData.append("nb_qcm", nbQcm);

            try {
                const response = await fetch("http://localhost:8000/generate-qcm/", {
                    method: "POST",
                    body: formData
                });

                const data = await response.json();
                qcmData = data.qcms || [];
                displayResults(qcmData);

            } catch (error) {
                console.error("Erreur :", error);
                results.innerHTML = '<div class="error">❌ Une erreur est survenue lors de l\'envoi.</div>';
            }
        });

        function displayResults(qcms) {
            const results = document.getElementById("results");
            
            if (qcms && qcms.length > 0) {
                results.innerHTML = `
                    <div class="results-header">
                        <div class="results-title">📋 QCM Générés (${qcms.length})</div>
                    </div>
                `;

                // Créer la liste simple des QCM
                const qcmListDiv = document.createElement("div");
                qcmListDiv.className = "qcm-list";

                qcms.forEach((qcm) => {
                    const qcmItemDiv = document.createElement("div");
                    qcmItemDiv.className = "qcm-item";
                    qcmItemDiv.innerHTML = `<div class="qcm-content">${qcm.raw}</div>`;
                    qcmListDiv.appendChild(qcmItemDiv);
                });

                results.appendChild(qcmListDiv);

                // Ajouter le bouton d'exportation en bas
                const exportSection = document.createElement("div");
                exportSection.className = "export-section";
                exportSection.innerHTML = `
                    <div class="export-container">
                        <button class="export-btn" onclick="toggleExportDropdown()">
                            💾 Exporter
                            <span style="margin-left: 5px;">▼</span>
                        </button>
                        <div class="export-dropdown" id="exportDropdown">
                            <div class="export-option" onclick="exportQCM('txt')">
                                📄 Format TXT
                            </div>
                            <div class="export-option" onclick="exportQCM('pdf')">
                                📕 Format PDF
                            </div>
                            <div class="export-option" onclick="exportQCM('json')">
                                📊 Format JSON
                            </div>
                        </div>
                    </div>
                `;
                results.appendChild(exportSection);
            } else {
                results.innerHTML = '<div class="error">❌ Erreur lors de la génération des QCM.</div>';
            }
        }

        function toggleExportDropdown() {
            const dropdown = document.getElementById('exportDropdown');
            dropdown.classList.toggle('show');
            
            // Fermer le dropdown si on clique ailleurs
            document.addEventListener('click', function(event) {
                if (!event.target.closest('.export-container')) {
                    dropdown.classList.remove('show');
                }
            });
        }

        function exportQCM(format) {
            const dropdown = document.getElementById('exportDropdown');
            dropdown.classList.remove('show');

            if (!qcmData || qcmData.length === 0) {
                alert('Aucun QCM à exporter. Veuillez d\'abord générer des QCM.');
                return;
            }

            switch(format) {
                case 'txt':
                    exportToTXT();
                    break;
                case 'pdf':
                    exportToPDF();
                    break;
                case 'json':
                    exportToJSON();
                    break;
            }
        }

        function exportToTXT() {
            let content = 'QCM GÉNÉRÉS - UNIVERSITÉ NORBERT ZONGO\n';
            content += 'Utilisateur: <?php echo htmlspecialchars($user_nom); ?>\n';
            content += 'Date: ' + new Date().toLocaleDateString('fr-FR') + '\n';
            content += '=' .repeat(50) + '\n\n';
            
            qcmData.forEach((qcm, index) => {
                content += `${qcm.raw}\n\n`;
                content += '-'.repeat(50) + '\n\n';
            });

            const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `QCM_${new Date().toISOString().split('T')[0]}.txt`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }

        function exportToPDF() {
            // Pour l'export PDF, nous utiliserons la fonction d'impression du navigateur
            const printWindow = window.open('', '_blank');
            let content = `
                <html>
                <head>
                    <title>QCM - Université Norbert ZONGO</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 40px; line-height: 1.6; }
                        h1 { color: #2c3e50; text-align: center; margin-bottom: 20px; }
                        .header-info { text-align: center; margin-bottom: 30px; color: #666; }
                        .qcm { margin-bottom: 30px; padding: 20px; border-left: 4px solid #3498db; border-radius: 8px; background: #f8f9fa; }
                        .qcm-content { white-space: pre-wrap; line-height: 1.8; }
                        @media print { body { margin: 20px; } }
                    </style>
                </head>
                <body>
                    <h1>QCM GÉNÉRÉS - UNIVERSITÉ NORBERT ZONGO</h1>
                    <div class="header-info">
                        <p>Utilisateur: <?php echo htmlspecialchars($user_nom); ?></p>
                        <p>Date: ${new Date().toLocaleDateString('fr-FR')}</p>
                    </div>
            `;

            qcmData.forEach((qcm) => {
                content += `
                    <div class="qcm">
                        <div class="qcm-content">${qcm.raw}</div>
                    </div>
                `;
            });

            content += '</body></html>';
            printWindow.document.write(content);
            printWindow.document.close();
            
            // Attendre que le contenu soit chargé avant d'imprimer
            setTimeout(() => {
                printWindow.print();
            }, 500);
        }

        function exportToJSON() {
            const jsonData = {
                university: "Université Norbert ZONGO",
                user: "<?php echo htmlspecialchars($user_nom); ?>",
                user_email: "<?php echo htmlspecialchars($user_email); ?>",
                generated_date: new Date().toISOString(),
                total_qcm: qcmData.length,
                qcms: qcmData.map((qcm, index) => ({
                    id: index + 1,
                    content: qcm.raw,
                    raw_data: qcm
                }))
            };

            const blob = new Blob([JSON.stringify(jsonData, null, 2)], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `QCM_${new Date().toISOString().split('T')[0]}.json`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }
    </script>
</body>
</html>