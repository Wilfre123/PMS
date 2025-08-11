// Modal functions
function openAddItemModal(categoryName) {
    const modal = document.getElementById('addItemModal');
    document.getElementById('categoryName').value = categoryName;
    document.querySelector('.modal-title').textContent = `Add Item to ${categoryName}`;
    
    // Show modal with smooth transition
    modal.classList.add('is-visible');
    document.body.classList.add('modal-open');
}

function closeModal() {
    const modal = document.getElementById('addItemModal');
    
    // Start fade out animation
    modal.style.opacity = '0';
    
    // Wait for animation to complete before hiding
    setTimeout(() => {
        modal.classList.remove('is-visible');
        document.body.classList.remove('modal-open');
        document.getElementById('itemForm').reset();
        modal.style.opacity = ''; // Reset opacity for next opening
    }, 300); // Match this with your CSS transition duration
}

// Close when clicking outside modal content
document.addEventListener('click', function(e) {
    const modal = document.getElementById('addItemModal');
    if (e.target === modal) {
        closeModal();
    }
});

// Close when pressing Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});

// Form submission handler
document.getElementById('itemForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form values and process them...
    
    // Then close modal
    closeModal();
});