function generateReport(type) {
            let message = '';
            switch(type) {
                case 'daily':
                    message = 'Meng生成 laporan harian...';
                    break;
                case 'weekly':
                    message = 'Meng生成 laporan mingguan...';
                    break;
                case 'monthly':
                    message = 'Meng生成 laporan bulanan...';
                    break;
                case 'custom':
                    message = 'Meng生成 laporan kustom...';
                    break;
            }
            
            showNotification(message, 'info');
            
            // Simulate report generation
            setTimeout(() => {
                showNotification('Laporan berhasil di生成!', 'success');
            }, 1500);
        }
        
        function emailReport() {
            showNotification('Mengirim laporan via email...', 'info');
            setTimeout(() => {
                showNotification('Laporan berhasil dikirim!', 'success');
            }, 1500);
        }
        
        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            // Trend Chart
            const trendCtx = document.getElementById('trendChart').getContext('2d');
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'],
                    datasets: [{
                        label: 'Hadir',
                        data: [2850, 2920, 2880, 2950, 2900, 2980, 2920, 2960, 2890, 2930, 2842],
                        borderColor: 'rgba(6, 255, 165, 1)',
                        backgroundColor: 'rgba(6, 255, 165, 0.1)',
                        tension: 0.4
                    }, {
                        label: 'Izin',
                        data: [120, 110, 130, 100, 140, 90, 110, 80, 120, 100, 156],
                        borderColor: 'rgba(255, 190, 11, 1)',
                        backgroundColor: 'rgba(255, 190, 11, 0.1)',
                        tension: 0.4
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
            
            // Distribution Chart
            const distCtx = document.getElementById('distributionChart').getContext('2d');
            new Chart(distCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Hadir', 'Izin', 'Alpha'],
                    datasets: [{
                        data: [91.2, 5, 3.8],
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
            
            // Department Chart
            const deptCtx = document.getElementById('departmentChart').getContext('2d');
            new Chart(deptCtx, {
                type: 'bar',
                data: {
                    labels: ['IT Development', 'Human Resources', 'Finance', 'Marketing', 'Operations'],
                    datasets: [{
                        label: 'Hadir (%)',
                        data: [94, 92, 89, 90, 91],
                        backgroundColor: 'rgba(67, 97, 238, 0.8)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        });