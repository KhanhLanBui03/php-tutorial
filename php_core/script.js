document.addEventListener('DOMContentLoaded', () => {
    // 1. Tab Navigation
    const navItems = document.querySelectorAll('.nav-item');
    const tabContents = document.querySelectorAll('.tab-content');

    navItems.forEach(item => {
        item.addEventListener('click', () => {
            // Remove active class from all items and contents
            navItems.forEach(i => i.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));

            // Add active class to clicked tab and its content
            item.classList.add('active');
            const targetTabId = item.getAttribute('data-tab');
            document.getElementById(targetTabId).classList.add('active');
        });
    });

    // 2. Syntax Search/Filter
    const searchInput = document.getElementById('search-input');
    const syntaxCards = document.querySelectorAll('.syntax-card');

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();

        // Switch to the Syntax tab automatically if user types in search box and is not currently on it
        const comparisonTabBtn = document.getElementById('btn-tab-comparison');
        const comparisonTab = document.getElementById('tab-comparison');
        if (query.length > 0 && !comparisonTab.classList.contains('active')) {
            navItems.forEach(i => i.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            comparisonTabBtn.classList.add('active');
            comparisonTab.classList.add('active');
        }

        syntaxCards.forEach(card => {
            const tags = card.getAttribute('data-tags') || '';
            const cardText = card.textContent.toLowerCase();
            
            if (tags.includes(query) || cardText.includes(query)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // 3. Interactive Quiz Engine
    const quizData = [
        {
            question: "Which character is prefixed to all variable names in PHP?",
            options: ["@", "$", "#", "&"],
            correctIndex: 1,
            explanation: "All variable names in PHP start with a dollar sign '$', followed by the name of the variable."
        },
        {
            question: "How is string concatenation performed in PHP compared to Java?",
            options: ["Using the plus (+) operator", "Using the dot (.) operator", "Using the colon (:) operator", "Using the ampersand (&) operator"],
            correctIndex: 1,
            explanation: "In PHP, string concatenation uses the dot '.' operator. Using '+' will trigger an addition coercion resulting in a numeric computation."
        },
        {
            question: "What happens to variables, objects, and database connections after a PHP request completes?",
            options: [
                "They persist in memory like Java singletons.",
                "They are saved in a JVM-like pool for the next user.",
                "They are completely destroyed (shared-nothing model).",
                "Only database connections persist, everything else is cleared."
            ],
            correctIndex: 2,
            explanation: "PHP has a 'shared-nothing' request lifecycle. Every script starts fresh on a new request, executes, and cleans up all memory completely when finished."
        },
        {
            question: "Which mechanism in PHP allows horizontal code reuse across multiple independent classes, avoiding deep single-inheritance structures?",
            options: ["Traits", "Abstract Classes", "Interfaces", "Packages"],
            correctIndex: 0,
            explanation: "Traits are partial classes that can be imported into other classes using the 'use' keyword. This allows sharing properties and method implementations directly."
        },
        {
            question: "How do you enforce Java-like strict type checking for parameter and return types in a PHP file?",
            options: [
                "PHP is dynamic and never supports strict types.",
                "Add 'declare(strict_types=1);' as the first statement in the file.",
                "Set strictMode=true in composer.json.",
                "All PHP classes are strictly checked by default."
            ],
            correctIndex: 1,
            explanation: "Adding 'declare(strict_types=1);' tells the engine to throw a TypeError if parameters or return values do not exactly match the declared type definitions."
        }
    ];

    let currentQuestionIndex = 0;
    let score = 0;
    let answered = false;

    const quizQuestionBox = document.getElementById('quiz-question-box');
    const quizOptionsBox = document.getElementById('quiz-options-box');
    const quizFeedback = document.getElementById('quiz-feedback');
    const nextQuizBtn = document.getElementById('next-quiz-btn');
    const quizScore = document.getElementById('quiz-score');

    function loadQuestion() {
        answered = false;
        quizFeedback.textContent = '';
        quizFeedback.className = 'quiz-feedback';
        nextQuizBtn.style.display = 'none';
        quizOptionsBox.innerHTML = '';

        if (currentQuestionIndex >= quizData.length) {
            showFinalScore();
            return;
        }

        const q = quizData[currentQuestionIndex];
        quizQuestionBox.innerHTML = `<div class="quiz-question">Question ${currentQuestionIndex + 1} of ${quizData.length}:<br>${q.question}</div>`;

        q.options.forEach((opt, idx) => {
            const btn = document.createElement('button');
            btn.className = 'quiz-option';
            btn.textContent = opt;
            btn.id = `quiz-option-${idx}`;
            btn.addEventListener('click', () => selectOption(idx));
            quizOptionsBox.appendChild(btn);
        });
    }

    function selectOption(selectedIndex) {
        if (answered) return;
        answered = true;

        const q = quizData[currentQuestionIndex];
        const options = quizOptionsBox.children;

        // Visual markup
        if (selectedIndex === q.correctIndex) {
            options[selectedIndex].classList.add('correct');
            quizFeedback.textContent = `Correct! 🎉 ${q.explanation}`;
            quizFeedback.className = 'quiz-feedback correct-text';
            score++;
        } else {
            options[selectedIndex].classList.add('incorrect');
            options[q.correctIndex].classList.add('correct');
            quizFeedback.textContent = `Incorrect! ❌ ${q.explanation}`;
            quizFeedback.className = 'quiz-feedback incorrect-text';
        }

        nextQuizBtn.style.display = 'inline-block';
    }

    nextQuizBtn.addEventListener('click', () => {
        currentQuestionIndex++;
        loadQuestion();
    });

    function showFinalScore() {
        quizQuestionBox.style.display = 'none';
        quizOptionsBox.style.display = 'none';
        nextQuizBtn.style.display = 'none';
        quizFeedback.style.display = 'none';

        quizScore.style.display = 'block';
        
        let remarks = "";
        const percentage = (score / quizData.length) * 100;
        if (percentage === 100) remarks = "Perfect score! You are 100% ready for day 1! 🚀";
        else if (percentage >= 80) remarks = "Great job! You have a solid grasp of core PHP concept gaps. 👍";
        else remarks = "Review the concepts and examples, then try again to ensure a smooth transition tomorrow!";

        quizScore.innerHTML = `
            <h3>Quiz Completed!</h3>
            <p>You scored ${score} out of ${quizData.length} (${percentage}%)</p>
            <p><strong>${remarks}</strong></p>
            <button class="primary-btn" onclick="location.reload()">Restart Quiz</button>
        `;
    }

    // Initialize Quiz
    loadQuestion();
});
