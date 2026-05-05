<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Logs - MONIEDC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .log-container {
            background-color: #1e1e1e;
            color: #ffffff;
            font-family: 'Courier New', monospace;
            padding: 20px;
            border-radius: 8px;
            max-height: 600px;
            overflow-y: auto;
        }
        .log-entry {
            margin-bottom: 8px;
            padding: 4px 0;
        }
        .log-entry.success {
            color: #28a745;
        }
        .log-entry.error {
            color: #dc3545;
        }
        .log-entry.info {
            color: #17a2b8;
        }
        .log-entry.warning {
            color: #ffc107;
        }
        .timestamp {
            color: #6c757d;
            font-size: 0.9em;
        }
        .config-card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fas fa-file-alt"></i> Email Logs - MONIEDC
                        </h4>
                        <p class="text-muted mb-0">Log email untuk debugging dan monitoring</p>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <button class="btn btn-primary" onclick="loadEmailLogs()">
                                    <i class="fas fa-sync-alt"></i> Refresh Logs
                                </button>
                                <button class="btn btn-info" onclick="loadMailConfig()">
                                    <i class="fas fa-cog"></i> Cek Konfigurasi
                                </button>
                                <button class="btn btn-warning" onclick="loadSetupGuide()">
                                    <i class="fas fa-book"></i> Panduan Setup
                                </button>
                                <a href="{{ route('admin.email.logs') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h5><i class="fas fa-list"></i> Email Logs</h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="emailLogs" class="log-container">
                                            <div class="text-center text-muted">
                                                <i class="fas fa-spinner fa-spin"></i> Loading logs...
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5><i class="fas fa-cog"></i> Konfigurasi Email</h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="mailConfig">
                                            <div class="text-center text-muted">
                                                <i class="fas fa-spinner fa-spin"></i> Loading config...
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5><i class="fas fa-book"></i> Panduan Setup Email</h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="setupGuide">
                                            <div class="text-center text-muted">
                                                <i class="fas fa-spinner fa-spin"></i> Loading guide...
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Load email logs
        function loadEmailLogs() {
            fetch('/view-email-logs')
                .then(response => response.json())
                .then(data => {
                    const logsContainer = document.getElementById('emailLogs');
                    let html = '';
                    
                    if (data.email_logs && data.email_logs.length > 0) {
                        data.email_logs.forEach(log => {
                            let logClass = 'log-entry';
                            if (log.includes('successfully')) logClass += ' success';
                            else if (log.includes('Failed') || log.includes('error')) logClass += ' error';
                            else if (log.includes('Attempting')) logClass += ' info';
                            else logClass += ' warning';
                            
                            html += `<div class="${logClass}">${log}</div>`;
                        });
                    } else {
                        html = '<div class="text-center text-muted">Tidak ada log email ditemukan</div>';
                    }
                    
                    logsContainer.innerHTML = html;
                })
                .catch(error => {
                    console.error('Error loading email logs:', error);
                    document.getElementById('emailLogs').innerHTML = 
                        '<div class="text-center text-danger">Error loading logs</div>';
                });
        }

        // Load mail configuration
        function loadMailConfig() {
            fetch('/test-mail-config')
                .then(response => response.json())
                .then(data => {
                    const configContainer = document.getElementById('mailConfig');
                    let html = '<div class="config-card p-3">';
                    
                    html += '<h6>Current Configuration:</h6>';
                    html += '<ul class="list-unstyled">';
                    html += `<li><strong>Driver:</strong> ${data.mail_config.default}</li>`;
                    html += `<li><strong>Host:</strong> ${data.mail_config.smtp.host}</li>`;
                    html += `<li><strong>Port:</strong> ${data.mail_config.smtp.port}</li>`;
                    html += `<li><strong>Username:</strong> ${data.mail_config.smtp.username || 'Not set'}</li>`;
                    html += `<li><strong>Password:</strong> ${data.mail_config.smtp.password}</li>`;
                    html += `<li><strong>From Address:</strong> ${data.mail_config.from.address}</li>`;
                    html += `<li><strong>From Name:</strong> ${data.mail_config.from.name}</li>`;
                    html += '</ul>';
                    
                    html += '</div>';
                    configContainer.innerHTML = html;
                })
                .catch(error => {
                    console.error('Error loading mail config:', error);
                    document.getElementById('mailConfig').innerHTML = 
                        '<div class="text-center text-danger">Error loading config</div>';
                });
        }

        // Load setup guide
        function loadSetupGuide() {
            fetch('/email-setup-guide')
                .then(response => response.json())
                .then(data => {
                    const guideContainer = document.getElementById('setupGuide');
                    let html = '';
                    
                    html += '<div class="alert alert-info">';
                    html += '<h6>Current Configuration:</h6>';
                    html += '<ul>';
                    Object.entries(data.current_config).forEach(([key, value]) => {
                        html += `<li><strong>${key}:</strong> ${value || 'Not set'}</li>`;
                    });
                    html += '</ul>';
                    html += '</div>';
                    
                    html += '<h6>Setup Options:</h6>';
                    Object.entries(data.config_options).forEach(([key, option]) => {
                        html += `<div class="card mb-3">`;
                        html += `<div class="card-header"><strong>${option.name}</strong></div>`;
                        html += `<div class="card-body">`;
                        html += `<p>${option.description}</p>`;
                        html += `<h6>Configuration:</h6>`;
                        html += `<pre><code>${option.config.join('\n')}</code></pre>`;
                        if (option.setup_steps) {
                            html += `<h6>Setup Steps:</h6>`;
                            html += `<ol>`;
                            option.setup_steps.forEach(step => {
                                html += `<li>${step}</li>`;
                            });
                            html += `</ol>`;
                        }
                        html += `</div></div>`;
                    });
                    
                    guideContainer.innerHTML = html;
                })
                .catch(error => {
                    console.error('Error loading setup guide:', error);
                    document.getElementById('setupGuide').innerHTML = 
                        '<div class="text-center text-danger">Error loading guide</div>';
                });
        }

        // Load all data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadEmailLogs();
            loadMailConfig();
            loadSetupGuide();
        });
    </script>
</body>
</html> 