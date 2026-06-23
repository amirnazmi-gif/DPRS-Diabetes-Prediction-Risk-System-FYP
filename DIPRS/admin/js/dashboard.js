
document.addEventListener("DOMContentLoaded", function() {
    
    // 1. CARTA nisbah RISIKO DIABETES (Doughnut Chart)
    const ctxRatio = document.getElementById('riskRatioChart').getContext('2d');
    new Chart(ctxRatio, {
        type: 'doughnut',
        data: {
            labels: ['High Risk', 'Low Risk'],
            datasets: [{
                data: riskRatioRawData,
                backgroundColor: ['#ff4b2b', '#38ef7d'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // 2. CARTA TABURAN KUMPULAN UMUR VS RISIKO (Bar Stacked Chart)
    const ctxAge = document.getElementById('ageRiskChart').getContext('2d');
    new Chart(ctxAge, {
        type: 'bar',
        data: {
            labels: ['18-29', '30-49', '50-64', '65+'],
            datasets: [
                { label: 'High Risk', data: ageHighRawData, backgroundColor: '#ff4b2b' },
                { label: 'Low Risk', data: ageLowRawData, backgroundColor: '#38ef7d' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { x: { stacked: true }, y: { stacked: true } },
            plugins: { legend: { position: 'bottom' } }
        }
    });

   // 3. CARTA HUBUNGAN TEKANAN DARAH VS RISIKO DIABETES (Bar Chart - Grouped)
    const ctxBp = document.getElementById('bpRiskChart').getContext('2d');
    new Chart(ctxBp, {
        type: 'bar',
        data: {
            labels: ['Normal BP', 'High BP'],
            datasets: [
                { label: 'High Risk', data: bpHighRawData, backgroundColor: '#ff4b2b' },
                { label: 'Low Risk', data: bpLowRawData, backgroundColor: '#38ef7d' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });


    const ctxChol = document.getElementById('cholRiskChart').getContext('2d');
    new Chart(ctxChol, {
        type: 'bar',
        data: {
            labels: ['Normal Cholesterol', 'High Cholesterol'],
            datasets: [
                { label: 'High Risk', data: cholHighRawData, backgroundColor: '#ff4b2b' },
                { label: 'Low Risk', data: cholLowRawData, backgroundColor: '#38ef7d' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

 
    const ctxSleep = document.getElementById('sleepHoursChart').getContext('2d');
    new Chart(ctxSleep, {
        type: 'bar',
        data: {
            labels: ['<6 Hours', '6-8 Hours', '>8 Hours'],
            datasets: [
                { label: 'High Risk', data: sleepHighRawData, backgroundColor: '#ff4b2b' },
                { label: 'Low Risk', data: sleepLowRawData, backgroundColor: '#38ef7d' }
            ]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    const ctxChronology = document.getElementById('caseChronologyChart').getContext('2d');
    new Chart(ctxChronology, {
        type: 'line',
        data: {
            labels: chronologyLabels,
            datasets: [{
                label: 'Number of predictions',
                data: chronologyRawData,
                borderColor: '#9a55ff',
                backgroundColor: 'rgba(154, 85, 255, 0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
});