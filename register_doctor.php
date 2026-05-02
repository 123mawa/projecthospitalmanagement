<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Registration - ABC Hospital</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .register-page {
            min-height: 100vh;
            padding: 2rem 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .register-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .register-header h1 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .info-box {
            background: #fef3c7;
            border: 1px solid #f59e0b;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="register-page">
        <div class="register-container">
            <div class="register-header">
                <h1>Doctor Registration</h1>
                <p>Join our healthcare team</p>
            </div>
            
            <div class="info-box">
                ⚠️ <strong>Note:</strong> Your account will require admin verification before you can accept appointments and create prescriptions.
            </div>
            
            <form id="registerForm">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" placeholder="e.g., Dr. John Smith" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" placeholder="your@email.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" placeholder="e.g., +1234567890 or 1234567890" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="specialization">Medical Specialization *</label>
                    <select id="specialization" required>
                        <option value="">-- Select Your Specialization --</option>
                        <option value="General Physician">General Physician (Family Medicine)</option>
                        <option value="Cardiologist">Cardiologist (Heart Specialist)</option>
                        <option value="Dermatologist">Dermatologist (Skin Specialist)</option>
                        <option value="Orthopedic">Orthopedic (Bone & Joint Specialist)</option>
                        <option value="Pediatrician">Pediatrician (Child Specialist)</option>
                        <option value="Gynecologist">Gynecologist (Women's Health)</option>
                        <option value="Neurologist">Neurologist (Brain & Nervous System)</option>
                        <option value="Psychiatrist">Psychiatrist (Mental Health)</option>
                        <option value="ENT Specialist">ENT Specialist (Ear, Nose, Throat)</option>
                        <option value="Ophthalmologist">Ophthalmologist (Eye Specialist)</option>
                        <option value="Dentist">Dentist (Dental Care)</option>
                        <option value="Oncologist">Oncologist (Cancer Specialist)</option>
                        <option value="Gastroenterologist">Gastroenterologist (Digestive System)</option>
                        <option value="Pulmonologist">Pulmonologist (Lung Specialist)</option>
                        <option value="Nephrologist">Nephrologist (Kidney Specialist)</option>
                        <option value="Endocrinologist">Endocrinologist (Diabetes & Hormones)</option>
                        <option value="Urologist">Urologist (Urinary System)</option>
                        <option value="Radiologist">Radiologist (Imaging & Scans)</option>
                        <option value="Anesthesiologist">Anesthesiologist (Anesthesia Specialist)</option>
                        <option value="Surgeon">Surgeon (General Surgery)</option>
                        <option value="Other">Other Specialization</option>
                    </select>
                </div>
                
                <!-- Show text input if "Other" is selected -->
                <div class="form-group" id="otherSpecializationDiv" style="display: none;">
                    <label for="otherSpecialization">Please specify your specialization *</label>
                    <input type="text" id="otherSpecialization" placeholder="e.g., Sports Medicine, Geriatrics">
                </div>
                
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" minlength="6" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" minlength="6" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Register
                </button>
                
                <div class="text-center mt-2">
                    <a href="login.php" class="btn-link">Already have an account? Login</a> | 
                    <a href="index.php" class="btn-link">Back to Home</a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="assets/js/common.js"></script>
    <script>
        // Show/hide "Other" specialization text input
        document.getElementById('specialization').addEventListener('change', function() {
            const otherDiv = document.getElementById('otherSpecializationDiv');
            const otherInput = document.getElementById('otherSpecialization');
            
            if (this.value === 'Other') {
                otherDiv.style.display = 'block';
                otherInput.required = true;
            } else {
                otherDiv.style.display = 'none';
                otherInput.required = false;
                otherInput.value = '';
            }
        });

        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Get specialization value
            let specialization = document.getElementById('specialization').value;
            if (specialization === 'Other') {
                specialization = document.getElementById('otherSpecialization').value.trim();
                if (!specialization) {
                    showError('Please specify your specialization');
                    return;
                }
            }
            
            const formData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                specialization: specialization,
                password: document.getElementById('password').value
            };
            
            const confirmPassword = document.getElementById('confirm_password').value;
            
            // Validation
            if (!validateEmail(formData.email)) {
                showError('Please enter a valid email address');
                return;
            }
            
            // Clean phone number (remove spaces, dashes, parentheses)
            formData.phone = formData.phone.replace(/[\s\-\(\)]/g, '');
            
            if (formData.phone.length < 10 || formData.phone.length > 15) {
                showError('Please enter a valid phone number (10-15 digits)');
                return;
            }
            
            if (formData.password !== confirmPassword) {
                showError('Passwords do not match');
                return;
            }
            
            if (formData.password.length < 6) {
                showError('Password must be at least 6 characters');
                return;
            }
            
            const result = await API.post('/auth.php?action=register_doctor', formData);
            
            if (result.success) {
                // Clear the form
                document.getElementById('registerForm').reset();
                
                // Show prominent success message
                showSuccess('✅ Registration Completed Successfully! Your doctor account has been created. Please wait for admin approval to start accepting appointments.');
                
                // Redirect after 3 seconds
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 3000);
            } else {
                showError('❌ Registration Failed: ' + result.message);
            }
        });
    </script>
</body>
</html>
