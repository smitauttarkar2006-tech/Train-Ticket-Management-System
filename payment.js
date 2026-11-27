// Payment Handling JavaScript

// Initialize payment
function initializePayment(amount, bookingId) {
    const totalAmount = parseFloat(amount);
    
    if (isNaN(totalAmount) || totalAmount <= 0) {
        showAlert('Invalid payment amount', 'danger');
        return false;
    }
    
    // Display payment summary
    displayPaymentSummary(totalAmount, bookingId);
    return true;
}

// Display payment summary
function displayPaymentSummary(amount, bookingId) {
    const summaryDiv = document.getElementById('payment-summary');
    if (!summaryDiv) return;
    
    const html = `
        <div class="card">
            <h3>Payment Summary</h3>
            <table>
                <tr>
                    <td><strong>Booking ID:</strong></td>
                    <td>${bookingId}</td>
                </tr>
                <tr>
                    <td><strong>Total Amount:</strong></td>
                    <td>${formatCurrency(amount)}</td>
                </tr>
            </table>
        </div>
    `;
    
    summaryDiv.innerHTML = html;
}

// Validate payment form
function validatePaymentForm() {
    const cardNumber = document.getElementById('card-number').value.replace(/\s/g, '');
    const cardName = document.getElementById('card-name').value;
    const cardExpiry = document.getElementById('card-expiry').value;
    const cardCVV = document.getElementById('card-cvv').value;
    
    // Validate card number (basic check)
    if (!/^\d{13,19}$/.test(cardNumber)) {
        showAlert('Invalid card number', 'danger');
        return false;
    }
    
    // Validate card holder name
    if (cardName.trim().length < 3) {
        showAlert('Invalid card holder name', 'danger');
        return false;
    }
    
    // Validate expiry date
    if (!/^\d{2}\/\d{2}$/.test(cardExpiry)) {
        showAlert('Expiry date must be in MM/YY format', 'danger');
        return false;
    }
    
    // Validate CVV
    if (!/^\d{3,4}$/.test(cardCVV)) {
        showAlert('Invalid CVV', 'danger');
        return false;
    }
    
    return true;
}

// Process payment
function processPayment(bookingId, amount) {
    // Validate booking id
    if (!bookingId || bookingId <= 0) {
        showAlert('Invalid booking ID. Cannot process payment.', 'danger');
        return false;
    }

    if (!validatePaymentForm()) {
        return false;
    }
    
    // Show loading state
    const submitBtn = document.querySelector('button[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Processing...';
    }
    
    // Simulate payment processing
    setTimeout(() => {
        // In production, send to actual payment gateway
        completePayment(bookingId, amount);
    }, 2000);
    
    return false;
}

// Complete payment
function completePayment(bookingId, amount) {
    // Show success message immediately
    showAlert('Payment successful!', 'success');
    
    // Display success message on page
    const paymentForm = document.getElementById('booking-form') || document.querySelector('form');
    if (paymentForm) {
        paymentForm.style.display = 'none';
    }
    
    const summaryDiv = document.getElementById('payment-summary');
    if (summaryDiv) {
        summaryDiv.innerHTML = `
            <div class="card" style="text-align: center; background-color: #d4edda; border-color: #c3e6cb; color: #155724; padding: 2rem;">
                <h2>✓ Payment Successful!</h2>
                <p style="font-size: 1.1rem; margin: 1rem 0;">Your payment has been processed successfully.</p>
                <p><strong>Booking ID:</strong> ${bookingId}</p>
                <p><strong>Amount Paid:</strong> $${parseFloat(amount).toFixed(2)}</p>
                <p style="margin-top: 1.5rem; color: #155724;">Redirecting to confirmation page...</p>
            </div>
        `;
    }
    
    // Send payment confirmation to server
    fetch('payment_success.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        credentials: 'same-origin',
        body: `booking_id=${bookingId}&amount=${amount}&status=success`
    })
    .then(response => response.text())
    .then(data => {
        // Automatically open invoice in a new tab for download/preview
        try {
            window.open(`download_invoice.php?booking_id=${bookingId}`, '_blank');
        } catch (e) {
            console.warn('Could not open invoice in new tab:', e);
        }
        setTimeout(() => {
            window.location.href = `payment_success.php?booking_id=${bookingId}`;
        }, 3000);
    })
    .catch(error => {
        console.error('Payment error:', error);
        showAlert('Payment failed. Please try again.', 'danger');
        const submitBtn = document.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Pay Now';
        }
    });
}

// Format card number input
function formatCardNumber(input) {
    let value = input.value.replace(/\s/g, '');
    let formattedValue = '';
    
    for (let i = 0; i < value.length; i++) {
        if (i > 0 && i % 4 === 0) {
            formattedValue += ' ';
        }
        formattedValue += value[i];
    }
    
    input.value = formattedValue;
}

// Format expiry date input
function formatExpiryDate(input) {
    let value = input.value.replace(/\D/g, '');
    
    if (value.length >= 2) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4);
    }
    
    input.value = value;
}

// Detect card type
function detectCardType(cardNumber) {
    const cardTypes = {
        visa: /^4[0-9]{12}(?:[0-9]{3})?$/,
        mastercard: /^5[1-5][0-9]{14}$/,
        amex: /^3[47][0-9]{13}$/,
        discover: /^6(?:011|5[0-9]{2})[0-9]{12}$/
    };
    
    for (const [type, pattern] of Object.entries(cardTypes)) {
        if (pattern.test(cardNumber.replace(/\s/g, ''))) {
            return type;
        }
    }
    
    return null;
}

// Initialize payment page
document.addEventListener('DOMContentLoaded', function() {
    const cardNumberInput = document.getElementById('card-number');
    const expiryInput = document.getElementById('card-expiry');
    
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function() {
            formatCardNumber(this);
            const cardType = detectCardType(this.value);
            if (cardType) {
                console.log('Card type:', cardType);
            }
        });
    }
    
    if (expiryInput) {
        expiryInput.addEventListener('input', function() {
            formatExpiryDate(this);
        });
    }
});

// Export functions
window.initializePayment = initializePayment;
window.processPayment = processPayment;
window.validatePaymentForm = validatePaymentForm;
