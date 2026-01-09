// Sample validation data
        let validationData = [
            { 
                id: 1, 
                name: 'Rina Wijaya', 
                nip: '2021001237', 
                dept: 'Marketing', 
                time: '08:45', 
                photo: 'https://picsum.photos/seed/valid1/300/200', 
                status: 'pending',
                validated: false
            },
            { 
                id: 2, 
                name: 'Ahmad Fauzi', 
                nip: '2021001238', 
                dept: 'IT', 
                time: '09:00', 
                photo: 'https://picsum.photos/seed/valid2/300/200', 
                status: 'pending',
                validated: false
            }
        ];
        
        function renderCardView(data = validationData) {
            const cardView = document.getElementById('cardView');
            cardView.innerHTML = '';
            
            data.forEach(item => {
                const card = `
                    <div class="validation-card">
                        <div class="validation-header">
                            <div class="employee-info">
                                <img src="https://picsum.photos/seed/${item.nip}/100/100" class="employee-photo" alt="${item.name}">
                                <div class="employee-details">
                                    <h6>${item.name}</h6>
                                    <small>NIP: ${item.nip}</small><br>
                                    <small>${item.dept} • ${item.time}</small>
                                </div>
                            </div>
                            <span class="status-badge ${item.validated ? 'validated' : 'pending'}">
                                ${item.validated ? 'Tervalidasi' : 'Menunggu Validasi'}
                            </span>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <img src="${item.photo}" class="attendance-photo" onclick="showPhoto('${item.photo}')" alt="Attendance">
                            </div>
                            <div class="col-md-8">
                                <div class="validation-actions">
                                    ${!item.validated ? `
                                        <button class="btn btn-validate hadir" onclick="validateAttendance(${item.id}, 'hadir')">
                                            <i class="fas fa-check me-2"></i>Hadir
                                        </button>
                                        <button class="btn btn-validate izin" onclick="validateAttendance(${item.id}, 'izin')">
                                            <i class="fas fa-calendar me-2"></i>Izin
                                        </button>
                                        <button class="btn btn-validate alpha" onclick="validateAttendance(${item.id}, 'alpha')">
                                            <i class="fas fa-times me-2"></i>Alpha
                                        </button>
                                    ` : `
                                        <button class="btn btn-secondary" disabled>
                                            <i class="fas fa-check-circle me-2"></i>Sudah Divalidasi
                                        </button>
                                    `}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                cardView.innerHTML += card;
            });
        }
        
        function renderTableView(data = validationData) {
            const tbody = document.getElementById('validationTableBody');
            tbody.innerHTML = '';
            
            data.forEach(item => {
                const row = `
                    <tr>
                        <td>
                            <input type="checkbox" class="form-check-input row-checkbox" value="${item.id}" 
                                ${item.validated ? 'disabled' : ''} 
                                onchange="toggleSelection(${item.id})">
                        </td>
                        <td>
                            <img src="${item.photo}" class="rounded" width="50" height="40" style="object-fit: cover;" 
                                onclick="showPhoto('${item.photo}')" alt="Photo">
                        </td>
                        <td>${item.name}</td>
                        <td>${item.nip}</td>
                        <td>${item.dept}</td>
                        <td>${item.time}</td>
                        <td>
                            <span class="status-badge ${item.validated ? 'validated' : 'pending'}">
                                ${item.validated ? 'Tervalidasi' : 'Menunggu'}
                            </span>
                        </td>
                        <td>
                            ${!item.validated ? `
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-success" onclick="validateAttendance(${item.id}, 'hadir')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-warning" onclick="validateAttendance(${item.id}, 'izin')">
                                        <i class="fas fa-calendar"></i>
                                    </button>
                                    <button class="btn btn-danger" onclick="validateAttendance(${item.id}, 'alpha')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            ` : '-'}
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }
        
        function validateAttendance(id, status) {
            const item = validationData.find(v => v.id === id);
            if (item) {
                item.validated = true;
                item.status = status;
                
                showNotification(`Presensi ${item.name} telah divalidasi sebagai ${status}`, 'success');
                
                // Re-render current view
                if (currentView === 'card') {
                    renderCardView();
                } else {
                    renderTableView();
                }
                
                updateCounts();
            }
        }
        
        function approveAll() {
            if (confirmAction('Apakah Anda yakin ingin menyetujui semua presensi yang menunggu validasi?')) {
                validationData.forEach(item => {
                    if (!item.validated) {
                        item.validated = true;
                        item.status = 'hadir';
                    }
                });
                
                showNotification('Semua presensi telah disetujui', 'success');
                
                // Re-render current view
                if (currentView === 'card') {
                    renderCardView();
                } else {
                    renderTableView();
                }
                
                updateCounts();
            }
        }
        
        function filterByStatus(type) {
            let filtered = validationData;
            
            if (type === 'pending') {
                filtered = validationData.filter(v => !v.validated);
            } else if (type === 'today') {
                // In real implementation, filter by today's date
                filtered = validationData;
            }
            
            if (currentView === 'card') {
                renderCardView(filtered);
            } else {
                renderTableView(filtered);
            }
        }
        
        function updateCounts() {
            const pending = validationData.filter(v => !v.validated).length;
            const today = validationData.length; // In real implementation, count today's attendance
            
            document.getElementById('pendingCount').textContent = pending;
            document.getElementById('todayCount').textContent = today;
        }
        
        function refreshData() {
            showNotification('Data telah diperbarui', 'info');
            
            // Simulate data refresh
            setTimeout(() => {
                if (currentView === 'card') {
                    renderCardView();
                } else {
                    renderTableView();
                }
                updateCounts();
            }, 500);
        }
        
        // Initialize
        renderCardView();
        updateCounts();