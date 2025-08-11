// ================================
// 1. Philippines Date Updater
// ================================
function startDateUpdater() {
  updatePhilippinesDate();
}

function updatePhilippinesDate() {
  const now = new Date().toLocaleString("en-US", { timeZone: "Asia/Manila" });
  console.log("Current PH Time:", now);
}

// ================================
// 2. Tab Switching Placeholder
// ================================
function setupTabSwitching() {
  console.log("Tab switching initialized");
}

// ================================
// 3. Init All Profile Functionality
// ================================
function initProfileUI() {
  console.log('Initializing profile UI');

  const profileCard = document.getElementById('profileCard');
  const editForm = document.getElementById('editForm');
  const editBtn = document.getElementById('editProfileBtn');
  const backBtn = document.getElementById('backToProfile');
  const avatarUpload = document.getElementById('avatarUpload');
  const avatarPreview = document.getElementById('avatarPreview');

  // Unbind to prevent duplicate listeners
  if (editBtn) {
    editBtn.removeEventListener('click', editBtn._handler || (() => {}));
    editBtn._handler = () => {
      profileCard.style.display = 'none';
      editForm.style.display = 'block';

      document.querySelectorAll('.form-step').forEach(step => step.classList.remove('active'));
      document.getElementById('step1').classList.add('active');
      updateStepIndicator(1);
    };
    editBtn.addEventListener('click', editBtn._handler);
  }

  if (backBtn) {
    backBtn.removeEventListener('click', backBtn._handler || (() => {}));
    backBtn._handler = () => {
      editForm.style.display = 'none';
      profileCard.style.display = 'block';
    };
    backBtn.addEventListener('click', backBtn._handler);
  }

  if (avatarUpload && avatarPreview) {
    avatarUpload.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
          avatarPreview.src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    });
  }
}

// ================================
// 4. Step Form Navigation
// ================================
function nextStep(currentStep) {
  if (!validateStep(currentStep)) return;

  document.getElementById(`step${currentStep}`).classList.remove('active');
  setTimeout(() => {
    document.getElementById(`step${currentStep + 1}`).classList.add('active');
    updateStepIndicator(currentStep + 1);
  }, 150);
}

function prevStep(currentStep) {
  document.getElementById(`step${currentStep}`).classList.remove('active');
  setTimeout(() => {
    document.getElementById(`step${currentStep - 1}`).classList.add('active');
    updateStepIndicator(currentStep - 1);
  }, 150);
}

function updateStepIndicator(step) {
  const dots = document.querySelectorAll('.step-dot');
  dots.forEach((dot, index) => {
    dot.classList.toggle('active', index === step - 1);
  });
}

// ================================
// 5. Validation Logic
// ================================
function validateStep(step) {
  if (step === 1) {
    const fullName = document.getElementById('fullName').value.trim();
    const email = document.getElementById('email').value.trim();
    const contact = document.getElementById('contact').value.trim();

    if (!fullName || !email || !contact) {
      showMessage('Please fill in all required fields', 'error');
      return false;
    }

    if (!isValidEmail(email)) {
      showMessage('Please enter a valid email address', 'error');
      return false;
    }
  }

  return true;
}

function isValidEmail(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}

// ================================
// 6. Submit Form and Update Profile
// ================================
function submitForm() {
  const businessName = document.getElementById('businessNameInput').value.trim();
  const location = document.getElementById('location').value.trim();
  const bioText = document.getElementById('bioText').value.trim();
  const biggestIncome = document.getElementById('biggestIncome').value.trim();
  const incomeSource = document.getElementById('incomeSource').value.trim();

  if (!businessName || !location) {
    showMessage('Please fill in all required fields', 'error');
    return;
  }

  const fullName = document.getElementById('fullName').value;
  const email = document.getElementById('email').value;
  const contact = document.getElementById('contact').value;
  const businessType = document.getElementById('businessTypeSelect').value;

  document.getElementById('profileName').textContent = fullName;
  document.getElementById('profileEmail').textContent = email;
  document.getElementById('profileContact').textContent = contact;
  document.getElementById('businessName').textContent = businessName;
  document.getElementById('businessType').textContent = businessType;
  document.getElementById('profileLocation').textContent = location;
  document.getElementById('bioDisplay').textContent = bioText || 'No bio provided yet.';
  document.getElementById('incomeDisplay').textContent = biggestIncome ? `$${parseInt(biggestIncome).toLocaleString()}` : '$0';
  document.getElementById('incomeSourceDisplay').textContent = incomeSource || 'Not specified';

  const avatarUpload = document.getElementById('avatarUpload');
  const avatarPreview = document.getElementById('avatarPreview');
  const profileAvatar = document.getElementById('profileAvatar');
  if (avatarUpload.files[0]) {
    profileAvatar.src = avatarPreview.src;
  }

  showMessage('Profile updated successfully!', 'success');

  setTimeout(() => {
    document.getElementById('backToProfile').click();
  }, 1000);
}

// ================================
// 7. Show Message Toast
// ================================
function showMessage(message, type = 'success') {
  const successMsg = document.getElementById('successMessage');
  if (!successMsg) return;

  if (type === 'error') {
    successMsg.style.background = 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)';
    successMsg.innerHTML = `<i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>${message}`;
  } else {
    successMsg.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
    successMsg.innerHTML = `<i class="fas fa-check-circle" style="margin-right: 8px;"></i>${message}`;
  }

  successMsg.classList.add('show');

  setTimeout(() => {
    successMsg.classList.remove('show');
  }, 3000);
}

// ================================
// 8. Master Profile Init Function
// ================================
function initProfile() {
  startDateUpdater();
  setupTabSwitching();
  initProfileUI();
}

// ================================
// 9. Init on First Load
// ================================
document.addEventListener('DOMContentLoaded', initProfile);

// ================================
// 10. Re-Init on AJAX `pageLoaded`
// ================================
document.addEventListener('pageLoaded', function (e) {
  if (e.detail && e.detail.url && e.detail.url.includes('profile.php')) {
    console.log('AJAX profile.php page loaded. Reinitializing...');
    initProfile();
  }
});
