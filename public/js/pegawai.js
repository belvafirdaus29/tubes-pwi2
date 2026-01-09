// Sample data
        let pegawaiData = [
            { id: 1, nip: '2021001234', nama: 'Andi Pratama', email: 'andi@company.com', departemen: 'IT', jabatan: 'Software Engineer', status: 'active', photo: 'https://picsum.photos/seed/andi/100/100' },
            { id: 2, nip: '2021001235', nama: 'Siti Nurhaliza', email: 'siti@company.com', departemen: 'HR', jabatan: 'HR Manager', status: 'active', photo: 'https://picsum.photos/seed/siti/100/100' },
            { id: 3, nip: '2021001236', nama: 'Budi Santoso', email: 'budi@company.com', departemen: 'Finance', jabatan: 'Accountant', status: 'active', photo: 'https://picsum.photos/seed/budi/100/100' },
            { id: 4, nip: '2021001237', nama: 'Rina Wijaya', email: 'rina@company.com', departemen: 'Marketing', jabatan: 'Marketing Staff', status: 'inactive', photo: 'https://picsum.photos/seed/rina/100/100' },
            { id: 5, nip: '2021001238', nama: 'Ahmad Fauzi', email: 'ahmad@company.com', departemen: 'IT', jabatan: 'UI/UX Designer', status: 'active', photo: 'https://picsum.photos/seed/ahmad/100/100' }
        ];
        
        let editingId = null;
        
        function renderTable(data = pegawaiData) {
            const tbody = document.getElementById('pegawaiTableBody');
            tbody.innerHTML = '';
            
            data.forEach((pegawai, index) => {
                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>
                            <img src="${pegawai.photo}" class="employee-photo" alt="${pegawai.nama}">
                        </td>
                        <td>${pegawai.nip}</td>
                        <td>${pegawai.nama}</td>
                        <td>${pegawai.email}</td>
                        <td>${pegawai.departemen}</td>
                        <td>${pegawai.jabatan}</td>
                        <td>
                            <span class="badge ${pegawai.status === 'active' ? 'bg-success' : 'bg-danger'}">
                                ${pegawai.status === 'active' ? 'Aktif' : 'Tidak Aktif'}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning btn-action" onclick="editPegawai(${pegawai.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-info btn-action" onclick="viewPegawai(${pegawai.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-danger btn-action" onclick="deletePegawai(${pegawai.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }
        
        function previewPhoto(event) {
            const file = event.target.files[0];
            if (file) {
                // Validate file
                if (!FileHelper.isImage(file)) {
                    showNotification('File harus berupa gambar', 'error');
                    return;
                }
                
                if (!FileHelper.isSizeValid(file, 5)) {
                    showNotification('Ukuran file maksimal 5MB', 'error');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('photoPreview').src = e.target.result;
                    document.getElementById('photoPreview').style.display = 'block';
                    document.getElementById('photoPlaceholder').style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        }
        
        function editPegawai(id) {
            const pegawai = pegawaiData.find(p => p.id === id);
            if (pegawai) {
                editingId = id;
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-edit me-2"></i>Edit Pegawai';
                FormHelper.populate(document.getElementById('pegawaiForm'), pegawai);
                
                // Show photo if exists
                if (pegawai.photo) {
                    document.getElementById('photoPreview').src = pegawai.photo;
                    document.getElementById('photoPreview').style.display = 'block';
                    document.getElementById('photoPlaceholder').style.display = 'none';
                }
                
                showModal('pegawaiModal');
            }
        }
        
        function viewPegawai(id) {
            const pegawai = pegawaiData.find(p => p.id === id);
            if (pegawai) {
                const details = `
                    NIP: ${pegawai.nip}
                    Nama: ${pegawai.nama}
                    Email: ${pegawai.email}
                    Departemen: ${pegawai.departemen}
                    Jabatan: ${pegawai.jabatan}
                    Status: ${pegawai.status === 'active' ? 'Aktif' : 'Tidak Aktif'}
                `;
                alert(`Detail Pegawai:\n\n${details}`);
            }
        }
        
        function deletePegawai(id) {
            if (confirmAction('Apakah Anda yakin ingin menghapus data pegawai ini?')) {
                pegawaiData = pegawaiData.filter(p => p.id !== id);
                renderTable();
                showNotification('Pegawai berhasil dihapus', 'success');
            }
        }
        
        function savePegawai() {
            const form = document.getElementById('pegawaiForm');
            const rules = {
                nip: ['required'],
                nama: ['required', {min: 3}],
                email: ['required', 'email'],
                departemen: ['required'],
                jabatan: ['required']
            };
            
            if (!FormHelper.validate(form, rules)) {
                return;
            }
            
            const formData = FormHelper.serialize(form);
            
            if (editingId) {
                const index = pegawaiData.findIndex(p => p.id === editingId);
                pegawaiData[index] = { ...pegawaiData[index], ...formData };
                showNotification('Data pegawai berhasil diperbarui', 'success');
            } else {
                pegawaiData.push({ id: Date.now(), ...formData });
                showNotification('Pegawai baru berhasil ditambahkan', 'success');
            }
            
            renderTable();
            hideModal('pegawaiModal');
            FormHelper.clear(form);
        }
        
        // Search functionality with debounce
        document.getElementById('searchInput').addEventListener('input', 
            debounce(function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const filtered = pegawaiData.filter(p => 
                    p.nama.toLowerCase().includes(searchTerm) || 
                    p.nip.includes(searchTerm) ||
                    p.email.toLowerCase().includes(searchTerm)
                );
                renderTable(filtered);
            }, 300)
        );
        
        // Filter functionality
        document.getElementById('departmentFilter').addEventListener('change', filterData);
        document.getElementById('statusFilter').addEventListener('change', filterData);
        
        function filterData() {
            const deptFilter = document.getElementById('departmentFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;
            
            let filtered = pegawaiData;
            
            if (deptFilter) {
                filtered = filtered.filter(p => p.departemen === deptFilter);
            }
            
            if (statusFilter) {
                filtered = filtered.filter(p => p.status === statusFilter);
            }
            
            renderTable(filtered);
        }
        
        // Reset modal when hidden
        document.getElementById('pegawaiModal').addEventListener('hidden.bs.modal', function() {
            FormHelper.clear(document.getElementById('pegawaiForm'));
            document.getElementById('photoPreview').style.display = 'none';
            document.getElementById('photoPlaceholder').style.display = 'block';
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus me-2"></i>Tambah Pegawai Baru';
            editingId = null;
        });
        
        // Initialize table
        renderTable();