<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Settings - Luxury Gems</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --accent: #f1c40f;
            --bg-dark: #0d1117;
            --text-dark: #e6e6e6;
            --card-bg-dark: #161b22;
            --card-header-dark: #1c2129;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-dark);
            padding: 20px;
        }
        
        .card-dark {
            background-color: var(--card-bg-dark);
            border: 1px solid #30363d;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .card-header-dark {
            background-color: var(--card-header-dark);
            border-bottom: 1px solid #30363d;
            padding: 15px 20px;
            font-weight: 600;
            color: var(--accent);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .setting-group {
            margin-bottom: 25px;
        }
        
        .setting-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #30363d;
        }
        
        .setting-item:last-child {
            border-bottom: none;
        }
        
        .setting-label {
            font-weight: 500;
            color: #c9d1d9;
            flex: 1;
        }
        
        .setting-value {
            color: #fff;
            flex: 1;
            text-align: right;
            word-break: break-word;
        }
        
        .logo-preview {
            max-width: 200px;
            max-height: 100px;
            border: 1px solid #30363d;
            padding: 5px;
            border-radius: 4px;
        }
        
        .back-button {
            background-color: var(--accent);
            color: #000;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            margin-bottom: 20px;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
        }
        
        .back-button:hover {
            background-color: #e6b800;
            transform: translateY(-2px);
        }
        
        .color-swatch {
            display: inline-block;
            width: 20px;
            height: 20px;
            border-radius: 4px;
            margin-left: 10px;
            vertical-align: middle;
            border: 1px solid #30363d;
        }
        
        .last-updated {
            text-align: center;
            padding: 15px;
            color: #8b949e;
            font-size: 0.9rem;
            border-top: 1px solid #30363d;
            margin-top: 20px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #8b949e;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #30363d;
        }
        
        .currency-badge {
            background-color: rgba(241, 196, 15, 0.2);
            color: var(--accent);
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
        
        .status-badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
        
        .status-on {
            background-color: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
        }
        
        .status-off {
            background-color: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
        }
        
        @media (max-width: 768px) {
            .setting-item {
                flex-direction: column;
            }
            
            .setting-value {
                text-align: left;
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('superadmin.settings.index') }}" class="back-button">
            <i class="bi bi-arrow-left me-2"></i> Back to Settings
        </a>
        
        <h1 class="text-center mb-4">Current Settings</h1>
        
        @if($setting)
        
            <!-- Gold Rates -->
            <div class="card-dark">
                <div class="card-header-dark">
                    <span>Gold Rates</span>
                    <i class="bi bi-gem"></i>
                </div>
                <div class="card-body">
                    <div class="setting-item">
                        <div class="setting-label">24K per g (LKR)</div>
                        <div class="setting-value">
                            @if($setting->gold_24k)
                                Rs. {{ number_format($setting->gold_24k, 2) }}
                            @else
                                Not set
                            @endif
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-label">22K per g (LKR)</div>
                        <div class="setting-value">
                            @if($setting->gold_22k)
                                Rs. {{ number_format($setting->gold_22k, 2) }}
                            @else
                                Not set
                            @endif
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-label">18K per g (LKR)</div>
                        <div class="setting-value">
                            @if($setting->gold_18k)
                                Rs. {{ number_format($setting->gold_18k, 2) }}
                            @else
                                Not set
                            @endif
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-label">Wastage %</div>
                        <div class="setting-value">
                            @if($setting->wastage)
                                {{ $setting->wastage }}%
                            @else
                                Not set
                            @endif
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-label">Making Charge (per g)</div>
                        <div class="setting-value">
                            @if($setting->making_charge)
                                Rs. {{ number_format($setting->making_charge, 2) }}
                            @else
                                Not set
                            @endif
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-label">Auto Update</div>
                        <div class="setting-value">
                            <span class="status-badge {{ $setting->auto_update ? 'status-on' : 'status-off' }}">
                                {{ $setting->auto_update ? 'ON' : 'OFF' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
          
            <div class="last-updated">
                Last updated: {{ $setting->updated_at->format('M j, Y g:i A') }}
            </div>
        @else
            <div class="card-dark">
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h4>No settings found</h4>
                    <p>Please go to the settings page to configure your application.</p>
                    <a href="{{ route('superadmin.settings.index') }}" class="back-button mt-3">
                        <i class="bi bi-gear me-2"></i> Configure Settings
                    </a>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>