// history.js - Modal functionality for History Page
document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.read-more-btn');
    const modals = document.querySelectorAll('.modal');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            const modalId = btn.parentElement.getAttribute('data-modal');
            document.getElementById(modalId).style.display = 'block';
        });
    });

    modals.forEach(modal => {
        modal.querySelector('.close').addEventListener('click', () => {
            modal.style.display = 'none';
        });
    });

    window.addEventListener('click', (e) => {
        modals.forEach(modal => {
            if (e.target == modal) {
                modal.style.display = 'none';
            }
        });
    });
});
