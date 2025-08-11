  // ================================
// Function: Update Philippines Date
// ================================
function updatePhilippinesDate() {
  const options = {
    timeZone: 'Asia/Manila',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    weekday: 'long'
  };
  const now = new Date();
  const phDate = now.toLocaleDateString('en-PH', options);
  const dateEl = document.getElementById('ph-date');
  if (dateEl) {
    dateEl.textContent = phDate;
  }
}

// Start date update on interval
function startDateUpdater() {
  updatePhilippinesDate();
  setInterval(updatePhilippinesDate, 60000); // Update every minute
}

// ================================
// Function: Set up Tab Switching
// ================================
function setupTabSwitching() {
  const tabs = document.querySelectorAll('.tab');
  const historyCards = document.querySelectorAll('.history-card');

  if (!tabs.length || !historyCards.length) return;

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      const tabName = tab.getAttribute('data-tab');

      historyCards.forEach(card => {
        const cardTab = card.getAttribute('data-tab');
        card.style.display = (tabName === 'all' || cardTab === tabName) ? 'flex' : 'none';
      });
    });
  });
}

// ================================
// Function: Profile Initializer
// ================================
function initProfile() {
  console.log('initProfile called');
  startDateUpdater();
  setupTabSwitching();
}

// ================================
// Init on DOM ready (full page load)
// ================================
document.addEventListener('DOMContentLoaded', initProfile);

// ================================
// Re-init on AJAX pageLoaded custom event
// ================================
document.addEventListener('pageLoaded', function (e) {
  if (e.detail && e.detail.url && e.detail.url.includes('history.php')) {
    console.log('AJAX pageLoaded detected:', e.detail.url);
    initProfile();
  }
});
