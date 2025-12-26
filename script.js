document.addEventListener('DOMContentLoaded', () => {
    const lessonsList = document.getElementById('lessonsList');
    const exercisesList = document.getElementById('exercisesList');
    const exerciseSelect = document.querySelector('select[name="exercise_id"]');
    const form = document.getElementById('solutionForm');
    const formMsg = document.getElementById('formMsg');

    
    fetch('get_lessons.php')
        .then(res => res.json())
        .then(data => {
            data.forEach(lesson => {
                const div = document.createElement('div');
                div.className = 'lesson-card';
                div.innerHTML = `<h3>${lesson.title}</h3><p>${lesson.content}</p>`;
                lessonsList.appendChild(div);
            });
        });

    
    fetch('get_exercises.php')
        .then(res => res.json())
        .then(data => {
            data.forEach(ex => {
                const div = document.createElement('div');
                div.className = 'exercise-card';
                div.innerHTML = `<p>${ex.question}</p>`;
                exercisesList.appendChild(div);

                const option = document.createElement('option');
                option.value = ex.id;
                option.textContent = ex.question.substring(0, 50) + '...';
                exerciseSelect.appendChild(option);
            });
        });

    
    form.addEventListener('submit', function(e){
        e.preventDefault();
        const formData = new FormData(form);

        fetch('submit_solution.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .then(msg => {
            formMsg.textContent = msg;
            form.reset();
        })
        .catch(err => formMsg.textContent = "Error submitting solution");
    });
});
