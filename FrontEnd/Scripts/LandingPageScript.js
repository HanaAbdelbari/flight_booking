// Set today's date as minimum for date inputs
const today = new Date().toISOString().split('T')[0];
document.querySelectorAll('input[type="date"]').forEach(input => {
    input.setAttribute('min', today);
});

// Search button click
document.querySelector('.btn-search').addEventListener('click', () => {
    // alert('Search functionality would be implemented here!');
    event.preventDefault(); // Stops page from refreshing before the redirect
    window.location.href = 'SearchedFlight.html';

});

// Card hover shadow
document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.style.boxShadow = '0 4px 20px rgba(0,0,0,0.15)';
    });
    card.addEventListener('mouseleave', () => {
        card.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
    });
});
