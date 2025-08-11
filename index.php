
<?php
require __DIR__ . '../PMS/vendor/autoload.php';  

use MatthiasMullie\Minify; 

$css = new Minify\CSS(__DIR__ . 'PMS/css/index.css');
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/uikit.min.css?v=<?=filemtime('css/uikit.min.css')?>"> 
    <link rel="stylesheet" href="PMS/css/index.css?v=<?=filemtime('PMS/css/index.css')?>"> 
</head>
<body>

    <div class="container">
        <div id="loginForm" class="form-content">
            <div class="floating-elements">
                <div class="floating-circle"></div>
                <div class="floating-circle"></div>
                <div class="floating-circle"></div>
            </div>
            
          
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            
            <div class="form-inner">
                <div class="form-header">
                    <h2>Welcome Back</h2>
                    <p>Please sign in to your account</p>
                </div>
                
                <form>
                    <div class="form-group">
                        <label for="loginEmail">Email</label>
                        <input type="email" id="loginEmail" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="loginPassword">Password</label>
                        <input type="password" id="loginPassword" placeholder="Enter your password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Sign In</button>
                </form>
                
                <div class="form-toggle">
                    <p>Don't have an account? <a href="#" onclick="showRegister()">Sign up here</a></p>
                </div>
            </div>
        </div>

        <!-- Registration Form -->
        <div id="registerForm" class="form-content" style="display: none;">
            <!-- Floating Animation Elements -->
            <div class="floating-elements">
                <div class="floating-circle"></div>
                <div class="floating-circle"></div>
                <div class="floating-circle"></div>
            </div>
            
            <!-- Bubble Elements -->
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            
            <div class="form-inner">
                <div class="form-header">
                    <h2>Create Account</h2>
                    <p>Join us today and get started</p>
                </div>
                
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill"></div>
                </div>
                
                <div class="step-indicator">
                    <div class="step active" id="step1">1</div>
                    <div class="step" id="step2">2</div>
                    <div class="step" id="step3">3</div>
                    <div class="step" id="step4">4</div>
                </div>

                <form id="registrationForm">
                    <!-- Step 1: Basic Info -->
                    <div class="form-step active" id="formStep1">
                        <div class="form-group">
                            <label for="regName">Full Name</label>
                            <input name="name" type="text" id="regName" placeholder="John Doe" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="regEmail">Email Address</label>
                            <input name="email" type="email" id="regEmail" placeholder="your@email.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="regPassword">Password</label>
                            <input type="password" name="password" id="regPassword" placeholder="Create a password" required>
                        </div>
                        
                        <button type="button" class="btn btn-primary" onclick="nextStep(2)">Next Step</button>
                    </div>

                    <!-- Step 2: Location & Contact -->
                    <div class="form-step" id="formStep2">
                        <div class="form-group">
                            <label for="regLocation">Location</label>
                            <input name="location" type="text" id="regLocation" placeholder="City, Country" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="regContact">Contact Number</label>
                            <input name="contact" type="tel" id="regContact" placeholder="+1 (123) 456-7890" required>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; gap: 10px;">
                            <button type="button" class="btn btn-secondary" onclick="prevStep(1)">Previous</button>
                            <button type="button" class="btn btn-primary" onclick="nextStep(3)">Next Step</button>
                        </div>
                    </div>

                    <!-- Step 3: Business Info -->
                    <div class="form-step" id="formStep3">
                        <div class="form-group">
                            <label for="businessName">Business Name</label>
                            <input type="text" id="businessName" placeholder="Your Business Inc." required>
                        </div>
                        
                      
                        
                        <div style="display: flex; justify-content: space-between; gap: 10px;">
                            <button type="button" class="btn btn-secondary" onclick="prevStep(2)">Previous</button>
                            <button type="button" class="btn btn-primary" onclick="nextStep(4)">Next Step</button>
                        </div>
                    </div>

                    <!-- Step 4: Profile Picture -->
                    <div class="form-step" id="formStep4">
                        <div class="form-group">
                            <label>Profile Picture</label>
                            <div class="file-upload">
                                <input type="file" id="profilePicture" accept="image/*" onchange="previewImage(this)">
                                <div class="file-upload-label" id="fileLabel">
                                    <div class="file-upload-icon">📷</div>
                                    <span>Click to upload your profile picture</span>
                                    <small style="color: rgba(255, 255, 255, 0.7);">PNG, JPG up to 5MB</small>
                                </div>
                            </div>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; gap: 10px;">
                            <button type="button" class="btn btn-secondary" onclick="prevStep(3)">Previous</button>
                            <button type="submit" class="btn btn-primary">Create Account</button>
                        </div>
                    </div>
                </form>
                
                <div class="form-toggle">
                    <p>Already have an account? <a href="#" onclick="showLogin()">Sign in here</a></p>
                </div>
            </div>
        </div>
 
        <!-- Success Message -->
        <div id="successMessage" class="form-content success-message" style="display: none;">
            <!-- Floating Animation Elements -->
            <div class="floating-elements">
                <div class="floating-circle"></div>
                <div class="floating-circle"></div>
                <div class="floating-circle"></div>
            </div>
            
            <!-- Bubble Elements -->
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            
            <div class="form-inner">
                <div class="success-icon">✓</div>
                <h2>Account Created Successfully!</h2>
                <p>Welcome to our platform. You can now start using your account.</p>
                <button class="btn btn-primary" onclick="showLogin()">Go to Login</button>
            </div>
        </div>
    </div>


   <script src="PMS/js/index.js?v=<?=filemtime('PMS/js/index.js')?>"></script>
   <script src="js/uikit.min.js?v=<?=filemtime('js/uikit.min.js')?>"></script>

</body>
</html>
