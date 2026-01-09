let stream = null;
        let hasCheckedIn = false;
        
        // Start camera
        async function startCamera() {
            try {
                const video = document.getElementById('webcam');
                stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { 
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    } 
                });
                video.srcObject = stream;
                
                document.getElementById('startCamera').disabled = true;
                document.getElementById('captureBtn').disabled = false;
                
                showNotification('Kamera berhasil diaktifkan', 'success');
            } catch (err) {
                console.error('Error accessing camera:', err);
                showNotification('Tidak dapat mengakses kamera. Pastikan kamera diizinkan.', 'error');
            }
        }
        
        // Capture photo
        function capturePhoto() {
            const video = document.getElementById('webcam');
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');
            
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0);
            
            const imageData = canvas.toDataURL('image/jpeg');
            document.getElementById('capturedImage').src = imageData;
            
            // Show preview
            document.getElementById('capturedPreview').classList.add('show');
            
            // Update status
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            
            if (!hasCheckedIn) {
                document.getElementById('checkInTime').textContent = timeString;
                document.getElementById('attendanceStatus').textContent = 'Hadir';
                document.getElementById('attendanceStatus').className = 'status-badge hadir';
                hasCheckedIn = true;
                
                // Save attendance data
                const attendanceData = {
                    nip: '2021001234',
                    name: 'Andi Pratama',
                    checkIn: timeString,
                    photo: imageData,
                    date: now.toISOString().split('T')[0]
                };
                
                saveToLocalStorage('todayAttendance', attendanceData);
            } else {
                document.getElementById('checkOutTime').textContent = timeString;
            }
            
            // Disable capture button
            document.getElementById('captureBtn').disabled = true;
            
            // Stop camera after 3 seconds
            setTimeout(() => {
                stopCamera();
            }, 3000);
            
            showNotification('Presensi berhasil dicatat!', 'success');
        }
        
        // Stop camera
        function stopCamera() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
            
            const video = document.getElementById('webcam');
            video.srcObject = null;
            
            document.getElementById('startCamera').disabled = false;
            document.getElementById('captureBtn').disabled = true;
        }
        
        // Check if already checked in today
        function checkTodayAttendance() {
            const todayAttendance = getFromLocalStorage('todayAttendance');
            if (todayAttendance) {
                const today = new Date().toISOString().split('T')[0];
                if (todayAttendance.date === today) {
                    document.getElementById('checkInTime').textContent = todayAttendance.checkIn;
                    document.getElementById('attendanceStatus').textContent = 'Hadir';
                    document.getElementById('attendanceStatus').className = 'status-badge hadir';
                    hasCheckedIn = true;
                }
            }
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            checkTodayAttendance();
        });