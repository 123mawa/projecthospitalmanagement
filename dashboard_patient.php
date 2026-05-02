<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - ABC Hospital</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>🏥 ABC Hospital</h1>
                </div>
                <div class="user-info">
                    <div class="notification-badge" onclick="showNotificationModal()">
                        🔔 <span class="badge" style="display: none;">0</span>
                    </div>
                    <span id="userName">Loading...</span>
                    <button onclick="logout()" class="btn btn-small btn-danger">Logout</button>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <h2 style="color: white; margin-bottom: 1.5rem; font-size: 2rem; font-weight: 700;">Welcome to Your Dashboard</h2>
        
        <!-- Dashboard Stats -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <h3>Upcoming Appointments</h3>
                <div class="stat-value" id="upcomingCount">0</div>
            </div>
            <div class="stat-card">
                <h3>Total Prescriptions</h3>
                <div class="stat-value" id="prescriptionCount">0</div>
            </div>
            <div class="stat-card">
                <h3>Lab Reports</h3>
                <div class="stat-value" id="labReportCount">0</div>
            </div>
            <div class="stat-card">
                <h3>Orders</h3>
                <div class="stat-value" id="orderCount">0</div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="card">
            <div class="tabs">
                <button class="tab active" onclick="showTab('appointments')">Appointments</button>
                <button class="tab" onclick="showTab('prescriptions')">Prescriptions</button>
                <button class="tab" onclick="showTab('lab-reports')">Lab Reports</button>
                <button class="tab" onclick="showTab('orders')">Orders</button>
            </div>

            <!-- Appointments Tab -->
            <div id="appointments-tab" class="tab-content active">
                <div class="d-flex justify-between align-center mb-2">
                    <h3>My Appointments</h3>
                    <button onclick="openModal('bookAppointmentModal')" class="btn btn-primary">
                        Book Appointment
                    </button>
                </div>
                <div id="appointmentsList">Loading...</div>
            </div>

            <!-- Prescriptions Tab -->
            <div id="prescriptions-tab" class="tab-content">
                <h3>My Prescriptions</h3>
                <div id="prescriptionsList">Loading...</div>
            </div>

            <!-- Lab Reports Tab -->
            <div id="lab-reports-tab" class="tab-content">
                <h3>My Lab Reports</h3>
                <div id="labReportsList">Loading...</div>
            </div>

            <!-- Orders Tab -->
            <div id="orders-tab" class="tab-content">
                <h3>My Medicine Orders</h3>
                <div id="ordersList">Loading...</div>
            </div>
        </div>
    </div>

    <!-- Notifications Modal -->
    <div id="notificationModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📬 Notifications</h2>
                <button class="modal-close" onclick="closeModal('notificationModal')">&times;</button>
            </div>
            <div style="margin-bottom: 1rem;">
                <button onclick="markAllNotificationsRead()" class="btn btn-small btn-secondary">Mark All as Read</button>
            </div>
            <div id="notificationsList">Loading...</div>
        </div>
    </div>

    <!-- Book Appointment Modal -->
    <div id="bookAppointmentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📅 Book Appointment</h2>
                <button class="modal-close" onclick="closeModal('bookAppointmentModal')">&times;</button>
            </div>
            <form id="bookAppointmentForm">
                <div class="form-group">
                    <label for="doctorSelect">👨‍⚕️ Select Doctor *</label>
                    <select id="doctorSelect" required>
                        <option value="">Loading doctors...</option>
                    </select>
                    <div id="doctorInfo" style="margin-top: 0.5rem; padding: 0.75rem; background: #f3f4f6; border-radius: 8px; display: none;">
                        <strong>Specialization:</strong> <span id="doctorSpecialization"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="appointmentDate">🗓️ Preferred Date & Time *</label>
                    <input type="datetime-local" id="appointmentDate" required>
                    <small style="color: var(--text-light);">Select your preferred appointment time</small>
                </div>
                <div class="form-group">
                    <label for="reason">📝 Reason for Visit *</label>
                    <textarea id="reason" required placeholder="Please describe your symptoms or reason for consultation..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    📤 Send Appointment Request
                </button>
            </form>
        </div>
    </div>

    <!-- View Prescription Modal -->
    <div id="prescriptionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Prescription Details</h2>
                <button class="modal-close" onclick="closeModal('prescriptionModal')">&times;</button>
            </div>
            <div id="prescriptionDetails">Loading...</div>
        </div>
    </div>

    <!-- Order Medicines Modal -->
    <div id="orderMedicinesModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Order Medicines</h2>
                <button class="modal-close" onclick="closeModal('orderMedicinesModal')">&times;</button>
            </div>
            <div id="orderMedicinesContent">Loading...</div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>💳 Appointment Payment</h2>
                <button class="modal-close" onclick="closeModal('paymentModal')">&times;</button>
            </div>
            <div id="paymentDetails">
                <div style="text-align: center; padding: 2rem;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">💊</div>
                    <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Appointment Consultation Fee</h3>
                    <p style="margin-bottom: 0.5rem;">Doctor: <strong id="paymentDoctorName">-</strong></p>
                    <p style="margin-bottom: 2rem; color: var(--text-light);">Appointment ID: <strong id="paymentAppointmentId">-</strong></p>
                    
                    <div style="background: linear-gradient(135deg, #fef3c7, #fde68a); padding: 2rem; border-radius: 15px; margin-bottom: 2rem; border-left: 4px solid #f59e0b;">
                        <p style="font-size: 1rem; color: var(--text-light); margin-bottom: 0.5rem;">Amount to Pay</p>
                        <p style="font-size: 3rem; font-weight: 700; color: #92400e; margin: 0;">৳1,000</p>
                        <p style="font-size: 0.9rem; color: var(--text-light); margin-top: 0.5rem;">Fixed consultation fee</p>
                    </div>
                    
                    <div style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; border-left: 4px solid #10b981; text-align: left;">
                        <strong style="display: block; margin-bottom: 1rem; color: #065f46;">💰 Payment Method: Cash</strong>
                        <p style="margin: 0.5rem 0; font-size: 0.9rem; color: #065f46;">✓ Pay at hospital reception</p>
                        <p style="margin: 0.5rem 0; font-size: 0.9rem; color: #065f46;">✓ Pay to the doctor directly</p>
                        <p style="margin: 0.5rem 0; font-size: 0.9rem; color: #065f46;">✓ Get receipt after payment</p>
                    </div>
                    
                    <button onclick="confirmPayment()" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 1rem;">
                        ✅ Confirm Payment
                    </button>
                    <p style="margin-top: 1rem; font-size: 0.85rem; color: var(--text-light);">
                        <em>Note: This is for display purposes only. Payment is made at the hospital.</em>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/common.js"></script>
    <script>
        let currentUser = null;
        let currentPrescription = null;

        // Initialize
        document.addEventListener('DOMContentLoaded', async () => {
            loadPaidAppointments(); // Load payment history from localStorage
            await loadUserInfo();
            await loadDoctors();
            await loadDashboardData();
            startNotificationPolling();
        });

        async function loadUserInfo() {
            const result = await API.get('/auth.php?action=check_session');
            if (!result.success) {
                window.location.href = 'index.php';
                return;
            }
            
            currentUser = result.data;
            document.getElementById('userName').textContent = 'Patient';
        }

        async function loadDashboardData() {
            await Promise.all([
                loadAppointments(),
                loadPrescriptions(),
                loadLabReports(),
                loadOrders()
            ]);
        }

        async function loadAppointments() {
            const result = await API.get('/appointments.php');
            const list = document.getElementById('appointmentsList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p>No appointments found.</p>';
                document.getElementById('upcomingCount').textContent = '0';
                return;
            }

            const upcoming = result.data.filter(a => a.status === 'Accepted' || a.status === 'Pending').length;
            document.getElementById('upcomingCount').textContent = upcoming;

            let html = '<table><thead><tr><th>Doctor</th><th>Date/Time</th><th>Status</th><th>Reason</th><th>Actions</th></tr></thead><tbody>';
            
            result.data.forEach(apt => {
                // Determine action button based on status
                let actionButton = '';
                if (apt.status === 'Completed') {
                    // Check if already paid
                    if (paidAppointments.has(apt.id)) {
                        actionButton = `<span class="status-badge" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #065f46; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; display: inline-block;">✅ Payment Completed</span>`;
                    } else {
                        actionButton = `<button onclick="payForAppointment(${apt.id}, '${sanitizeHTML(apt.doctor_name)}')" class="btn btn-small" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">💳 Pay Fee</button>`;
                    }
                } else {
                    actionButton = '<span style="color: var(--text-light); font-size: 0.85rem;">-</span>';
                }
                
                html += `
                    <tr>
                        <td>${sanitizeHTML(apt.doctor_name)}<br><small>${sanitizeHTML(apt.specialization)}</small></td>
                        <td>${apt.scheduled_datetime ? formatDateTime(apt.scheduled_datetime) : formatDateTime(apt.requested_datetime)}</td>
                        <td>${getStatusBadge(apt.status)}</td>
                        <td>${sanitizeHTML(apt.reason)}</td>
                        <td>${actionButton}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function loadPrescriptions() {
            const result = await API.get('/prescriptions.php');
            const list = document.getElementById('prescriptionsList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p>No prescriptions found.</p>';
                document.getElementById('prescriptionCount').textContent = '0';
                return;
            }

            document.getElementById('prescriptionCount').textContent = result.data.length;

            let html = '<table><thead><tr><th>Date</th><th>Doctor</th><th>Type</th><th>Actions</th></tr></thead><tbody>';
            
            result.data.forEach(pres => {
                html += `
                    <tr>
                        <td>${formatDate(pres.created_at)}</td>
                        <td>${sanitizeHTML(pres.doctor_name)}</td>
                        <td><span class="status-badge">${pres.type}</span></td>
                        <td>
                            <button onclick="viewPrescription(${pres.id})" class="btn btn-small btn-primary">View</button>
                            <button onclick="orderFromPrescription(${pres.id})" class="btn btn-small btn-secondary">Order</button>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function loadLabReports() {
            const result = await API.get('/lab_reports.php');
            const list = document.getElementById('labReportsList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p>No lab reports found.</p>';
                document.getElementById('labReportCount').textContent = '0';
                return;
            }

            document.getElementById('labReportCount').textContent = result.data.length;

            let html = '<table><thead><tr><th>Date</th><th>Report Type</th><th>Notes</th><th>Action</th></tr></thead><tbody>';
            
            result.data.forEach(report => {
                html += `
                    <tr>
                        <td>${formatDate(report.created_at)}</td>
                        <td>${sanitizeHTML(report.report_type)}</td>
                        <td>${sanitizeHTML(report.notes || '-')}</td>
                        <td>
                            <a href="download.php?type=lab&id=${report.id}" class="btn btn-small btn-primary" target="_blank">Download</a>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function loadOrders() {
            const result = await API.get('/orders.php');
            const list = document.getElementById('ordersList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p>No orders found.</p>';
                document.getElementById('orderCount').textContent = '0';
                return;
            }

            document.getElementById('orderCount').textContent = result.data.length;

            let html = `
                <div style="background: linear-gradient(135deg, #fef3c7, #fde68a); padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; border-left: 4px solid #f59e0b;">
                    <strong>💰 Payment Method:</strong> Cash on Delivery (COD)<br>
                    <small style="opacity: 0.8;">Pay when your medicines are delivered to your doorstep</small>
                </div>
                <table><thead><tr><th>Order ID</th><th>Date</th><th>Shop</th><th>Amount</th><th>Status</th><th>Payment</th></tr></thead><tbody>
            `;
            
            result.data.forEach(order => {
                html += `
                    <tr>
                        <td>#${order.order_id}</td>
                        <td>${formatDate(order.created_at)}</td>
                        <td>${sanitizeHTML(order.shop_name)}</td>
                        <td>${formatCurrency(order.total_amount)}</td>
                        <td>${getStatusBadge(order.status)}</td>
                        <td><span style="background: #fef3c7; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.85rem; font-weight: 600;">💵 Cash on Delivery</span></td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function loadDoctors() {
            const result = await API.get('/doctors.php?verified_only=true');
            const select = document.getElementById('doctorSelect');
            
            if (result.success && result.data && result.data.length > 0) {
                select.innerHTML = '<option value="">-- Select a doctor --</option>';
                result.data.forEach(doctor => {
                    select.innerHTML += `<option value="${doctor.user_id}" data-specialization="${sanitizeHTML(doctor.specialization)}">${sanitizeHTML(doctor.name)} - ${sanitizeHTML(doctor.specialization)}</option>`;
                });
            } else {
                select.innerHTML = '<option value="">⚠️ No verified doctors available yet</option>';
                
                // Show helpful alert
                const bookingSection = document.querySelector('#book-tab .form-container');
                if (bookingSection && !document.getElementById('noDoctorsAlert')) {
                    const alert = document.createElement('div');
                    alert.id = 'noDoctorsAlert';
                    alert.className = 'alert alert-warning';
                    alert.style.marginBottom = '1.5rem';
                    alert.innerHTML = `
                        <strong>⚠️ No Verified Doctors Available</strong><br>
                        Currently, there are no verified doctors to book appointments with.<br>
                        <small style="opacity: 0.8;">Doctors must be verified by the hospital admin before they can accept appointments. Please check back later or contact the hospital.</small>
                    `;
                    bookingSection.insertBefore(alert, bookingSection.firstChild);
                }
            }
        }

        // Show doctor specialization when selected
        document.getElementById('doctorSelect')?.addEventListener('change', function() {
            const doctorInfo = document.getElementById('doctorInfo');
            const selectedOption = this.options[this.selectedIndex];
            
            if (this.value) {
                const specialization = selectedOption.getAttribute('data-specialization');
                document.getElementById('doctorSpecialization').textContent = specialization;
                doctorInfo.style.display = 'block';
            } else {
                doctorInfo.style.display = 'none';
            }
        });

        document.getElementById('bookAppointmentForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const doctorId = document.getElementById('doctorSelect').value;
            if (!doctorId) {
                showError('Please select a doctor');
                return;
            }
            
            const selectedOption = document.getElementById('doctorSelect').options[document.getElementById('doctorSelect').selectedIndex];
            const doctorName = selectedOption.text.split(' - ')[0];
            
            const data = {
                patient_id: currentUser.user_id,
                doctor_id: parseInt(doctorId),
                requested_datetime: document.getElementById('appointmentDate').value.replace('T', ' ') + ':00',
                reason: document.getElementById('reason').value
            };
            
            const result = await API.post('/appointments.php', data);
            
            if (result.success) {
                showSuccess(`✅ Appointment request sent to ${doctorName}! You will be notified once the doctor responds.`);
                closeModal('bookAppointmentModal');
                e.target.reset();
                document.getElementById('doctorInfo').style.display = 'none';
                await loadAppointments();
            } else {
                showError(result.message);
            }
        });

        async function viewPrescription(id) {
            const result = await API.get(`/prescriptions.php?id=${id}`);
            
            if (result.success) {
                currentPrescription = result.data;
                let html = `
                    <p><strong>Doctor:</strong> ${sanitizeHTML(result.data.doctor_name)}</p>
                    <p><strong>Date:</strong> ${formatDate(result.data.created_at)}</p>
                    <p><strong>Type:</strong> ${result.data.type}</p>
                    <p><strong>Notes:</strong> ${sanitizeHTML(result.data.notes || 'None')}</p>
                    
                    <div style="background: linear-gradient(135deg, #e0f2fe, #dbeafe); padding: 1rem; border-radius: 12px; margin: 1.5rem 0; border-left: 4px solid #0284c7;">
                        <strong>💡 Need Medicines?</strong><br>
                        <small>Click the "Order" button below to order these medicines. Payment: <strong>Cash on Delivery</strong></small>
                    </div>
                    
                    <h4>Medicines:</h4>
                    <table>
                        <thead><tr><th>Medicine</th><th>Dosage</th><th>Frequency</th><th>Duration</th></tr></thead>
                        <tbody>
                `;
                
                result.data.items.forEach(item => {
                    html += `
                        <tr>
                            <td>${sanitizeHTML(item.medicine_name)}</td>
                            <td>${sanitizeHTML(item.dosage)}</td>
                            <td>${sanitizeHTML(item.frequency)}</td>
                            <td>${item.duration_days} days</td>
                        </tr>
                    `;
                });
                
                html += '</tbody></table>';
                document.getElementById('prescriptionDetails').innerHTML = html;
                openModal('prescriptionModal');
            }
        }

        async function orderFromPrescription(prescriptionId) {
            const result = await API.get(`/prescriptions.php?id=${prescriptionId}`);
            
            if (result.success) {
                currentPrescription = result.data;
                showInfo('Loading shop availability...');
                
                // Get shops
                const shopsResult = await API.get('/shops.php');
                
                if (!shopsResult.success || !shopsResult.data || shopsResult.data.length === 0) {
                    showError('No shops available');
                    return;
                }
                
                let html = `
                    <div style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; border-left: 4px solid #10b981;">
                        <strong>💰 Payment Method: Cash on Delivery</strong><br>
                        <small style="opacity: 0.8;">✓ No online payment required<br>✓ Pay when medicines are delivered<br>✓ Check medicines before payment</small>
                    </div>
                    <p><strong>Select a shop to order your medicines:</strong></p>
                `;
                html += '<div id="shopsList">';
                
                for (const shop of shopsResult.data) {
                    html += `
                        <div class="card" style="margin-bottom: 1rem;">
                            <h4>🏪 ${sanitizeHTML(shop.name)}</h4>
                            <p>📍 ${sanitizeHTML(shop.address)}</p>
                            <p>📞 ${sanitizeHTML(shop.contact)}</p>
                            <button onclick="placeOrder(${shop.shop_id}, ${prescriptionId})" class="btn btn-primary btn-small">
                                🛒 Order from this shop (COD)
                            </button>
                        </div>
                    `;
                }
                
                html += '</div>';
                document.getElementById('orderMedicinesContent').innerHTML = html;
                openModal('orderMedicinesModal');
            }
        }

        async function placeOrder(shopId, prescriptionId) {
            const result = await API.get(`/prescriptions.php?id=${prescriptionId}`);
            
            if (!result.success) {
                showError('Failed to load prescription');
                return;
            }
            
            const items = result.data.items.map(item => ({
                medicine_id: item.medicine_id,
                quantity: item.duration_days || 1
            }));
            
            const orderResult = await API.post('/orders.php', {
                patient_id: currentUser.user_id,
                shop_id: shopId,
                items: items
            });
            
            if (orderResult.success) {
                showSuccess('✅ Order placed successfully! Payment: Cash on Delivery (COD). You will be notified when medicines are ready for delivery.');
                closeModal('orderMedicinesModal');
                await loadOrders();
            } else {
                showError(orderResult.message);
            }
        }

        async function showNotificationModal() {
            openModal('notificationModal');
            
            const result = await API.get('/notifications.php');
            const list = document.getElementById('notificationsList');
            
            if (!result.success || !result.data.notifications || result.data.notifications.length === 0) {
                list.innerHTML = '<p style="text-align: center; padding: 2rem; color: var(--text-light);">📭 No notifications</p>';
                return;
            }
            
            let html = '<div style="display: flex; flex-direction: column; gap: 1rem;">';
            
            result.data.notifications.forEach(notif => {
                const isRead = notif.is_read == 1;
                const icon = notif.type === 'appointment_accepted' ? '✅' : 
                            notif.type === 'appointment_rejected' ? '❌' : 
                            notif.type === 'prescription_created' ? '💊' :
                            notif.type === 'lab_report_uploaded' ? '📄' :
                            notif.type === 'order_created' ? '🛒' :
                            notif.type === 'order_status_update' ? '📦' : '📬';
                
                html += `
                    <div style="
                        padding: 1rem 1.5rem;
                        background: ${isRead ? '#f9fafb' : 'linear-gradient(135deg, #dbeafe, #e0e7ff)'};
                        border-radius: 12px;
                        border-left: 4px solid ${isRead ? '#d1d5db' : '#6366f1'};
                        cursor: pointer;
                        transition: all 0.3s ease;
                    " onclick="markNotificationRead(${notif.id})" onmouseover="this.style.transform='translateX(5px)'" onmouseout="this.style.transform='translateX(0)'">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                            <span style="font-size: 1.5rem;">${icon}</span>
                            <span style="font-size: 0.75rem; color: var(--text-light);">${formatDateTime(notif.created_at)}</span>
                        </div>
                        <p style="font-weight: ${isRead ? '400' : '600'}; color: ${isRead ? 'var(--text-light)' : 'var(--dark-color)'};">${sanitizeHTML(notif.message)}</p>
                    </div>
                `;
            });
            
            html += '</div>';
            list.innerHTML = html;
        }

        async function markNotificationRead(notificationId) {
            await API.put('/notifications.php?action=mark_read', { notification_id: notificationId });
            await showNotificationModal();
            await loadNotifications();
        }

        async function markAllNotificationsRead() {
            const result = await API.put('/notifications.php?action=mark_read', { mark_all: true });
            if (result.success) {
                showSuccess('All notifications marked as read');
                await showNotificationModal();
                await loadNotifications();
            }
        }

        function showTab(tabName) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            
            event.target.classList.add('active');
            document.getElementById(`${tabName}-tab`).classList.add('active');
        }

        async function showNotifications() {
            await showNotificationModal();
        }

        // Payment functions
        let currentPaymentAppointmentId = null;
        let paidAppointments = new Set(); // Track paid appointments

        // Load paid appointments from localStorage on page load
        function loadPaidAppointments() {
            const stored = localStorage.getItem('paidAppointments');
            if (stored) {
                paidAppointments = new Set(JSON.parse(stored));
            }
        }

        // Save paid appointments to localStorage
        function savePaidAppointments() {
            localStorage.setItem('paidAppointments', JSON.stringify([...paidAppointments]));
        }

        function payForAppointment(appointmentId, doctorName) {
            currentPaymentAppointmentId = appointmentId;
            document.getElementById('paymentDoctorName').textContent = doctorName;
            document.getElementById('paymentAppointmentId').textContent = '#' + appointmentId;
            openModal('paymentModal');
        }

        function confirmPayment() {
            // Mark appointment as paid
            paidAppointments.add(currentPaymentAppointmentId);
            savePaidAppointments(); // Save to localStorage
            
            // Show success message
            showSuccess('✅ Payment confirmed! Amount: ৳1,000. Please collect your receipt from the hospital reception.');
            closeModal('paymentModal');
            
            // Reload appointments to update the button
            loadAppointments();
        }
    </script>
</body>
</html>
