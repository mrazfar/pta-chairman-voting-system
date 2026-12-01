/**
 * PTA Chairman Database - JavaScript Functions
 */

// Phone number formatting
function formatPhoneInput(input) {
    let value = input.value.replace(/\D/g, '');
    
    if (value.length <= 10) {
        value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
    } else if (value.length > 10) {
        value = value.replace(/(\d{1,3})(\d{3})(\d{3})(\d{4})/, '+$1 ($2) $3-$4');
    }
    
    input.value = value;
}

// Validate phone number
function validatePhoneNumber(phone) {
    const clean = phone.replace(/\D/g, '');
    return clean.length >= 10 && clean.length <= 15;
}

// Add multiple kids dynamically
function addKidField() {
    const container = document.getElementById('kids-container');
    const fieldCount = container.children.length + 1;
    
    const kidField = document.createElement('div');
    kidField.className = 'form-row';
    kidField.id = 'kid-field-' + fieldCount;
    kidField.innerHTML = `
        <input type="text" name="kid_name[]" placeholder="Child Name" required>
        <input type="text" name="kid_class[]" placeholder="Class" required>
        <button type="button" onclick="removeField('kid-field-${fieldCount}')" class="btn btn-danger">Remove</button>
    `;
    container.appendChild(kidField);
}

// Add multiple volunteers dynamically
function addVolunteerField() {
    const container = document.getElementById('volunteers-container');
    const fieldCount = container.children.length + 1;
    
    const volField = document.createElement('div');
    volField.className = 'form-row full';
    volField.id = 'vol-field-' + fieldCount;
    volField.innerHTML = `
        <input type="text" name="vol_school[]" placeholder="School Name" required>
        <input type="text" name="vol_role[]" placeholder="Role" required>
        <input type="text" name="vol_duration[]" placeholder="Duration (e.g., 2 years)" required>
        <button type="button" onclick="removeField('vol-field-${fieldCount}')" class="btn btn-danger">Remove</button>
    `;
    container.appendChild(volField);
}

// Remove field
function removeField(fieldId) {
    const field = document.getElementById(fieldId);
    if (field) {
        field.remove();
    }
}

// Form validation
function validateAddParentForm(form) {
    const name = form.name.value.trim();
    const sex = form.sex.value;
    const age = form.age.value;
    const contact = form.contact.value;
    
    if (!name || !sex || !age || !contact) {
        alert('Please fill in all required fields');
        return false;
    }
    
    if (!validatePhoneNumber(contact)) {
        alert('Please enter a valid phone number (10-15 digits)');
        return false;
    }
    
    if (age < 18 || age > 100) {
        alert('Please enter a valid age (18-100)');
        return false;
    }
    
    return true;
}

// Vote validation
function validateVoteForm(form) {
    const softskillsVote = parseInt(form.softskills_vote.value);
    const overallVote = parseInt(form.overall_vote.value);
    
    if (!softskillsVote || !overallVote) {
        alert('Please select both softskills and overall votes');
        return false;
    }
    
    if (softskillsVote < 1 || softskillsVote > 10 || overallVote < 1 || overallVote > 10) {
        alert('Votes must be between 1 and 10');
        return false;
    }
    
    return true;
}

// CSV export
function exportToCSV() {
    const table = document.getElementById('parents-table');
    if (!table) {
        alert('No table found to export');
        return;
    }
    
    let csv = '';
    let rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        let csvRow = '';
        let cols = row.querySelectorAll('td, th');
        
        cols.forEach((col, index) => {
            // Skip action column
            if (index < cols.length - 1) {
                csvRow += '"' + col.innerText.replace(/"/g, '""') + '",';
            }
        });
        
        csv += csvRow.slice(0, -1) + '\n';
    });
    
    downloadCSV(csv, 'parents_export.csv');
}

// Download CSV file
function downloadCSV(csv, filename) {
    const csvFile = new Blob([csv], { type: 'text/csv' });
    const downloadLink = document.createElement('a');
    downloadLink.href = URL.createObjectURL(csvFile);
    downloadLink.download = filename;
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

// Search/filter table
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    const filter = input.value.toUpperCase();
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    Array.from(rows).forEach(row => {
        let text = row.textContent.toUpperCase();
        row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
    });
}

// Confirm delete action
function confirmDelete(action) {
    return confirm('Are you sure you want to delete this? This action cannot be undone.');
}

// Show loading state
function showLoading(buttonId) {
    const button = document.getElementById(buttonId);
    if (button) {
        const originalText = button.innerText;
        button.innerText = 'Loading...';
        button.disabled = true;
        return originalText;
    }
}

// Hide loading state
function hideLoading(buttonId, originalText) {
    const button = document.getElementById(buttonId);
    if (button) {
        button.innerText = originalText;
        button.disabled = false;
    }
}

// Initialize Cloudflare Turnstile (on login page)
function initTurnstile() {
    // Turnstile script should be included in HTML
    // Script will automatically render the widget with data attributes
}

// Logout function
function logout() {
    if (confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
    }
}

// Document ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize phone number formatting
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('keyup', function() {
            formatPhoneInput(this);
        });
    });
    
    // Initialize numeric vote inputs to accept only 1-10
    const voteInputs = document.querySelectorAll('input[name="softskills_vote"], input[name="overall_vote"]');
    voteInputs.forEach(input => {
        input.addEventListener('change', function() {
            let value = parseInt(this.value);
            if (value < 1) this.value = 1;
            if (value > 10) this.value = 10;
        });
    });
});
