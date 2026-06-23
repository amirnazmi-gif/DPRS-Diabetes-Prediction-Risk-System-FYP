
document.addEventListener('DOMContentLoaded', function() {
    const detailButtons = document.querySelectorAll('.view-details-btn');
    const detailsModal = document.getElementById('detailsModal');
    const closeModal = document.querySelector('.history-close-modal');

    // Ingestion flow parsing elements
    if (detailButtons.length > 0 && detailsModal) {
        detailButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                // Ambil nilai dari HTML dataset attributes
                document.getElementById('modalTestId').innerText = this.dataset.id;
                document.getElementById('m-age').innerText = this.dataset.age;
                document.getElementById('m-gender').innerText = this.dataset.gender;
                document.getElementById('m-height').innerText = this.dataset.height;
                document.getElementById('m-weight').innerText = this.dataset.weight;
                document.getElementById('m-steps').innerText = this.dataset.steps;
                document.getElementById('m-sleep').innerText = this.dataset.sleep;
                document.getElementById('m-water').innerText = this.dataset.water;
                document.getElementById('m-calories').innerText = this.dataset.calories;
                document.getElementById('m-hr').innerText = this.dataset.hr;
                document.getElementById('m-smoking').innerText = this.dataset.smoking;
                document.getElementById('m-alcohol').innerText = this.dataset.alcohol;
                document.getElementById('m-family').innerText = this.dataset.family;
                document.getElementById('m-bp').innerText = this.dataset.bp;
                document.getElementById('m-cholesterol').innerText = this.dataset.cholesterol;

                // Set warna text badge risiko pada footer modal
                const risk = this.dataset.risk;
                const badgeContainer = document.getElementById('modalRiskBadge');
                if (risk === 'High Risk' || risk === 'High') {
                    badgeContainer.innerHTML = `<span class="badge-high"><i class="fa-solid fa-triangle-exclamation me-1"></i> High Risk</span>`;
                } else {
                    badgeContainer.innerHTML = `<span class="badge-low"><i class="fa-solid fa-shield-check me-1"></i> Low Risk</span>`;
                }

                // Tampilkan modal pop-up
                detailsModal.classList.add('show');
            });
        });

        // Event listener tutup modal tekan 'X'
        if (closeModal) {
            closeModal.addEventListener('click', function() {
                detailsModal.classList.remove('show');
            });
        }

        // Event listener tutup modal klik luar kotak putih
        window.addEventListener('click', function(e) {
            if (e.target === detailsModal) {
                detailsModal.classList.remove('show');
            }
        });
    }
});