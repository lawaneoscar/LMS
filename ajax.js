document.addEventListener('DOMContentLoaded', function() {
    const evalForm = document.getElementById('evalForm');
    if (evalForm) {
        evalForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const lessonId = this.dataset.lessonId;
            const formData = new FormData(this);
            let answers = {};
            for (let [name, value] of formData.entries()) {
                if (name.startsWith('q')) {
                    let qid = name.substring(1);
                    answers[qid] = value;
                }
            }
            const response = await fetch('../api/submit_eval.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ lesson_id: lessonId, answers: JSON.stringify(answers) })
            });
            const result = await response.json();
            const resultDiv = document.getElementById('result');
            if (result.error) {
                resultDiv.innerHTML = `<div class="error">${result.error}</div>`;
            } else {
                let msg = `Score : ${result.score}/${result.total} (${result.percentage}%)`;
                if (result.percentage >= 50) msg += " ✅ Leçon validée !";
                else msg += " ❌ Échec, revoyez la leçon.";
                resultDiv.innerHTML = `<div class="success">${msg}</div>`;
            }
        });
    }
});