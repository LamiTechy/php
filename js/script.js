// Delivery Tracking System - Main JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Track Package Function
    window.trackPackage = function() {
        const trackingNumber = document.getElementById('trackingNumber').value.trim();
        
        if (!trackingNumber) {
            showAlert('Please enter a tracking number', 'warning');
            return;
        }
        
        // Show loading
        const resultsDiv = document.getElementById('trackingResults');
        resultsDiv.innerHTML = '<div class="text-center"><div class="spinner"></div><p class="mt-3">Searching for your package...</p></div>';
        resultsDiv.style.display = 'block';
        
        // Fetch tracking information
        fetch('api/track.php?tracking=' + encodeURIComponent(trackingNumber))
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayTrackingResults(data.delivery, data.history);
                } else {
                    resultsDiv.innerHTML = `
                        <div class="alert alert-warning">
                            <h5>Tracking Number Not Found</h5>
                            <p>${data.message}</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultsDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <h5>Error</h5>
                        <p>An error occurred while tracking your package. Please try again.</p>
                    </div>
                `;
            });
    };
    
    // Display Tracking Results
    function displayTrackingResults(delivery, history) {
        const statusColors = {
            'pending': 'status-pending',
            'in_transit': 'status-in_transit',
            'out_for_delivery': 'status-out_for_delivery',
            'delivered': 'status-delivered',
            'failed': 'status-failed'
        };
        
        const statusText = {
            'pending': 'Pending',
            'in_transit': 'In Transit',
            'out_for_delivery': 'Out for Delivery',
            'delivered': 'Delivered',
            'failed': 'Delivery Failed'
        };
        
        let html = `
            <div class="row">
                <div class="col-md-8">
                    <div class="info-card">
                        <h5>Package Status</h5>
                        <div class="mb-3">
                            <span class="status-badge ${statusColors[delivery.status]}">
                                ${statusText[delivery.status]}
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="label">Tracking Number:</span>
                            <span class="value">${delivery.tracking_number}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Current Location:</span>
                            <span class="value">${delivery.current_location || 'N/A'}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Estimated Delivery:</span>
                            <span class="value">${formatDate(delivery.estimated_delivery)}</span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h5>Shipment Details</h5>
                        <div class="info-row">
                            <span class="label">Package Description:</span>
                            <span class="value">${delivery.package_description}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Weight:</span>
                            <span class="value">${delivery.weight} kg</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Delivery Fee:</span>
                            <span class="value">$${parseFloat(delivery.delivery_fee).toFixed(2)}</span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h5>Tracking History</h5>
                        <div class="timeline">
                            ${generateTimeline(history, delivery.status)}
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="info-card">
                        <h5>Sender Information</h5>
                        <div class="info-row">
                            <span class="label">Name:</span>
                            <span class="value">${delivery.sender_name}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Address:</span>
                            <span class="value">${delivery.sender_address}</span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h5>Recipient Information</h5>
                        <div class="info-row">
                            <span class="label">Name:</span>
                            <span class="value">${delivery.recipient_name}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Address:</span>
                            <span class="value">${delivery.recipient_address}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Phone:</span>
                            <span class="value">${delivery.recipient_phone}</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('trackingResults').innerHTML = html;
    }
    
    // Generate Timeline HTML
    function generateTimeline(history, currentStatus) {
        if (!history || history.length === 0) {
            return '<p class="text-muted">No tracking history available</p>';
        }
        
        let html = '';
        history.reverse().forEach((item, index) => {
            const isActive = index === 0 && currentStatus !== 'delivered';
            html += `
                <div class="timeline-item ${isActive ? 'active' : ''}">
                    <div class="timeline-marker"></div>
                    <div class="timeline-content">
                        <h5>${item.status.replace('_', ' ').toUpperCase()}</h5>
                        <p class="location"><strong>Location:</strong> ${item.location}</p>
                        <p class="mb-2">${item.description}</p>
                        <small class="time">${formatDateTime(item.created_at)}</small>
                    </div>
                </div>
            `;
        });
        
        return html;
    }
    
    // Format Date
    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return date.toLocaleDateString('en-US', options);
    }
    
    // Format DateTime
    function formatDateTime(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        const options = { 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        return date.toLocaleDateString('en-US', options);
    }
    
    // Show Alert
    function showAlert(message, type = 'info') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const container = document.querySelector('.container');
        container.insertBefore(alertDiv, container.firstChild);
        
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
    
    // Allow Enter key to track
    const trackingInput = document.getElementById('trackingNumber');
    if (trackingInput) {
        trackingInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                trackPackage();
            }
        });
    }
});

// Admin Functions
function deleteDelivery(id) {
    if (!confirm('Are you sure you want to delete this delivery?')) {
        return;
    }
    
    fetch('api/delete_delivery.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ id: id })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while deleting the delivery.');
    });
}

// Form Validation
function validateDeliveryForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// Real-time search for admin table
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;
    
    input.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const cells = row.getElementsByTagName('td');
            let found = false;
            
            for (let j = 0; j < cells.length; j++) {
                const cell = cells[j];
                if (cell.textContent.toLowerCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
            
            row.style.display = found ? '' : 'none';
        }
    });
}
