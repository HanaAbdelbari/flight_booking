document.addEventListener('DOMContentLoaded', () => {

    // 1. Set today's date as minimum for date inputs
    const today = new Date().toISOString().split('T')[0];
    document.querySelectorAll('.date-input').forEach(input => {
        input.setAttribute('min', today);
    });

    // 2. Redirect to searcheditem page on click
    const searchBtn = document.querySelector('.btn-search');
    if (searchBtn) {
        searchBtn.addEventListener('click', () => {
            // Change 'searcheditem.html' to your target file path
            window.location.href = 'searcheditem.html';
        });
    }

    // 3. Manual Shadow Control for Cards
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.boxShadow = '0 8px 24px rgba(0,0,0,0.12)';
        });
        card.addEventListener('mouseleave', () => {
            card.style.boxShadow = 'none';
        });
    });

});