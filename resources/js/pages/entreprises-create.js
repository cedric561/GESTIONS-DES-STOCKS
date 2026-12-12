// Page module for enterprises create
document.addEventListener('DOMContentLoaded', function() {
    // Initialize form validation and interactions
    const form = document.getElementById('entreprise-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Basic validation - prevent submission if required fields empty
            const nom = document.getElementById('nom');
            if (!nom.value.trim()) {
                e.preventDefault();
                alert('Le nom de l\'entreprise est requis');
            }
        });
    }
});