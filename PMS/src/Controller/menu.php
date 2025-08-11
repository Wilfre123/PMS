<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link rel="stylesheet" href="../../css/menu.css?v=<?=filemtime('../../css/menu.css')?>"> 
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <!-- Bubble animations -->
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        
        <div class="sidebar-content">
            <div class="sidebar-header">
                <a href="dashboard.php" class="logo">Dashboard</a>
                <button class="close-btn" id="close-sidebar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="nav-item active">
                    <div class="nav-icon"><i class="fas fa-home"></i></div>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a href="profile.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-user"></i></div>
                    <span class="nav-text">Profile</span>
                </a>
                <a href="inventory.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-boxes"></i></div>
                    <span class="nav-text">Inventory</span>
                </a>
                <a href="purchases.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-shopping-cart"></i></div>
                    <span class="nav-text">Purchases</span>
                </a>
                <a href="history.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-history"></i></div>
                    <span class="nav-text">History</span>
                </a>
                <a href="reports.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-chart-bar"></i></div>
                    <span class="nav-text">Reports</span>
                </a>
                <a href="settings.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-cog"></i></div>
                    <span class="nav-text">Settings</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <a href="logout.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-sign-out-alt"></i></div>
                    <span class="nav-text">Logout</span>
                </a>
            </div>
        </div>
    </aside>

    <!-- Mobile overlay -->
    <div class="overlay" id="overlay"></div>

    <!-- Main Content -->
    <div class="main-content" id="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <button class="topbar-toggle" id="open-sidebar">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="topbar-actions">
                <button class="action-btn1">
                    <i class="fas fa-search"></i>
                </button>
                <button class="action-btn1">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </button>
                <button class="profile-btn">JD</button>
            </div>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            <div class="page-content" id="page-content">
                <?php 
                // This is where your content will be included
                if (isset($content)) {
                    include $content;
                } else {
                    echo '<h1>Welcome to Dashboard</h1>';
                    echo '<p>Select a menu item to get started.</p>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div class="loading-spinner" id="loading-spinner">
        <div class="spinner"></div>
    </div>

    <script>
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.getElementById('main-content');
        const openSidebarBtn = document.getElementById('open-sidebar');
        const closeSidebarBtn = document.getElementById('close-sidebar');
        const overlay = document.getElementById('overlay');

        function openSidebar() {
            sidebar.classList.remove('closed');
            mainContent.classList.remove('sidebar-closed');
            overlay.classList.add('active');
        }

        function closeSidebar() {
            sidebar.classList.add('closed');
            mainContent.classList.add('sidebar-closed');
            overlay.classList.remove('active');
        }

        function toggleSidebar() {
            if (sidebar.classList.contains('closed')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        }

        // Toggle sidebar with buttons (works on all screen sizes)
        openSidebarBtn.addEventListener('click', toggleSidebar);
        closeSidebarBtn.addEventListener('click', toggleSidebar);

        // Clicking on overlay closes sidebar on mobile only
        overlay.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        });

        // Active menu item with loading spinner logic
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function(e) {
                // Only prevent default if it's not an anchor tag
                if (!this.href) {
                    e.preventDefault();
                }
                
                // Remove active class from all items
                document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
                
                // Add active class to clicked item
                this.classList.add('active');

                // Show loading spinner (simulate loading)
                document.getElementById('loading-spinner').style.display = 'block';
                document.getElementById('page-content').classList.add('loading');

                // If it's an anchor tag, let the browser handle the navigation
                if (this.href) {
                    return true;
                }

                // Otherwise, simulate loading
                setTimeout(() => {
                    document.getElementById('loading-spinner').style.display = 'none';
                    document.getElementById('page-content').classList.remove('loading');
                }, 500);
            });
        });

        // On window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                // On desktop: sidebar always open, overlay hidden
                sidebar.classList.remove('closed');
                mainContent.classList.remove('sidebar-closed');
                overlay.classList.remove('active');
            } else {
                // On mobile: sidebar closed by default, overlay hidden
                sidebar.classList.add('closed');
                mainContent.classList.add('sidebar-closed');
                overlay.classList.remove('active');
            }
        });

        // On mobile only: close sidebar if user clicks outside sidebar or toggle buttons
        document.addEventListener('click', (event) => {
            if (window.innerWidth > 768) return; // desktop: do nothing on outside click

            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnToggleBtn = openSidebarBtn.contains(event.target) || closeSidebarBtn.contains(event.target);
            const isOverlayActive = overlay.classList.contains('active');

            if (!isClickInsideSidebar && !isClickOnToggleBtn && isOverlayActive) {
                closeSidebar();
            }
        });

        // Set active menu item based on current page
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop() || 'dashboard.php';
            document.querySelectorAll('.nav-item').forEach(item => {
                if (item.getAttribute('href') === currentPage) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>