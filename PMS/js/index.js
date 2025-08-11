

  function showRegister() {
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('registerForm').style.display = 'block';
            document.getElementById('successMessage').style.display = 'none';
            resetForm();
        }
        
        function showLogin() {
            document.getElementById('loginForm').style.display = 'block';
            document.getElementById('registerForm').style.display = 'none';
            document.getElementById('successMessage').style.display = 'none';
        }
        
        function showSuccess() {
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('registerForm').style.display = 'none';
            document.getElementById('successMessage').style.display = 'block';
        }
        
        function resetForm() {
            // Reset all steps to first step
            document.querySelectorAll('.form-step').forEach(step => {
                step.classList.remove('active');
            });
            document.getElementById('formStep1').classList.add('active');
            
            // Reset progress bar
            document.getElementById('progressFill').style.width = '25%';
            
            // Reset step indicators
            document.querySelectorAll('.step').forEach((step, index) => {
                if (index === 0) {
                    step.classList.add('active');
                } else {
                    step.classList.remove('active');
                }
            });
        }
        
        function nextStep(step) {
            // Hide current step
            document.getElementById('formStep' + (step - 1)).classList.remove('active');
            
            // Show next step
            document.getElementById('formStep' + step).classList.add('active');
            
            // Update progress bar
            document.getElementById('progressFill').style.width = (step * 25) + '%';
            
            // Update step indicators
            document.getElementById('step' + (step - 1)).classList.remove('active');
            document.getElementById('step' + step).classList.add('active');
        }
        
        function prevStep(step) {
            // Hide current step
            document.getElementById('formStep' + (step + 1)).classList.remove('active');
            
            // Show previous step
            document.getElementById('formStep' + step).classList.add('active');
            
            // Update progress bar
            document.getElementById('progressFill').style.width = (step * 25) + '%';
            
            // Update step indicators
            document.getElementById('step' + (step + 1)).classList.remove('active');
            document.getElementById('step' + step).classList.add('active');
        }
        
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const fileLabel = document.getElementById('fileLabel');
                    fileLabel.innerHTML = `
                        <img src="${e.target.result}" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; margin-bottom: 8px;">
                        <span>Image selected</span>
                        <small style="color: rgba(255, 255, 255, 0.7);">Click to change</small>
                    `;
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Handle form submission
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            showSuccess();
        });
        
        // Add secondary button style if not present
        const style = document.createElement('style');
        style.textContent = `
            .btn-secondary {
                background: rgba(255, 255, 255, 0.1);
                color: white;
                width: calc(50% - 5px);
            }
            
            .btn-secondary:hover {
                background: rgba(255, 255, 255, 0.2);
            }
            
            .progress-bar {
                width: 100%;
                height: 5px;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 3px;
                margin-bottom: 20px;
                overflow: hidden;
            }
            
            .progress-fill {
                height: 100%;
                background: white;
                border-radius: 3px;
                transition: width 0.5s ease;
                width: 25%;
            }
            
            .step-indicator {
                display: flex;
                justify-content: space-between;
                margin-bottom: 20px;
                position: relative;
            }
            
            .step-indicator::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 0;
                right: 0;
                height: 2px;
                background: rgba(255, 255, 255, 0.2);
                z-index: 1;
                transform: translateY(-50%);
            }
            
            .step {
                width: 25px;
                height: 25px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.2);
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 0.75rem;
                font-weight: 600;
                position: relative;
                z-index: 2;
                transition: all 0.3s ease;
            }
            
            .step.active {
                background: white;
                color: #6366f1;
                transform: scale(1.1);
            }
            
            .form-step {
                display: none;
            }
            
            .form-step.active {
                display: block;
                animation: fadeIn 0.5s ease;
            }
            
            .file-upload {
                position: relative;
                margin-top: 8px;
            }
            
            .file-upload input[type="file"] {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                opacity: 0;
                cursor: pointer;
            }
            
            .file-upload-label {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 20px;
                border: 2px dashed rgba(255, 255, 255, 0.3);
                border-radius: 8px;
                transition: all 0.3s ease;
                text-align: center;
                font-size: 0.85rem;
            }
            
            .file-upload:hover .file-upload-label {
                border-color: rgba(255, 255, 255, 0.5);
                background: rgba(255, 255, 255, 0.05);
            }
            
            .file-upload-icon {
                font-size: 1.5rem;
                margin-bottom: 8px;
            }
            
            .success-message {
                text-align: center;
                display: none;
            }
            
            .success-icon {
                width: 60px;
                height: 60px;
                background: white;
                color: #6366f1;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 2rem;
                margin: 0 auto 20px;
                animation: bounce 0.8s ease;
            }
            
            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(15px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            @keyframes bounce {
                0%, 20%, 50%, 80%, 100% {
                    transform: translateY(0);
                }
                40% {
                    transform: translateY(-15px);
                }
                60% {
                    transform: translateY(-8px);
                }
            }
        `;
        document.head.appendChild(style);