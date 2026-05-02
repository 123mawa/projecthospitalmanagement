<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration - ABC Hospital</title>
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
                <h1>Patient Registration</h1>
                <p>Create your account to book appointments</p>
            </div>
            
            <form id="registerForm">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" id="dob" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact">Contact Number *</label>
                        <input type="tel" id="contact" placeholder="e.g., +1234567890 or 1234567890" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address"></textarea>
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
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = {
                name: document.getElementById('name').value,
                gender: document.getElementById('gender').value,
                dob: document.getElementById('dob').value,
                contact: document.getElementById('contact').value,
                email: document.getElementById('email').value,
                address: document.getElementById('address').value,
                password: document.getElementById('password').value
            };
            
            const confirmPassword = document.getElementById('confirm_password').value;
            
            // Validation
            if (!validateEmail(formData.email)) {
                showError('Please enter a valid email address');
                return;
            }
            
            // Clean contact number (remove spaces, dashes, parentheses)
            formData.contact = formData.contact.replace(/[\s\-\(\)]/g, '');
            
            if (formData.contact.length < 10 || formData.contact.length > 15) {
                showError('Please enter a valid contact number (10-15 digits)');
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
            
            const result = await API.post('/auth.php?action=register_patient', formData);
            
            if (result.success) {
                // Clear the form
                document.getElementById('registerForm').reset();
                
                // Show prominent success message
                showSuccess('✅ Registration Completed Successfully! Your patient account has been created. Redirecting to login page...');
                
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
