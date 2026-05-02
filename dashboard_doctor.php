<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - ABC Hospital</title>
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
        <div id="verificationAlert" class="alert alert-warning" style="display: none;">
            ⚠️ Your account is pending admin verification. You cannot accept appointments or create prescriptions until verified.
        </div>

        <h2 style="color: white; margin-bottom: 1.5rem; font-size: 2rem; font-weight: 700;">Doctor Dashboard</h2>
        
        <div class="dashboard-grid">
            <div class="stat-card">
                <h3>Pending Requests</h3>
                <div class="stat-value" id="pendingCount">0</div>
            </div>
            <div class="stat-card">
                <h3>Upcoming Appointments</h3>
                <div class="stat-value" id="upcomingCount">0</div>
            </div>
            <div class="stat-card">
                <h3>Completed Today</h3>
                <div class="stat-value" id="completedCount">0</div>
            </div>
            <div class="stat-card">
                <h3>Prescriptions Created</h3>
                <div class="stat-value" id="prescriptionCount">0</div>
            </div>
        </div>

        <div class="card">
            <div class="tabs">
                <button class="tab active" onclick="showTab('pending')">Pending Requests</button>
                <button class="tab" onclick="showTab('appointments')">All Appointments</button>
                <button class="tab" onclick="showTab('prescriptions')">Prescriptions</button>
            </div>

            <div id="pending-tab" class="tab-content active">
                <h3>Pending Appointment Requests</h3>
                <div id="pendingList">Loading...</div>
            </div>

            <div id="appointments-tab" class="tab-content">
                <h3>All Appointments</h3>
                <div id="appointmentsList">Loading...</div>
            </div>

            <div id="prescriptions-tab" class="tab-content">
                <div class="d-flex justify-between align-center mb-2">
                    <h3>Prescriptions</h3>
                    <button onclick="openPrescriptionModal()" class="btn btn-primary" id="createPrescBtn">
                        Create Prescription
                    </button>
                </div>
                <div id="prescriptionsList">Loading...</div>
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

    <!-- Respond to Appointment Modal -->
    <div id="respondModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Respond to Appointment</h2>
                <button class="modal-close" onclick="closeModal('respondModal')">&times;</button>
            </div>
            <div id="appointmentDetails"></div>
            <form id="respondForm">
                <input type="hidden" id="appointmentId">
                <div class="form-group">
                    <label for="scheduledDateTime">Scheduled Date & Time</label>
                    <input type="datetime-local" id="scheduledDateTime" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" onclick="respondToAppointment('accept')" class="btn btn-secondary">
                        Accept
                    </button>
                    <button type="button" onclick="respondToAppointment('reject')" class="btn btn-danger">
                        Reject
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Create Prescription Modal -->
    <div id="createPrescriptionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create Prescription</h2>
                <button class="modal-close" onclick="closeModal('createPrescriptionModal')">&times;</button>
            </div>
            <form id="prescriptionForm">
                <div class="form-group">
                    <label for="patientSelect">Select Patient *</label>
                    <select id="patientSelect" required>
                        <option value="">Select from appointments...</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="prescriptionType">Type *</label>
                    <select id="prescriptionType" required>
                        <option value="online">Online</option>
                        <option value="offline">Offline</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="prescriptionNotes">Notes</label>
                    <textarea id="prescriptionNotes"></textarea>
                </div>
                <h4>Medicines</h4>
                <div id="medicinesList"></div>
                <button type="button" onclick="addMedicineRow()" class="btn btn-small btn-secondary mb-2">
                    + Add Medicine
                </button>
                <button type="submit" class="btn btn-primary">Create Prescription</button>
            </form>
        </div>
    </div>

        <!-- Prescription Availability Modal -->
        <div id="prescriptionAvailabilityModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Prescription Availability</h2>
                    <button class="modal-close" onclick="closeModal('prescriptionAvailabilityModal')">&times;</button>
                </div>
                <div id="availabilityContent" style="max-height: 60vh; overflow-y: auto; padding: 1rem;"></div>
                <div style="display:flex; gap:8px; justify-content:flex-end; padding: 1rem;">
                    <button class="btn btn-secondary" onclick="closeModal('prescriptionAvailabilityModal')">Close</button>
                </div>
            </div>
        </div>

    <script src="assets/js/common.js"></script>
    <script>
        let currentUser = null;
        let isVerified = false;
        let medicines = [];
        let medicineRowCounter = 0;

        document.addEventListener('DOMContentLoaded', async () => {
            await loadUserInfo();
            await loadMedicines();
            await loadDashboardData();
            startNotificationPolling();
        });

        async function loadUserInfo() {
            const result = await API.get('/auth.php?action=check_session');
            if (!result.success || result.data.role !== 'doctor') {
                window.location.href = 'index.php';
                return;
            }
            
            currentUser = result.data;
            
            // Get doctor details
            const docResult = await API.get('/doctors.php?verified_only=false');
            if (docResult.success && docResult.data) {
                const doctor = docResult.data.find(d => d.user_id == currentUser.user_id);
                if (doctor) {
                    document.getElementById('userName').textContent = doctor.name;
                    isVerified = doctor.verified_by_admin == 1;
                    
                    if (!isVerified) {
                        document.getElementById('verificationAlert').style.display = 'block';
                        document.getElementById('createPrescBtn').disabled = true;
                    }
                }
            }
        }

        async function loadMedicines() {
            const result = await API.get('/medicines.php');
            if (result.success) {
                medicines = result.data;
            }
        }

        async function loadDashboardData() {
            await Promise.all([
                loadPendingAppointments(),
                loadAllAppointments(),
                loadPrescriptions()
            ]);
        }

        async function loadPendingAppointments() {
            const result = await API.get('/appointments.php?status=Pending');
            const list = document.getElementById('pendingList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p>No pending requests.</p>';
                document.getElementById('pendingCount').textContent = '0';
                return;
            }

            document.getElementById('pendingCount').textContent = result.data.length;

            let html = '<table><thead><tr><th>Patient</th><th>Contact</th><th>Requested Time</th><th>Reason</th><th>Action</th></tr></thead><tbody>';
            
            result.data.forEach(apt => {
                html += `
                    <tr>
                        <td>${sanitizeHTML(apt.patient_name)}</td>
                        <td>${sanitizeHTML(apt.patient_contact)}</td>
                        <td>${formatDateTime(apt.requested_datetime)}</td>
                        <td>${sanitizeHTML(apt.reason)}</td>
                        <td>
                            <button onclick="openRespondModal(${apt.id})" class="btn btn-small btn-primary" ${!isVerified ? 'disabled' : ''}>
                                Respond
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function loadAllAppointments() {
            const result = await API.get('/appointments.php');
            const list = document.getElementById('appointmentsList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p>No appointments found.</p>';
                return;
            }

            const upcoming = result.data.filter(a => a.status === 'Accepted').length;
            const completedToday = result.data.filter(a => {
                return a.status === 'Completed' && 
                       new Date(a.created_at).toDateString() === new Date().toDateString();
            }).length;
            
            document.getElementById('upcomingCount').textContent = upcoming;
            document.getElementById('completedCount').textContent = completedToday;

            let html = '<table><thead><tr><th>Patient</th><th>Date/Time</th><th>Status</th><th>Reason</th><th>Action</th></tr></thead><tbody>';
            
            result.data.forEach(apt => {
                html += `
                    <tr>
                        <td>${sanitizeHTML(apt.patient_name)}</td>
                        <td>${apt.scheduled_datetime ? formatDateTime(apt.scheduled_datetime) : formatDateTime(apt.requested_datetime)}</td>
                        <td>${getStatusBadge(apt.status)}</td>
                        <td>${sanitizeHTML(apt.reason)}</td>
                        <td>
                            ${apt.status === 'Accepted' ? `<button onclick="completeAppointment(${apt.id})" class="btn btn-small btn-secondary">Mark Complete</button>` : '-'}
                        </td>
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
                list.innerHTML = '<p>No prescriptions created yet.</p>';
                document.getElementById('prescriptionCount').textContent = '0';
                return;
            }

            document.getElementById('prescriptionCount').textContent = result.data.length;

            let html = '<table><thead><tr><th>Date</th><th>Patient</th><th>Type</th><th>Medicines</th></tr></thead><tbody>';
            
            result.data.forEach(pres => {
                html += `
                    <tr>
                        <td>${formatDate(pres.created_at)}</td>
                        <td>${sanitizeHTML(pres.patient_name)}</td>
                        <td><span class="status-badge">${pres.type}</span></td>
                        <td>${pres.notes || '-'}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
            
            // Load patients for prescription form
            await loadPatients();
        }

        async function loadPatients() {
            console.log('🔍 Loading patients for prescription dropdown...');
            
            // Get ALL appointments for this doctor (not just accepted) to populate patient dropdown
            const result = await API.get('/appointments.php');
            const select = document.getElementById('patientSelect');
            
            console.log('📊 Appointments API response:', result);
            
            if (result.success && result.data && result.data.length > 0) {
                select.innerHTML = '<option value="">-- Select a patient --</option>';
                
                // Get unique patients from ALL appointments (Pending, Accepted, Completed, Rejected)
                const uniquePatients = new Map();
                result.data.forEach(apt => {
                    console.log('Processing appointment:', apt);
                    if (apt.patient_id && apt.patient_name) {
                        if (!uniquePatients.has(apt.patient_id)) {
                            uniquePatients.set(apt.patient_id, {
                                id: apt.patient_id,
                                name: apt.patient_name,
                                contact: apt.patient_contact || 'N/A'
                            });
                        }
                    }
                });
                
                console.log(`📋 Found ${uniquePatients.size} unique patient(s)`);
                
                // Populate dropdown
                if (uniquePatients.size > 0) {
                    uniquePatients.forEach(patient => {
                        const optionText = patient.contact !== 'N/A' 
                            ? `${patient.name} - ${patient.contact}` 
                            : patient.name;
                        select.innerHTML += `<option value="${patient.id}">${sanitizeHTML(optionText)}</option>`;
                        console.log(`✅ Added patient to dropdown: ${patient.name} (ID: ${patient.id})`);
                    });
                    
                    console.log(`✅ Loaded ${uniquePatients.size} patient(s) who have booked appointments with you`);
                } else {
                    select.innerHTML = '<option value="">No patients found in appointments</option>';
                    console.warn('⚠️ No unique patients found');
                }
            } else {
                select.innerHTML = '<option value="">No patients have booked appointments yet</option>';
                console.warn('⚠️ No appointment data returned from API');
                
                // Show info message
                const prescriptionTab = document.getElementById('prescriptions-tab');
                if (prescriptionTab && !document.getElementById('noPatientsAlert')) {
                    const alert = document.createElement('div');
                    alert.id = 'noPatientsAlert';
                    alert.className = 'alert alert-info';
                    alert.style.marginBottom = '1.5rem';
                    alert.innerHTML = `
                        <strong>ℹ️ No Patients Available</strong><br>
                        No patients have booked appointments with you yet.<br>
                        <small>Once patients book appointments, they will appear here for prescription creation.</small>
                    `;
                    prescriptionTab.insertBefore(alert, prescriptionTab.firstChild);
                }
            }
        }

        // Open prescription modal and reload patients
        async function openPrescriptionModal() {
            console.log('🔓 Opening prescription modal...');
            
            // Reload patients to ensure dropdown is up to date
            await loadPatients();
            
            // Then open the modal
            openModal('createPrescriptionModal');
        }

        function openRespondModal(appointmentId) {
            API.get(`/appointments.php`).then(result => {
                if (result.success) {
                    const apt = result.data.find(a => a.id == appointmentId);
                    if (apt) {
                        document.getElementById('appointmentId').value = apt.id;
                        document.getElementById('scheduledDateTime').value = apt.requested_datetime.replace(' ', 'T').substring(0, 16);
                        document.getElementById('appointmentDetails').innerHTML = `
                            <p><strong>Patient:</strong> ${sanitizeHTML(apt.patient_name)}</p>
                            <p><strong>Requested:</strong> ${formatDateTime(apt.requested_datetime)}</p>
                            <p><strong>Reason:</strong> ${sanitizeHTML(apt.reason)}</p>
                        `;
                        openModal('respondModal');
                    }
                }
            });
        }

        async function respondToAppointment(action) {
            if (!isVerified) {
                showError('You must be verified to respond to appointments');
                return;
            }

            const appointmentId = parseInt(document.getElementById('appointmentId').value);
            const scheduledDateTime = document.getElementById('scheduledDateTime').value.replace('T', ' ') + ':00';
            
            const data = {
                appointment_id: appointmentId,
                action: action,
                scheduled_datetime: scheduledDateTime
            };
            
            const result = await API.put('/appointments.php?action=respond', data);
            
            if (result.success) {
                showSuccess(`Appointment ${action}ed successfully!`);
                closeModal('respondModal');
                await loadDashboardData();
            } else {
                showError(result.message);
            }
        }

        async function completeAppointment(appointmentId) {
            const result = await API.put('/appointments.php?action=complete', { appointment_id: appointmentId });
            
            if (result.success) {
                showSuccess('Appointment marked as completed!');
                await loadDashboardData();
            } else {
                showError(result.message);
            }
        }

        function addMedicineRow() {
            const id = ++medicineRowCounter;
            const div = document.createElement('div');
            div.className = 'card';
            div.id = `medicine-row-${id}`;
            div.innerHTML = `
                <div class="form-row">
                    <div class="form-group">
                        <label>Medicine</label>
                        <select class="medicine-select" required>
                            <option value="">Select medicine</option>
                            ${medicines.map(m => `<option value="${m.medicine_id}">${m.name} (${m.generic_name})</option>`).join('')}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Dosage</label>
                        <input type="text" class="medicine-dosage" placeholder="e.g., 500mg" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Frequency</label>
                        <input type="text" class="medicine-frequency" placeholder="e.g., Twice daily" required>
                    </div>
                    <div class="form-group">
                        <label>Duration (days)</label>
                        <input type="number" class="medicine-duration" min="1" required>
                    </div>
                </div>
                <button type="button" onclick="removeMedicineRow(${id})" class="btn btn-small btn-danger">Remove</button>
            `;
            document.getElementById('medicinesList').appendChild(div);
        }

        function removeMedicineRow(id) {
            document.getElementById(`medicine-row-${id}`).remove();
        }

        document.getElementById('prescriptionForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            if (!isVerified) {
                showError('You must be verified to create prescriptions');
                return;
            }

            const medicineRows = document.querySelectorAll('#medicinesList .card');
            if (medicineRows.length === 0) {
                showError('Please add at least one medicine');
                return;
            }

            const items = [];
            medicineRows.forEach(row => {
                items.push({
                    medicine_id: parseInt(row.querySelector('.medicine-select').value),
                    dosage: row.querySelector('.medicine-dosage').value,
                    frequency: row.querySelector('.medicine-frequency').value,
                    duration_days: parseInt(row.querySelector('.medicine-duration').value)
                });
            });

            const data = {
                patient_id: parseInt(document.getElementById('patientSelect').value),
                doctor_id: currentUser.user_id,
                type: document.getElementById('prescriptionType').value,
                notes: document.getElementById('prescriptionNotes').value,
                items: items
            };

            const result = await API.post('/prescriptions.php', data);
            
            if (result.success) {
                showSuccess('Prescription created successfully!');
                closeModal('createPrescriptionModal');
                document.getElementById('prescriptionForm').reset();
                document.getElementById('medicinesList').innerHTML = '';
                await loadPrescriptions();

                // If availability information is provided, show modal with shop details
                if (result.data && (result.data.availability || result.data.unavailable)) {
                    const availability = result.data.availability || {};
                    const unavailable = result.data.unavailable || [];
                    let html = '';

                    if (unavailable.length > 0) {
                        html += `<div class="alert alert-warning"><strong>Unavailable medicines:</strong> ${unavailable.join(', ')}</div>`;
                    }

                    for (const midStr in availability) {
                        const mid = parseInt(midStr, 10);
                        const medObj = medicines.find(m => m.medicine_id === mid);
                        const medName = medObj ? medObj.name : `Medicine ID ${mid}`;
                        html += `<h4>${sanitizeHTML(medName)}</h4>`;
                        html += '<table style="width:100%;"><thead><tr><th>Shop</th><th>Stock</th><th>Price</th><th>Action</th></tr></thead><tbody>';
                        availability[midStr].forEach(s => {
                            html += `<tr><td>${sanitizeHTML(s.shop_name)}</td><td>${s.stock_qty}</td><td>₹${s.price.toFixed(2)}</td><td><button class="btn btn-small btn-primary" onclick="orderFromShop(${s.shop_id}, ${mid})">Order (COD)</button></td></tr>`;
                        });
                        html += '</tbody></table>';
                    }

                    document.getElementById('availabilityContent').innerHTML = html || '<p>No availability info found.</p>';
                    openModal('prescriptionAvailabilityModal');
                }
            } else {
                showError(result.message);
            }
        });

        // Initialize with one medicine row
        window.addEventListener('load', () => {
            if (isVerified) addMedicineRow();
        });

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
                const icon = notif.type === 'appointment_request' ? '📅' : 
                            notif.type === 'appointment_accepted' ? '✅' : 
                            notif.type === 'verification_update' ? '🔐' : '📬';
                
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

        // Order a single medicine for the patient from a specific shop (COD)
        async function orderFromShop(shopId, medicineId) {
            // Ask for confirmation and quantity
            const qtyStr = prompt('Enter quantity to order (default 1):', '1');
            if (qtyStr === null) return; // cancelled
            const qty = parseInt(qtyStr, 10) || 1;

            // Build order payload: (patient_id must be selected previously in the form)
            const patientId = parseInt(document.getElementById('patientSelect').value);
            if (!patientId) {
                showError('Please select a patient before ordering');
                return;
            }

            const orderPayload = {
                patient_id: patientId,
                shop_id: shopId,
                items: [
                    { medicine_id: medicineId, quantity: qty }
                ],
                payment_method: 'COD'
            };

            const res = await API.post('/orders.php', orderPayload);
            if (res.success) {
                showSuccess('Order created successfully (Cash on Delivery)');
                closeModal('prescriptionAvailabilityModal');
            } else {
                showError(res.message || 'Failed to create order');
            }
        }
    </script>
</body>
</html>
