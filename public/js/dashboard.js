// Weekly Chart
        const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
        new Chart(weeklyCtx, {
            type: 'bar',
            data: {
                labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
                datasets: [{
                    label: 'Hadir',
                    data: [145, 142, 148, 140, 142, 120, 50],
                    backgroundColor: 'rgba(6, 255, 165, 0.8)',
                }, {
                    label: 'Izin',
                    data: [8, 10, 5, 12, 8, 25, 10],
                    backgroundColor: 'rgba(255, 190, 11, 0.8)',
                }, {
                    label: 'Alpha',
                    data: [3, 4, 3, 4, 6, 11, 96],
                    backgroundColor: 'rgba(255, 0, 110, 0.8)',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        // Pie Chart
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Izin', 'Alpha'],
                datasets: [{
                    data: [91, 5, 4],
                    backgroundColor: [
                        'rgba(6, 255, 165, 0.8)',
                        'rgba(255, 190, 11, 0.8)',
                        'rgba(255, 0, 110, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });