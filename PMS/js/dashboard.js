(function () {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const topbarToggle = document.getElementById('topbarToggle');
    const overlay = document.getElementById('overlay');
    const pageContent = document.getElementById('pageContent');
    const loadingSpinner = document.getElementById('loadingSpinner');

    if (!sidebar || !mainContent || !topbarToggle || !overlay || !pageContent) {
        console.warn("Sidebar script couldn't find one or more required elements. Aborting.");
        return;
    }

    let isSidebarOpen = true;
    let currentCharts = [];

    function toggleSidebar() {
        isSidebarOpen = !isSidebarOpen;
        sidebar.classList.toggle('closed', !isSidebarOpen);
        mainContent.classList.toggle('sidebar-closed', !isSidebarOpen);
        topbarToggle.classList.toggle('sidebar-open', isSidebarOpen);
        overlay.classList.toggle('active', isSidebarOpen && window.innerWidth <= 1024);
    }

    function closeSidebar() {
        if (window.innerWidth <= 1024 && isSidebarOpen) toggleSidebar();
    }

    function checkScreenSize() {
        const isMobile = window.innerWidth <= 1024;
        isSidebarOpen = !isMobile;
        sidebar.classList.toggle('closed', isMobile);
        mainContent.classList.toggle('sidebar-closed', isMobile);
        topbarToggle.classList.toggle('sidebar-open', !isMobile);
        overlay.classList.remove('active');
    }

    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(checkScreenSize, 150);
    });

    function destroyCharts() {
        currentCharts.forEach(chart => chart.destroy());
        currentCharts = [];
    }

    function initializeCharts() {
        const barChartEl = document.getElementById('barChart');
        if (barChartEl && typeof Chart !== 'undefined') {
            const barChart = new Chart(barChartEl.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Sales ($)',
                        data: [1850, 2200, 1950, 2400, 2600, 2850, 3100, 2950, 3300, 3500, 3800, 4200],
                        backgroundColor: 'rgba(99, 102, 241, 0.2)',
                        borderColor: 'rgba(99, 102, 241, 1)',
                        borderWidth: 2,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
            currentCharts.push(barChart);
        }

        const pieChartEl = document.getElementById('pieChart');
        if (pieChartEl && typeof Chart !== 'undefined') {
            const pieChart = new Chart(pieChartEl.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: ['Electronics', 'Clothing', 'Home Goods', 'Accessories', 'Other'],
                    datasets: [{
                        data: [35, 25, 20, 15, 5],
                        backgroundColor: [
                            'rgba(99, 102, 241, 0.8)',
                            'rgba(139, 92, 246, 0.8)',
                            'rgba(168, 85, 247, 0.8)',
                            'rgba(199, 102, 255, 0.8)',
                            'rgba(224, 158, 255, 0.8)'
                        ],
                        borderWidth: 1,
                        borderColor: 'white'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
            currentCharts.push(pieChart);
        }
    }

    function loadPageContent(url) {
        if (loadingSpinner) loadingSpinner.style.display = 'block';
        pageContent.classList.add('fade-out');

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => {
                if (!response.ok) throw new Error(`Failed to load: ${url}`);
                return response.text();
            })
            .then(html => {
                destroyCharts();
                requestAnimationFrame(() => {
                    // Create a temporary container to parse the HTML
                    const temp = document.createElement('div');
                    temp.innerHTML = html;
                    
                    // Extract the content we want to keep (excluding head and scripts)
                    const content = temp.querySelector('#pageContent') || temp;
                    
                    // Move all scripts from the loaded content to the head
                    const scripts = Array.from(content.querySelectorAll('script'));
                    scripts.forEach(script => {
                        const newScript = document.createElement('script');
                        
                        // Copy all attributes
                        Array.from(script.attributes).forEach(attr => {
                            newScript.setAttribute(attr.name, attr.value);
                        });
                        
                        // Copy content for inline scripts
                        if (!script.src) {
                            newScript.textContent = script.textContent;
                        }
                        
                        // Add to document head
                        document.head.appendChild(newScript);
                        
                        // Remove from content
                        script.parentNode.removeChild(script);
                    });
                    
                    // Update the page content
                    pageContent.innerHTML = content.innerHTML;
                    
                    requestAnimationFrame(() => {
                        initializeCharts();
                        pageContent.classList.remove('fade-out');
                        pageContent.classList.add('fade-in');
                        if (loadingSpinner) loadingSpinner.style.display = 'none';
                        
                        // Dispatch a custom event to let the loaded page know it's ready
                        document.dispatchEvent(new CustomEvent('pageLoaded', {
                            detail: { url }
                        }));
                    });
                });
            })
            .catch(error => {
                pageContent.innerHTML = `
                    <div class="demo-card">
                        <h2 class="demo-title">Error</h2>
                        <p>${error.message}</p>
                    </div>`;
                pageContent.classList.remove('fade-out');
                pageContent.classList.add('fade-in');
                if (loadingSpinner) loadingSpinner.style.display = 'none';
            });
    }

    document.querySelectorAll('.nav-item').forEach(item => {
        item.addEventListener('click', e => {
            e.preventDefault();
            document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
            item.classList.add('active');
            const href = item.getAttribute('href');
            if (href) {
                loadPageContent(href);
                closeSidebar();
            }
        });
    });

    topbarToggle.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', closeSidebar);

    window.addEventListener('load', () => {
        checkScreenSize();
        const defaultItem = document.querySelector('.nav-item[data-page="dashboard"]');
        if (defaultItem) {
            defaultItem.classList.add('active');
            loadPageContent(defaultItem.getAttribute('href'));
        }
    });
})();