/**
 * DIPRS - Diabetes Risk Prediction System
 * Patient Portal Interactive Controller Engine (Ultra Clean Edition)
 * @author Undergraduate FYP Project
 * @version 2.7
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ==========================================================================
    // SIDEBAR NAVIGATION MATRIX CONTROLLER
    // ==========================================================================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.toggle('closed');
        });
    }
});