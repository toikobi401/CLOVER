// Form validation
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const startDateInput = document.getElementById('start_date');
    const expiryDateInput = document.getElementById('expiry_date');

    // Validate dates
    function validateDates() {
        const startDate = new Date(startDateInput.value);
        const expiryDate = new Date(expiryDateInput.value);

        if (startDate >= expiryDate) {
            expiryDateInput.setCustomValidity('Ngày kết thúc phải sau ngày bắt đầu');
        } else {
            expiryDateInput.setCustomValidity('');
        }
    }

    startDateInput.addEventListener('change', validateDates);
    expiryDateInput.addEventListener('change', validateDates);

    // Form submit validation
    form.addEventListener('submit', function (e) {
        validateDates();
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});

// Set default dates
document.addEventListener('DOMContentLoaded', function () {
    const now = new Date();
    const tomorrow = new Date(now.getTime() + 24 * 60 * 60 * 1000);
    const nextWeek = new Date(now.getTime() + 7 * 24 * 60 * 60 * 1000);

    document.getElementById('start_date').value = formatDateTimeLocal(tomorrow);
    document.getElementById('expiry_date').value = formatDateTimeLocal(nextWeek);

    startDateInput.addEventListener('change', validateDates);
    expiryDateInput.addEventListener('change', validateDates);

    form.addEventListener('submit', function (e) {
        validateDates();
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});

function formatDateTimeLocal(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');

    return `${year}-${month}-${day}T${hours}:${minutes}`;
}