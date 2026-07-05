// ============================================================
//  InterviewXpert – quiz.js
//  Handles: timer, question navigation, global submit button
// ============================================================

(function () {

    var TOTAL_TIME  = 600;
    var timeLeft    = TOTAL_TIME;

    var timerEl         = document.getElementById('timer-num');
    var timerCircle     = document.getElementById('timer-circle');
    var quizForm        = document.getElementById('quizForm');
    var globalBar       = document.getElementById('global-submit-bar');
    var globalSubmitBtn = document.getElementById('globalSubmitBtn');
    var answeredCounter = document.getElementById('answered-counter');
    var progressBar     = document.getElementById('quiz-progress-bar');
    var qCounter        = document.getElementById('q-counter');

    var questions = document.querySelectorAll('.quiz-question-slide');
    var totalQ    = questions.length;
    var currentQ  = 0;

    var interval;

    // ---- Timer ----
    function startTimer() {
        interval = setInterval(function () {
            timeLeft--;
            if (timerEl) {
                var mins = Math.floor(timeLeft / 60);
                var secs = timeLeft % 60;
                timerEl.textContent =
                    (mins < 10 ? '0' : '') + mins + ':' +
                    (secs < 10 ? '0' : '') + secs;
            }
            if (timeLeft <= 60 && timerCircle) {
                timerCircle.classList.add('danger');
            }
            if (timeLeft <= 0) {
                clearInterval(interval);
                autoSubmit();
            }
        }, 1000);
    }

    function autoSubmit() {
        if (quizForm) {
            var hidden   = document.createElement('input');
            hidden.type  = 'hidden';
            hidden.name  = 'auto_submit';
            hidden.value = '1';
            quizForm.appendChild(hidden);
            quizForm.submit();
        }
    }

    // ---- Count answered ----
    function countAnswered() {
        return document.querySelectorAll('.option-label input[type="radio"]:checked').length;
    }

    // ---- Update submit bar ----
    function updateSubmitBar() {
        if (!globalBar) return;
        if (currentQ === totalQ - 1) {
            globalBar.classList.add('show');
        } else {
            globalBar.classList.remove('show');
        }
    }

    // ---- Update progress ----
    function updateProgress() {
        var pct = ((currentQ + 1) / totalQ) * 100;
        if (progressBar) progressBar.style.width = pct + '%';
        if (qCounter)    qCounter.textContent = 'Question ' + (currentQ + 1) + ' of ' + totalQ;

        var answered = countAnswered();
        if (answeredCounter) {
            answeredCounter.textContent = 'Answered: ' + answered + ' / ' + totalQ;
        }
    }

    // ---- Show question ----
    function showQuestion(index) {
        questions.forEach(function (q, i) {
            q.style.display = (i === index) ? 'block' : 'none';
        });
        updateProgress();
        updateNavButtons();
        updateSubmitBar();
    }

    // ---- Nav buttons ----
    function updateNavButtons() {
        questions.forEach(function (slide, i) {
            var prev = slide.querySelector('[id^="prevBtn"]');
            var next = slide.querySelector('[id^="nextBtn"]');
            if (prev) prev.disabled = (i === 0);
            if (next) next.style.display = (i < totalQ - 1) ? 'inline-flex' : 'none';
        });
    }

    // ---- Dot tracker ----
    function markAnswered(qIndex) {
        var dot = document.getElementById('dot-' + qIndex);
        if (dot) dot.classList.add('answered');
    }

    // ---- Radio change listener ----
    document.querySelectorAll('.option-label input[type="radio"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var slide = this.closest('.quiz-question-slide');
            if (!slide) return;
            var idx = Array.from(questions).indexOf(slide);
            markAnswered(idx);
            updateProgress();
        });
    });

    // ---- Navigation ----
    window.quizNext = function () {
        if (currentQ < totalQ - 1) {
            currentQ++;
            showQuestion(currentQ);
        }
    };

    window.quizPrev = function () {
        if (currentQ > 0) {
            currentQ--;
            showQuestion(currentQ);
        }
    };

    // ---- Global submit button ----
    if (globalSubmitBtn) {
        globalSubmitBtn.addEventListener('click', function () {
            var answered = countAnswered();
            if (answered < totalQ) {
                var unanswered = totalQ - answered;
                if (!confirm(unanswered + ' question(s) unanswered. Still want to submit?')) {
                    return;
                }
            } else {
                if (!confirm('Submit your quiz? You have answered all ' + totalQ + ' questions.')) {
                    return;
                }
            }
            clearInterval(interval);
            globalSubmitBtn.disabled    = true;
            globalSubmitBtn.textContent = 'Submitting...';
            quizForm.submit();
        });
    }

    // ---- Init ----
    if (questions.length > 0) {
        showQuestion(0);
        startTimer();
    }

})();