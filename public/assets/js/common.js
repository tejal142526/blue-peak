function validateNumber(input) {
    const allowedRegex = /[^\d\s\-\+\(\)]/g;
    input.value = input.value.replace(allowedRegex, '');

    const digitOnly = input.value.replace(/\D/g, '');

    if (digitOnly.length === 10 && /^\d{10}$/.test(digitOnly)) {
        $('.link-verify').show();
    } else {
        $('.link-verify').hide();
    }
}

function isRecaptchaVerified() {
    const captchaResponse = grecaptcha.getResponse();

    if (!captchaResponse) {
        alert("Please verify that you're not a robot.");
        return false;
    }

    return true;
}

$(document).on('click', '#internal-grievance', function(){
    $('#exampleModal').modal('show');
});

function truncateText(text, maxLength) {
    if (!text) return '';
    return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { day: '2-digit', month: 'short', year: 'numeric' };
    return date.toLocaleDateString('en-US', options);
}

