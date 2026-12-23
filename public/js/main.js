document.addEventListener('DOMContentLoaded', () => {
    const phone = document.getElementById('phone');
    if (phone) {
        phone.addEventListener('input', () => {
            let digits = phone.value.replace(/\D/g, '');
            if (digits.startsWith('8')) digits = '7' + digits.slice(1);
            if (!digits.startsWith('7')) digits = '7' + digits;
            digits = digits.slice(0, 11);
            let out = '+7';
            if (digits.length > 1) out += ' (' + digits.slice(1, 4);
            if (digits.length >= 5) out += ') ' + digits.slice(4, 7);
            if (digits.length >= 8) out += '-' + digits.slice(7, 9);
            if (digits.length >= 10) out += '-' + digits.slice(9, 11);
            phone.value = out;
        });
    }
});