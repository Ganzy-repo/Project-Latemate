<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#3498db"/>
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    
    <link rel="manifest" href="/manifest.json">
    
    <title>LateMate - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3498db;
            --secondary: #2c3e50;
            --accent: #e74c3c;
            --success: #2ecc71;
            --warning: #f39c12;
            --light: #f8f9fa;
            --dark: #2c3e50;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        /* ===== DESKTOP STYLES ===== */
        .desktop-sidebar {
            background: var(--secondary);
            color: white;
            min-height: 100vh;
            position: fixed;
            width: 250px;
            transition: all 0.3s;
        }

        .desktop-sidebar .nav-link {
            color: white;
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .desktop-sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }

        .desktop-sidebar .nav-link.active {
            background: var(--primary);
        }

        .desktop-main {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
            min-height: 100vh;
        }

        /* ===== MOBILE STYLES ===== */
        .mobile-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 15px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid #e0e0e0;
            padding: 10px;
            z-index: 1000;
            display: flex;
            justify-content: space-around;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #666;
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .nav-item.active {
            color: var(--primary);
            background: rgba(52, 152, 219, 0.1);
        }

        .nav-item i {
            font-size: 20px;
            margin-bottom: 2px;
        }

        /* ===== COMMON STYLES ===== */
        .main-content {
            width: 100%;
        }

        /* Cards */
        .custom-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: none;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .custom-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        .stats-card {
            text-align: center;
            padding: 30px 20px !important;
        }

        .stats-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 15px 0;
        }

        .stats-label {
            color: #666;
            font-size: 14px;
            font-weight: 500;
        }

        /* Buttons */
        .btn-custom {
            padding: 12px 25px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-custom-lg {
            padding: 15px 30px;
            font-size: 18px;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        /* Data Items for Mobile */
        .data-item {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-left: 4px solid var(--primary);
        }

        /* ===== RESPONSIVE BREAKPOINTS ===== */
        
        /* Mobile (default) */
        .mobile-header,
        .bottom-nav {
            display: flex;
        }

        .desktop-sidebar,
        .desktop-main {
            display: none;
        }

        .mobile-main {
            padding: 80px 15px 70px;
            min-height: 100vh;
        }

        .stats-value {
            font-size: 2rem;
        }

        /* Tablet */
        @media (min-width: 768px) {
            .mobile-main {
                padding: 30px 20px;
            }

            .stats-value {
                font-size: 2.2rem;
            }
        }

        /* Desktop */
        @media (min-width: 992px) {
            .mobile-header,
            .bottom-nav,
            .mobile-main {
                display: none;
            }

            .desktop-sidebar,
            .desktop-main {
                display: block;
            }

            .stats-value {
                font-size: 2.5rem;
            }
        }

        /* Utilities */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
        }

        .logo i {
            font-size: 28px;
            color: var(--primary);
        }

        .logo h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<script>
// Register Service Worker
if ('serviceWorker' in navigator) {
  window.addEventListener('load', function() {
    navigator.serviceWorker.register('/sw.js')
      .then(function(registration) {
        console.log('ServiceWorker registration successful');
      })
      .catch(function(err) {
        console.log('ServiceWorker registration failed: ', err);
      });
  });
}

// Add to Home Screen prompt
let deferredPrompt;
window.addEventListener('beforeinstallprompt', (e) => {
  deferredPrompt = e;
  showInstallPromotion();
});

function showInstallPromotion() {
  // Tampilkan button "Install App"
  const installButton = document.createElement('button');
  installButton.textContent = 'Install LateMate App';
  installButton.className = 'btn btn-success';
  installButton.onclick = installPWA;
  document.body.appendChild(installButton);
}

function installPWA() {
  deferredPrompt.prompt();
  deferredPrompt.userChoice.then((choiceResult) => {
    if (choiceResult.outcome === 'accepted') {
      console.log('User accepted install');
    }
    deferredPrompt = null;
  });
}
</script>
<body>
    <!-- Desktop Layout -->
    <div class="desktop-layout">
        <!-- Desktop Sidebar -->
        <nav class="desktop-sidebar">
            <div class="logo">
                <i class="fas fa-clock"></i>
                <h1>LateMate</h1>
            </div>
            
            <div class="pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-home me-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('late-attendances') ? 'active' : '' }}" href="{{ route('late-attendances.index') }}">
                            <i class="fas fa-list me-2"></i>
                            Data Keterlambatan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('late-attendances/create') ? 'active' : '' }}" href="{{ route('late-attendances.create') }}">
                            <i class="fas fa-plus-circle me-2"></i>
                            Input Data
                        </a>
                    </li>
                </ul>

                <div class="mt-4 p-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light w-100">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Desktop Main Content -->
        <main class="desktop-main">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">@yield('title')</h2>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i>{{ auth()->user()->name }}
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-home me-2"></i>Dashboard</a></li>
                        <li><a class="dropdown-item" href="{{ route('late-attendances.index') }}"><i class="fas fa-list me-2"></i>Data Keterlambatan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- HANYA SATU CONTENT AREA -->
            <div class="main-content">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Mobile Layout -->
    <div class="mobile-layout">
        <!-- Mobile Header -->
        <header class="mobile-header">
            <div class="d-flex justify-content-between align-items-center w-100">
                <div class="logo" style="padding: 0;">
                    <i class="fas fa-clock"></i>
                    <h1 style="font-size: 20px; color: white; -webkit-text-fill-color: white;">LateMate</h1>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-light btn-sm" data-bs-toggle="dropdown">
                        <i class="fas fa-bars"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-home me-2"></i>Dashboard</a></li>
                        <li><a class="dropdown-item" href="{{ route('late-attendances.index') }}"><i class="fas fa-list me-2"></i>Data Keterlambatan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Mobile Main Content -->
        <main class="mobile-main">
            <!-- HANYA SATU CONTENT AREA -->
            <div class="main-content">
                @yield('content')
            </div>
        </main>

        <!-- Bottom Navigation -->
        <nav class="bottom-nav">
            <a href="{{ route('dashboard') }}" class="nav-item {{ Request::is('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('late-attendances.index') }}" class="nav-item {{ Request::is('late-attendances') ? 'active' : '' }}">
                <i class="fas fa-list"></i>
                <span>Data</span>
            </a>
            <a href="{{ route('late-attendances.create') }}" class="nav-item {{ Request::is('late-attendances/create') ? 'active' : '' }}">
                <i class="fas fa-plus"></i>
                <span>Input</span>
            </a>
        </nav>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>