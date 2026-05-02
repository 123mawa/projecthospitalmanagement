<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - ABC Hospital Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .setup-container {
            max-width: 800px;
            margin: 4rem auto;
            padding: 2rem;
        }
        .setup-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .setup-step {
            padding: 1rem;
            margin: 1rem 0;
            border-left: 4px solid #3b82f6;
            background: #f0f9ff;
            border-radius: 4px;
        }
        .setup-step.success {
            border-left-color: #10b981;
            background: #f0fdf4;
        }
        .setup-step.error {
            border-left-color: #ef4444;
            background: #fef2f2;
        }
        .progress-bar {
            width: 100%;
            height: 30px;
            background: #e5e7eb;
            border-radius: 15px;
            overflow: hidden;
            margin: 1rem 0;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            width: 0%;
            transition: width 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        .btn-setup {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            width: 100%;
            margin-top: 1rem;
        }
        .btn-setup:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
        }
        .btn-setup:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }
        #setupLog {
            background: #1f2937;
            color: #10b981;
            padding: 1rem;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            max-height: 400px;
            overflow-y: auto;
            display: none;
        }
        .log-line {
            margin: 0.25rem 0;
        }
        .log-success { color: #10b981; }
        .log-error { color: #ef4444; }
        .log-info { color: #3b82f6; }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-card">
            <h1 style="text-align: center; margin-bottom: 0.5rem;">🏥 ABC Hospital Management System</h1>
            <h2 style="text-align: center; color: #6b7280; font-weight: normal; margin-bottom: 2rem;">Installation Setup</h2>

            <div id="setupStatus">
                <div class="setup-step">
                    <h3>📋 Pre-Installation Checklist</h3>
                    <ul>
                        <li>✅ XAMPP Apache is running</li>
                        <li>✅ XAMPP MySQL is running</li>
                        <li>✅ Project files copied to htdocs/Hospital/</li>
                        <li>✅ Database backup file exists (optional)</li>
                    </ul>
                </div>

                <div class="setup-step">
                    <h3>🚀 What This Setup Will Do:</h3>
                    <ol>
                        <li>Create database: <strong>hospital_management</strong></li>
                        <li>Create all 11 required tables</li>
                        <li>Set up indexes and relationships</li>
                        <li>Create admin account (admin@hospital.com / admin123)</li>
                        <li>Optionally create sample test data</li>
                    </ol>
                </div>

                <label style="display: block; margin: 1.5rem 0;">
                    <input type="checkbox" id="createSampleData" checked style="margin-right: 0.5rem;">
                    <strong>Create sample test accounts</strong> (1 test doctor, 1 test patient, sample medicines)
                </label>

                <div class="progress-bar">
                    <div class="progress-fill" id="progressBar">0%</div>
                </div>

                <button class="btn-setup" id="setupBtn" onclick="startSetup()">
                    🚀 Install Now
                </button>

                <div id="setupLog"></div>
            </div>

            <div id="completionMessage" style="display: none; text-align: center; padding: 2rem;">
                <h2 style="color: #10b981; font-size: 2.5rem;">✅ Installation Complete!</h2>
                <p style="font-size: 1.2rem; margin: 1rem 0;">Your hospital management system is ready to use.</p>
                
                <div style="background: #f0fdf4; padding: 1.5rem; border-radius: 8px; margin: 2rem 0; text-align: left;">
                    <h3>🔐 Default Login Credentials:</h3>
                    <div style="margin: 1rem 0;">
                        <strong>Admin Account:</strong><br>
                        Email: <code>admin@hospital.com</code><br>
                        Password: <code>admin123</code>
                    </div>
                    <div id="sampleAccounts" style="margin-top: 1rem;"></div>
                </div>

                <a href="login.php" class="btn btn-primary" style="display: inline-block; margin: 1rem;">
                    Login to System
                </a>
                <a href="index.php" class="btn btn-secondary" style="display: inline-block; margin: 1rem;">
                    Go to Homepage
                </a>
            </div>
        </div>
    </div>

    <script>
        let progress = 0;

        function updateProgress(percent, message) {
            progress = percent;
            document.getElementById('progressBar').style.width = percent + '%';
            document.getElementById('progressBar').textContent = percent + '%';
            if (message) {
                addLog(message, 'info');
            }
        }

        function addLog(message, type = 'info') {
            const log = document.getElementById('setupLog');
            log.style.display = 'block';
            const line = document.createElement('div');
            line.className = 'log-line log-' + type;
            line.textContent = '> ' + message;
            log.appendChild(line);
            log.scrollTop = log.scrollHeight;
        }

        async function startSetup() {
            const btn = document.getElementById('setupBtn');
            btn.disabled = true;
            btn.textContent = '⏳ Installing...';

            const createSamples = document.getElementById('createSampleData').checked;

            updateProgress(10, 'Starting installation...');

            try {
                // Step 1: Create database and tables
                updateProgress(20, 'Creating database...');
                const createDbResponse = await fetch('setup_process.php?action=create_db');
                const createDbResult = await createDbResponse.json();
                
                if (!createDbResult.success) {
                    throw new Error(createDbResult.message);
                }
                addLog(createDbResult.message, 'success');

                updateProgress(40, 'Creating tables...');
                const createTablesResponse = await fetch('setup_process.php?action=create_tables');
                const createTablesResult = await createTablesResponse.json();
                
                if (!createTablesResult.success) {
                    throw new Error(createTablesResult.message);
                }
                addLog(createTablesResult.message, 'success');

                updateProgress(60, 'Creating admin account...');
                const createAdminResponse = await fetch('setup_process.php?action=create_admin');
                const createAdminResult = await createAdminResponse.json();
                
                if (!createAdminResult.success) {
                    throw new Error(createAdminResult.message);
                }
                addLog(createAdminResult.message, 'success');

                if (createSamples) {
                    updateProgress(80, 'Creating sample data...');
                    const createSamplesResponse = await fetch('setup_process.php?action=create_samples');
                    const createSamplesResult = await createSamplesResponse.json();
                    
                    if (createSamplesResult.success) {
                        addLog(createSamplesResult.message, 'success');
                        document.getElementById('sampleAccounts').innerHTML = `
                            <div style="margin-top: 1rem;">
                                <strong>Test Doctor Account:</strong><br>
                                Email: <code>doctor@test.com</code><br>
                                Password: <code>doctor123</code>
                            </div>
                            <div style="margin-top: 1rem;">
                                <strong>Test Patient Account:</strong><br>
                                Email: <code>patient@test.com</code><br>
                                Password: <code>patient123</code>
                            </div>
                        `;
                    }
                }

                updateProgress(100, '✅ Installation completed successfully!');
                
                setTimeout(() => {
                    document.getElementById('setupStatus').style.display = 'none';
                    document.getElementById('completionMessage').style.display = 'block';
                }, 1000);

            } catch (error) {
                addLog('❌ Error: ' + error.message, 'error');
                btn.disabled = false;
                btn.textContent = '🔄 Retry Installation';
                updateProgress(0, '');
            }
        }
    </script>
</body>
</html>
