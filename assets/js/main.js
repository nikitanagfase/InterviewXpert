// ============================================================
//  InterviewXpert – main.js
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- Active nav link ----
    const currentPage = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-link').forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });

    // ---- Accordion (questions page) ----
    document.querySelectorAll('.question-header').forEach(header => {
        header.addEventListener('click', function () {
            const item = this.closest('.question-item');
            const isOpen = item.classList.contains('open');

            // Close all
            document.querySelectorAll('.question-item.open').forEach(i => {
                i.classList.remove('open');
                i.querySelector('.question-answer').style.display = 'none';
            });

            // Open clicked (if it was closed)
            if (!isOpen) {
                item.classList.add('open');
                item.querySelector('.question-answer').style.display = 'block';
            }
        });
    });

    // ---- Password strength indicator ----
    const pwdField = document.getElementById('password');
    const strengthBar = document.getElementById('pwd-strength');
    if (pwdField && strengthBar) {
        pwdField.addEventListener('input', function () {
            const val = this.value;
            let strength = 0;
            if (val.length >= 6)  strength++;
            if (val.length >= 10) strength++;
            if (/[A-Z]/.test(val))  strength++;
            if (/[0-9]/.test(val))  strength++;
            if (/[^A-Za-z0-9]/.test(val)) strength++;

            const colors  = ['#EF4444','#F59E0B','#F59E0B','#10B981','#10B981'];
            const widths  = [20, 40, 60, 80, 100];
            const labels  = ['Very Weak','Weak','Fair','Strong','Very Strong'];

            strengthBar.style.width     = widths[strength - 1]  + '%' || '0%';
            strengthBar.style.background = colors[strength - 1] || 'var(--border)';

            const lbl = document.getElementById('pwd-label');
            if (lbl) lbl.textContent = val.length > 0 ? labels[strength - 1] || '' : '';
        });
    }

    // ---- Auto-dismiss alerts after 4s ----
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-8px)';
            alert.style.transition = 'all .4s ease';
            setTimeout(() => alert.remove(), 400);
        }, 4000);
    });

    // ---- Quiz option selection ----
    document.querySelectorAll('.option-label').forEach(label => {
        label.addEventListener('click', function () {
            const name = this.querySelector('input[type="radio"]')?.name;
            if (!name) return;
            document.querySelectorAll(`input[name="${name}"]`).forEach(radio => {
                radio.closest('.option-label')?.classList.remove('selected');
            });
            this.classList.add('selected');
            const radio = this.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        });
    });

});

// ---- Smooth scroll to element ----
function scrollTo(id) {
    const el = document.getElementById(id);
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
