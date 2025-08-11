<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../css/profile.css?v=<?=filemtime('../../css/profile.css')?>"> 
    <link rel="stylesheet" href="../../css/demo_card.css?v=<?=filemtime('../../css/demo_card.css')?>"> 
</head>
<body>
    <div class="profile-container">
        <!-- Left Section - Profile -->
        <div class="profile-section">
            <!-- Profile View -->
            <div class="profile-card" id="profileCard">
                <div class="profile-header">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Profile" class="profile-avatar" id="profileAvatar">
                    <div class="profile-info">
                        <h2 id="profileName">John Smith</h2>
                        <p id="businessName">Smith & Co. Consulting</p>
                    </div>
                    <button class="edit-btn" id="editProfileBtn">
                        <i class="fas fa-pen"></i>
                    </button>
                </div>
                
                <div class="profile-details">
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="detail-content">
                            <h4>Email</h4>
                            <p id="profileEmail">john@smithconsulting.com</p>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="detail-content">
                            <h4>Location</h4>
                            <p id="profileLocation">New York, USA</p>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="detail-content">
                            <h4>Contact</h4>
                            <p id="profileContact">(555) 123-4567</p>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="detail-content">
                            <h4>Business Type</h4>
                            <p id="businessType">Business Consulting</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Edit Form -->
            <div class="edit-form" id="editForm">
                <div class="form-header">
                    <h3 class="form-title">Edit Profile</h3>
                    <button class="back-btn" id="backToProfile">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                </div>
                
                <!-- Step 1: Personal Info -->
                <div class="form-step active" id="step1">
                    <div class="step-indicator">
                        <div class="step-dot active"></div>
                        <div class="step-dot"></div>
                        <div class="step-dot"></div>
                    </div>
                    
                    <div class="avatar-upload">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Avatar" class="avatar-preview" id="avatarPreview">
                        <label for="avatarUpload" class="upload-btn">Change Photo</label>
                        <input type="file" id="avatarUpload" accept="image/*">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-input" id="fullName" value="John Smith">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-input" id="email" value="john@smithconsulting.com">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Contact Number</label>
                        <input type="tel" class="form-input" id="contact" value="(555) 123-4567">
                    </div>
                    
                    <div class="form-nav">
                        <button class="nav-btn btn-prev" disabled>Previous</button>
                        <button class="nav-btn btn-next" onclick="nextStep(1)">Next</button>
                    </div>
                </div>
                
                <!-- Step 2: Business Info -->
                <div class="form-step" id="step2">
                    <div class="step-indicator">
                        <div class="step-dot"></div>
                        <div class="step-dot active"></div>
                        <div class="step-dot"></div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Business Name</label>
                        <input type="text" class="form-input" id="businessNameInput" value="Smith & Co. Consulting">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Business Type</label>
                        <select class="form-input" id="businessTypeSelect">
                            <option value="Business Consulting">Business Consulting</option>
                            <option value="Marketing Agency">Marketing Agency</option>
                            <option value="IT Services">IT Services</option>
                            <option value="Financial Services">Financial Services</option>
                            <option value="Retail">Retail</option>
                            <option value="Healthcare">Healthcare</option>
                            <option value="Education">Education</option>
                            <option value="Real Estate">Real Estate</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Location</label>
                        <input type="text" class="form-input" id="location" value="New York, USA">
                    </div>
                    
                    <div class="form-nav">
                        <button class="nav-btn btn-prev" onclick="prevStep(2)">Previous</button>
                        <button class="nav-btn btn-next" onclick="nextStep(2)">Next</button>
                    </div>
                </div>
                
                <!-- Step 3: Bio & Income -->
                <div class="form-step" id="step3">
                    <div class="step-indicator">
                        <div class="step-dot"></div>
                        <div class="step-dot"></div>
                        <div class="step-dot active"></div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Bio</label>
                        <textarea class="form-input" id="bioText" rows="4" style="resize: vertical;" placeholder="Tell us about yourself and your business...">Experienced business consultant with over 10 years of expertise in helping companies optimize their operations and achieve sustainable growth. Specializes in strategic planning, process improvement, and organizational development.</textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Biggest Income Received</label>
                        <input type="number" class="form-input" id="biggestIncome" value="125000" placeholder="Enter amount">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Income Source</label>
                        <input type="text" class="form-input" id="incomeSource" value="Q4 2023 Consulting Project" placeholder="e.g., Project name, Client, etc.">
                    </div>
                    
                    <div class="form-nav">
                        <button class="nav-btn btn-prev" onclick="prevStep(3)">Previous</button>
                        <button class="nav-btn btn-submit" onclick="submitForm()">Save Changes</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Section - Bio and Income Info -->
        <div class="profile-info-container">
            <!-- Bio Card -->
            <div class="bio-card">
                <div class="bio-header">
                    <div class="bio-icon">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h3 class="bio-title">About Me</h3>
                </div>
                <div class="bio-content" id="bioDisplay">
                    Experienced business consultant with over 10 years of expertise in helping companies optimize their operations and achieve sustainable growth. Specializes in strategic planning, process improvement, and organizational development.
                </div>
            </div>
            
            <!-- Income Card -->
            <div class="income-card">
                <div class="income-header">
                    <div class="income-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="income-title">Biggest Income</h3>
                </div>
                <div class="income-amount" id="incomeDisplay">$125,000</div>
                <div class="income-label">HIGHEST SINGLE PAYMENT</div>
                <div class="income-details">
                    <div class="income-item">
                        <span class="income-source">Source:</span>
                        <span class="income-value" id="incomeSourceDisplay">Q4 2023 Consulting Project</span>
                    </div>
                    <div class="income-item">
                        <span class="income-source">Achievement:</span>
                        <span class="income-value">Personal Best</span>
                    </div>
                    <div class="income-item">
                        <span class="income-source">Status:</span>
                        <span class="income-value" style="color: #10b981;">Received</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Success Message -->
    <div class="success-message" id="successMessage">
        <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
        Profile updated successfully!
    </div>
   <script src="../../js/profile.js?v=<?=filemtime('../../js/profile.js')?>"></script>
</body>
</html>