document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.faq-question').forEach(btn => {

        btn.addEventListener('click', function () {

            const parent = btn.closest('.roc-faq');
            const answer = btn.nextElementSibling;

            // Close other answers inside same accordion
            parent.querySelectorAll('.faq-answer').forEach(a => {
                if (a !== answer) {
                    a.style.display = 'none';
                }
            });

            parent.querySelectorAll('.faq-question').forEach(q => {
                if (q !== btn) {
                    q.classList.remove('active');
                }
            });

            // Toggle current
            btn.classList.toggle('active');
            answer.style.display = (answer.style.display === 'block') ? 'none' : 'block';
        });

    });

});
