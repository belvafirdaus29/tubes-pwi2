// Sample attendance data
        const attendanceData = [
            { id: 1, date: '2023-11-24', name: 'Andi Pratama', nip: '2021001234', dept: 'IT', checkIn: '08:15', checkOut: '17:30', photo: 'https://picsum.photos/seed/attend1/200/200', status: 'hadir', note: '-' },
            { id: 2, date: '2023-11-24', name: 'Siti Nurhaliza', nip: '2021001235', dept: 'HR', checkIn: '08:22', checkOut: '17:15', photo: 'https://picsum.photos/seed/attend2/200/200', status: 'hadir', note: '-' },
            { id: 3, date: '2023-11-24', name: 'Budi Santoso', nip: '2021001236', dept: 'Finance', checkIn: '08:30', checkOut: '17:45', photo: 'https://picsum.photos/seed/attend3/200/200', status: 'hadir', note: '-' },
            { id: 4, date: '2023-11-24', name: 'Rina Wijaya', nip: '2021001237', dept: 'Marketing', checkIn: '-', checkOut: '-', photo: '-', status: 'izin', note: 'Sakit - Surat Dokter' },
            { id: 5, date: '2023-11-24', name: 'Ahmad Fauzi', nip: '2021001238', dept: 'IT', checkIn: '-', checkOut: '-', photo: '-', status: 'alpha', note: 'Tanpa Keterangan' }
        ];
        
        function renderTable(data = attendanceData) {
            const tbody = document.getElementById('attendanceTableBody');
            tbody.innerHTML = '';
            
            data.forEach(record => {
                const row = `
                    <tr>
                        <td>${DateHelper.format(record.date, 'medium')}</td>
                        <td>${record.name}</td>
                        <td>${record.nip}</td>
                        <td>${record.dept}</td>
                        <td>${record.checkIn}</td>
                        <td>${record.checkOut}</td>
                        <td>
                            ${record.photo !== '-' ? 
                                `<img src="${record.photo}" class="attendance-photo" onclick="showPhoto('${record.photo}')" alt="Photo">` : 
                                '-'
                            }
                        </td>
                        <td>
                            <span class="status-badge ${record.status}">
                                ${getStatusText(record.status)}
                            </span>
                        </td>
                        <td>${record.note}</td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
            
            updateStats(data);
        }
        
        function getStatusText(status) {
            const statusMap = {
                'hadir': 'Hadir',
                'izin': 'Izin/Sakit',
                'alpha': 'Alpha'
            };
            return statusMap[status] || status;
        }
        
        function updateStats(data) {
            const hadir = data.filter(d => d.status === 'hadir').length;
            const izin = data.filter(d => d.status === 'izin').length;
            const alpha = data.filter(d => d.status === 'alpha').length;
            
            document.getElementById('totalHadir').textContent = formatNumber(hadir);
            document.getElementById('totalIzin').textContent = formatNumber(izin);
            document.getElementById('totalAlpha').textContent = formatNumber(alpha);
        }
        
        function applyFilters() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const dept = document.getElementById('deptFilter').value;
            const status = document.getElementById('statusFilter').value;
            
            let filtered = attendanceData;
            
            if (startDate && endDate) {
                filtered = filtered.filter(record => 
                    record.date >= startDate && record.date <= endDate
                );
            }
            
            if (dept) {
                filtered = filtered.filter(record => record.dept === dept);
            }
            
            if (status) {
                filtered = filtered.filter(record => record.status === status);
            }
            
            renderTable(filtered);
            showNotification('Filter diterapkan', 'success');
        }
        
        // Initialize table
        renderTable();