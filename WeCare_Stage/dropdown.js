document.addEventListener('DOMContentLoaded', function() {
    const dropdowns = document.querySelectorAll('.user-dropdown');
    
    // Toggle dropdown when button is clicked
    dropdowns.forEach(dropdown => {
        const button = dropdown.querySelector('.cta-button.doc-admin.logged-in');
        if (button) {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('active');
                const menu = dropdown.querySelector('.dropdown-menu');
                menu.classList.toggle('show');
            });
        }
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function() {
        dropdowns.forEach(dropdown => {
            dropdown.classList.remove('active');
            const menu = dropdown.querySelector('.dropdown-menu');
            if (menu) menu.classList.remove('show');
        });
    });
  });
  