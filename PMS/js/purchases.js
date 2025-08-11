 // Set Philippines Date
function updatePhilippinesDate() {
  const options = { 
    timeZone: 'Asia/Manila', 
    year: 'numeric', 
    month: 'long', 
    day: 'numeric',
    weekday: 'long'
  };
  const phDate = new Date().toLocaleDateString('en-PH', options);
  const phDateElement = document.getElementById('ph-date');
  if (phDateElement) {
    phDateElement.textContent = phDate;
  }
}

// Tab Switching setup function
function setupTabSwitching() {
  const tabs = document.querySelectorAll('.tab');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      
      const tabName = tab.getAttribute('data-tab');
      document.querySelectorAll('.order-card').forEach(card => {
        card.style.display = card.getAttribute('data-tab') === tabName || tabName === 'all' ? 'block' : 'none';
      });
    });
  });
}

// Your startDateUpdater function could be just updatePhilippinesDate:
function startDateUpdater() {
  updatePhilippinesDate();
}

// ================================
// Function: Purchase Initializer
// ================================
function initPurchase() {
  console.log('initPurchase called');
  startDateUpdater();
  setupTabSwitching();
}

// ================================
// Init on DOM ready (full page load)
// ================================
document.addEventListener('DOMContentLoaded', initPurchase);

// ================================
// Re-init on AJAX pageLoaded custom event
// ================================
document.addEventListener('pageLoaded', function (e) {
  if (
    e.detail &&
    e.detail.url &&
    e.detail.url.includes('purchases.php')
  ) {
    console.log('AJAX pageLoaded detected:', e.detail.url);
    initPurchase();
  }
});
