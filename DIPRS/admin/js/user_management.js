/**
 * DIPRS - Dynamic User Real-time Searching Framework
 */
function searchTable() {
    const input = document.getElementById("searchInput");
    const filter = input.value.toUpperCase();
    const table = document.getElementById("userTable");
    const tr = table.getElementsByTagName("tr");
    
    // Gelung bermula dari indeks 1 untuk melangkau elemen <th> header jadual
    for (let i = 1; i < tr.length; i++) {
        const tdName = tr[i].getElementsByTagName("td")[1];     // Lajur Full Name
        const tdUsername = tr[i].getElementsByTagName("td")[2]; // Lajur Username
        
        if (tdName || tdUsername) {
            const txtName = tdName.textContent || tdName.innerText;
            const txtUsername = tdUsername.textContent || tdUsername.innerText;
            
            // Padanan carian fleksibel (Boleh cari guna Nama Penuh ATAU Username)
            if (txtName.toUpperCase().indexOf(filter) > -1 || txtUsername.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}