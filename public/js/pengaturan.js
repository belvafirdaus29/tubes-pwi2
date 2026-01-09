// Toggle switch status text
        function updateSwitchStatus(switchId, statusId) {
            const switchElement = document.getElementById(switchId);
            const statusElement = document.getElementById(statusId);
            
            switchElement.addEventListener('change', function() {
                statusElement.textContent = this.checked ? 'Aktif' : 'Nonaktif';
            });
        }
        
        // Initialize all switches
        document.addEventListener('DOMContentLoaded', function() {
            updateSwitchStatus('locationBased', 'locationStatus');
            updateSwitchStatus('emailNotifications', 'emailStatus');
            updateSwitchStatus('checkInNotification', 'checkInStatus');
            updateSwitchStatus('lateNotification', 'lateStatus');
            updateSwitchStatus('absentNotification', 'absentStatus');
            updateSwitchStatus('twoFactorAuth', 'twoFactorStatus');
            updateSwitchStatus('autoBackup', 'backupStatus');
        });
        
        // Save all settings
        function saveAllSettings() {
            const settings = {
                general: {
                    companyName: document.getElementById('companyName').value,
                    timezone: document.getElementById('timezone').value,
                    language: document.getElementById('language').value,
                    dateFormat: document.getElementById('dateFormat').value
                },
                attendance: {
                    checkInTime: document.getElementById('checkInTime').value,
                    checkOutTime: document.getElementById('checkOutTime').value,
                    lateTolerance: document.getElementById('lateTolerance').value,
                    locationBased: document.getElementById('locationBased').checked
                },
                notifications: {
                    emailNotifications: document.getElementById('emailNotifications').checked,
                    checkInNotification: document.getElementById('checkInNotification').checked,
                    lateNotification: document.getElementById('lateNotification').checked,
                    absentNotification: document.getElementById('absentNotification').checked
                },
                security: {
                    minPasswordLength: document.getElementById('minPasswordLength').value,
                    sessionTimeout: document.getElementById('sessionTimeout').value,
                    twoFactorAuth: document.getElementById('twoFactorAuth').checked
                },
                backup: {
                    autoBackup: document.getElementById('autoBackup').checked,
                    backupFrequency: document.getElementById('backupFrequency').value,
                    backupLocation: document.getElementById('backupLocation').value
                }
            };
            
            // Save to localStorage
            saveToLocalStorage('systemSettings', settings);
            
            showNotification('Pengaturan berhasil disimpan!', 'success');
        }
        
        // Perform backup
        function performBackup() {
            showNotification('Memulai backup data...', 'info');
            
            setTimeout(() => {
                showNotification('Backup berhasil diselesaikan!', 'success');
            }, 2000);
        }
        
        // Restore backup
        function restoreBackup() {
            if (confirmAction('Apakah Anda yakin ingin restore backup? Data saat ini akan ditimpa.')) {
                showNotification('Memulai restore backup...', 'info');
                
                setTimeout(() => {
                    showNotification('Backup berhasil di-restore!', 'success');
                }, 2000);
            }
        }
        
        // Load saved settings on page load
        document.addEventListener('DOMContentLoaded', function() {
            const savedSettings = getFromLocalStorage('systemSettings');
            if (savedSettings) {
                // Apply saved settings to form elements
                if (savedSettings.general) {
                    document.getElementById('companyName').value = savedSettings.general.companyName || '';
                    document.getElementById('timezone').value = savedSettings.general.timezone || 'WIB';
                    document.getElementById('language').value = savedSettings.general.language || 'id';
                    document.getElementById('dateFormat').value = savedSettings.general.dateFormat || 'DD/MM/YYYY';
                }
                
                // Apply other settings...
            }
        });