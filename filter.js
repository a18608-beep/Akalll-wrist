
function sortWatches(order) {
    const watchesGrid = document.querySelector('.watches-grid');
    const watchCards = Array.from(document.querySelectorAll('.watch-card'));
    
    if (watchCards.length === 0) return;
    
    // Extract price from each watch
    watchCards.forEach(card => {
        const priceElement = card.querySelector('.watch-price');
        if (priceElement) {
            let priceText = priceElement.textContent;
            // Convert price to number (e.g., "€ 12.500" -> 12500)
            let price = parseFloat(priceText.replace('€', '').replace(/\./g, '').replace(',', '.').trim());
            card.dataset.price = price;
        }
    });
    
    // Sort
    if (order === 'lowest') {
        watchCards.sort((a, b) => parseFloat(a.dataset.price) - parseFloat(b.dataset.price));
    } else if (order === 'highest') {
        watchCards.sort((a, b) => parseFloat(b.dataset.price) - parseFloat(a.dataset.price));
    }
    
    // Clear grid and append sorted watches
    watchCards.forEach(card => card.remove());
    watchCards.forEach(card => watchesGrid.appendChild(card));
    
    // Update active state of buttons
    const lowBtn = document.getElementById('sort-lowest');
    const highBtn = document.getElementById('sort-highest');
    
    if (order === 'lowest') {
        lowBtn.classList.add('active');
        highBtn.classList.remove('active');
    } else if (order === 'highest') {
        highBtn.classList.add('active');
        lowBtn.classList.remove('active');
    }
}

function resetSort() {
    location.reload(); 
}

// Add event listeners when page loads
document.addEventListener('DOMContentLoaded', function() {
    const sortLowest = document.getElementById('sort-lowest');
    const sortHighest = document.getElementById('sort-highest');
    const resetSortBtn = document.getElementById('reset-sort');
    
    if (sortLowest) {
        sortLowest.addEventListener('click', function() { sortWatches('lowest'); });
    }
    if (sortHighest) {
        sortHighest.addEventListener('click', function() { sortWatches('highest'); });
    }
    if (resetSortBtn) {
        resetSortBtn.addEventListener('click', resetSort);
    }
});