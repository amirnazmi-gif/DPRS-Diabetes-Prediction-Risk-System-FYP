/**
 * DIPRS Async Interaction Hub - Feedback Module
 */

// Membuka modal maklum balas dengan parameter tersaring
function openMessageModal(sender, date, message) {
    const modal = document.getElementById("messageModal");
    
    document.getElementById("modalSender").innerHTML = sender;
    document.getElementById("modalDate").textContent = date;
    document.getElementById("modalText").innerHTML = message;
    
    modal.style.display = "block";
    document.body.style.overflow = "hidden"; // Sekat fungsi tatalan skrin belakang
}

// Menutup modal maklum balas
function closeMessageModal() {
    const modal = document.getElementById("messageModal");
    modal.style.display = "none";
    document.body.style.overflow = "auto"; // Kembalikan fungsi tatalan skrin
}

// Menutup modal secara automatik jika pengguna klik di luar kawasan putih kotak modal
window.onclick = function(event) {
    const modal = document.getElementById("messageModal");
    if (event.target == modal) {
        closeMessageModal();
    }
}