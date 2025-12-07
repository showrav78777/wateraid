// Registration Form Handler
document.addEventListener('DOMContentLoaded', function() {
    const registrationForm = document.getElementById('registrationForm');
    const alertDiv = document.getElementById('registrationAlert');

    registrationForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        // Get form data
        const formData = {
            fullName: document.getElementById('fullName').value.trim(),
            email: document.getElementById('email').value.trim(),
            phone: document.getElementById('phone').value.trim(),
            organization: document.getElementById('organization').value.trim(),
            participationType: document.getElementById('participationType').value,
            dietaryRestriction: document.getElementById('dietaryRestriction').value.trim(),
            additionalComments: document.getElementById('additionalComments').value.trim()
        };

        // Validate required fields
        if (!formData.fullName || !formData.email || !formData.phone || !formData.organization || !formData.participationType) {
            showAlert('Please fill in all required fields.', 'danger');
            return;
        }

        // Validate email format
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(formData.email)) {
            showAlert('Please enter a valid email address.', 'danger');
            return;
        }

        try {
            // Send data to PHP backend
            const response = await fetch('api/register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                showAlert('Registration submitted successfully! You will receive a confirmation email within 24 hours.', 'success');
                registrationForm.reset();
            } else {
                showAlert(result.message || 'An error occurred. Please try again.', 'danger');
            }
        } catch (error) {
            console.error('Error:', error);
            showAlert('Network error. Please check your connection and try again.', 'danger');
        }
    });

    function showAlert(message, type) {
        alertDiv.className = `alert alert-${type} mt-3`;
        alertDiv.textContent = message;
        alertDiv.style.display = 'block';

        // Scroll to alert
        alertDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

        // Hide alert after 5 seconds
        setTimeout(() => {
            alertDiv.style.display = 'none';
        }, 5000);
    }
});

