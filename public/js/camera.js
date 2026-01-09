class CameraCapture {
    constructor() {
        this.stream = null;
        this.videoElement = document.getElementById('webcam');
    }

    async startCamera() {
        try {
            this.stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    width: { ideal: 1280 },
                    height: { ideal: 720 }
                },
                audio: false
            });
            
            this.videoElement.srcObject = this.stream;
            return true;
        } catch (error) {
            console.error('Error accessing camera:', error);
            alert('Tidak dapat mengakses kamera. Pastikan izin kamera telah diberikan.');
            return false;
        }
    }

    capturePhoto() {
        const canvas = document.createElement('canvas');
        canvas.width = this.videoElement.videoWidth;
        canvas.height = this.videoElement.videoHeight;
        
        const context = canvas.getContext('2d');
        context.drawImage(this.videoElement, 0, 0);
        
        return canvas.toDataURL('image/png');
    }

    stopCamera() {
        if (this.stream) {
            this.stream.getTracks().forEach(track => track.stop());
            this.stream = null;
        }
    }

    async submitPresensi(type, pegawaiId) {
        const photoBase64 = this.capturePhoto();
        
        try {
            const response = await fetch('/presensi', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    pegawai_id: pegawaiId,
                    foto: photoBase64,
                    type: type,
                    lokasi: await this.getLocation()
                })
            });

            const data = await response.json();
            
            if (data.success) {
                alert('Presensi berhasil disimpan!');
                location.reload();
            } else {
                alert('Gagal menyimpan presensi: ' + data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menyimpan presensi');
        }
    }

    async getLocation() {
        return new Promise((resolve) => {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        resolve(`${position.coords.latitude},${position.coords.longitude}`);
                    },
                    () => resolve(null)
                );
            } else {
                resolve(null);
            }
        });
    }
}

// Initialize camera
const camera = new CameraCapture();