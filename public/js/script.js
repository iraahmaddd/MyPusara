// Toggle paparan pelan kubur
function toggleMap() {
    const map = document.getElementById('pelanKubur');
    map.style.display = (map.style.display === 'none') ? 'block' : 'none';
}

// Fungsi pilih plot
function selectPlot(element) {
    // Abaikan klik jika plot tidak boleh digunakan
    if (element.classList.contains('reserved') || element.classList.contains('inactive')) {
        return;
    }

    document.querySelectorAll('.plot').forEach(el => {
        el.classList.remove('selected');
    });

    // Highlight plot yang dipilih dan isi hidden input
    element.classList.add('selected');
    document.getElementById('kubur_id').value = element.dataset.id;

       // Debug log
    console.log("Plot dipilih: " + element.dataset.id);
}

// Bila awak klik satu plot, awak boleh buka "Developer Tools" > Console tab di browser (tekan F12 atau Ctrl + Shift + I), dan nampak:
