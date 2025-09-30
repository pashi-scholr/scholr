<?php
include_once('../controller/config.php');


// Get exam details
$courseId = $_GET['exam_in_progress'];
$examData = selectOne('exams', ['id' => $courseId]);
$examId = $examData['id'];

$start_time=$examData['start_time'];
//dd($start_time);
$model = new ExamModel($conn);
$questionsResult = mysqli_query($conn, "SELECT * FROM questions WHERE exam_id = '$examId'");

$questions = [];
while ($row = mysqli_fetch_assoc($questionsResult)) {
    $questions[] = $row;
}
$totalQuestions = count($questions);
$durationMinutes = $examData['duration_minutes'];
?>

<?php include_once('head.php'); ?>
<?php include_once('header_student.php'); 
$studentId = $_SESSION['index_number'];
?>

<style>
    .exam-wrapper {
        display: flex;
        flex-direction: row;
        gap: 20px;
    }
    .exam-questions {
        flex: 1;
        max-width: 75%;
    }
    .question-container {
        display: none;
    }
    .active-question {
        display: block;
    }
    .timer {
        font-size: 20px;
        font-weight: bold;
    }
    .question-navigator {
        width: 160px;
        background: #f9f9f9;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        position: sticky;
        top: 100px;
        height: fit-content;
    }
    .question-navigator .nav-btn {
        width: 42px;
        height: 42px;
        margin: 5px;
        border: none;
        border-radius: 50%;
        font-weight: bold;
        cursor: pointer;
    }
    .unanswered { background-color: #ccc; }
    .answered { background-color: #28a745; color: white; }
    .skipped { background-color: #ccc; }

    .legend {
        margin-top: 10px;
        font-size: 14px;
    }
    .legend div {
        display: flex;
        align-items: center;
        margin-bottom: 5px;
    }
    .legend span {
        display: inline-block;
        width: 15px;
        height: 15px;
        margin-right: 8px;
        border-radius: 50%;
    }
    .legend .answered-color { background-color: #28a745; }
    .legend .unanswered-color { background-color: #ccc; }
    .legend .skipped-color { background-color: #dc3545; }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Online Exam Room</h1>
    </section>
    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Online Exam</h3>
                <div style="margin-bottom: 1rem;">
  <div style="display: flex; align-items: flex-start; gap: 0.5rem; background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; border-radius: 4px; padding: 1rem;">
    <span style="font-size: 1.5rem; line-height: 1;">⚠️</span>
    <div>
      <strong>Exam Monitoring Notice:</strong><br>
      This exam is actively monitored. Switching tabs or minimizing the window will be recorded. After <strong>2 tab switches</strong>, your exam will be automatically submitted.
    </div>
    <!-- Add this inside each .div if using a framework like Bootstrap or custom JS -->
<button onclick="this.parentElement.style.display='none'" style="float:right; background:none; border:none; font-weight:bold; font-size:16px; cursor:pointer;">×</button>

  </div>
</div>

<div style="margin-bottom: 1rem;">
  <div style="display: flex; align-items: flex-start; gap: 0.5rem; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; padding: 1rem;">
    <span style="font-size: 1.5rem; line-height: 1;">❗</span>
    <div>
      <strong>Auto-Submission Warning:</strong><br>
      Your exam will be automatically submitted when the timer runs out. No extra time will be granted. Please manage your time wisely.
    </div>
    <!-- Add this inside each .div if using a framework like Bootstrap or custom JS -->
<button onclick="this.parentElement.style.display='none'" style="float:right; background:none; border:none; font-weight:bold; font-size:16px; cursor:pointer;">×</button>

  </div>
</div>

            </div>
            <div class="box-body">
                <body oncontextmenu="return false;">
                <div class="exam-wrapper container">
                    <div class="exam-questions">
                        <h3><?php echo $examData['title']; ?></h3>
                        <p><strong>Time Remaining:</strong> <span id="exam-timer" class="timer"></span></p>

                        <form id="exam-form" method="POST" action="../model/exam_model.php">
                            <input type="hidden" name="exam_id" value="<?php echo $examId; ?>">
                            <input type="hidden" name="student_id" value="<?php echo $studentId; ?>">
                            <input type="hidden" name="action" value="submitExam">
                            <input type="hidden" name="student_exam" value="student_exam">
                            <input type="hidden" id="exam-start-time" value="<?php echo $start_time; ?>">

                            <?php foreach ($questions as $index => $question): 
                                $questionId = $question['id'];
                                $questionNumber = $index + 1;
                            ?>
                            <div class="question-container <?php echo ($index === 0) ? 'active-question' : ''; ?>" data-question="<?php echo $questionNumber; ?>">
                                <h4><?php echo $questionNumber . ". " . $question['question_text']; ?></h4>
                                <?php if ($question['question_type'] === 'multiple_choice'): ?>
                                    <?php foreach (['A', 'B', 'C', 'D'] as $opt): 
                                        $optField = 'option_' . strtolower($opt);
                                        if (!empty($question[$optField])): ?>
                                            <div class="radio">
                                                <label><input type="radio" name="answers[<?php echo $questionId; ?>]" value="<?php echo $opt; ?>"> <?php echo $question[$optField]; ?></label>
                                            </div>
                                    <?php endif; endforeach; ?>
                                <?php else: ?>
                                    <p><strong>Marks:</strong> <?php echo $question['marks']; ?></p>
                                    <textarea name="answers[<?php echo $questionId; ?>]" rows="3" class="form-control rounded-input" placeholder="Your answer"></textarea>
                                <?php endif; ?>
                                <br>
                                <?php if ($index > 0): ?>
                                    <button type="button" class="btn btn-default prev-btn">Previous</button>
                                <?php endif; ?>
                                <?php if ($index < $totalQuestions - 1): ?>
                                    <button type="button" class="btn btn-default next-btn">Next</button>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>

                            <br>
                            <button id="submit-btn" type="submit" class="btn btn-success" style="display: none;">Submit Exam</button>
                        </form>
                    </div>
                    <div class="question-navigator" id="question-navigator">
                        <h5>Questions</h5>
                        <?php for ($i = 0; $i < $totalQuestions; $i++): ?>
                            <button type="button" class="nav-btn unanswered" data-target="<?php echo $i; ?>"><?php echo $i + 1; ?></button>
                        <?php endfor; ?>
                        <div class="legend">
                            <div><span class="answered-color"></span> Answered</div>
                            <div><span class="unanswered-color"></span> Not Answered</div>
                            <div><span class="skipped-color"></span> Skipped</div>
                        </div>
                    </div>
                </div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById('exam-form');
    const timerElement = document.getElementById("exam-timer");
    const submitBtn = document.getElementById('submit-btn');
    const navButtons = document.querySelectorAll('.nav-btn');
    const questions = document.querySelectorAll('.question-container');
    const examStartString = document.getElementById('exam-start-time').value;
    const durationMinutes = <?php echo $durationMinutes; ?>;
    const examStartTime = Math.floor(new Date(examStartString).getTime() / 1000);
    const examEndTime = examStartTime + (durationMinutes * 60);
    let isSubmitting = false;
    let examSubmitted = false;
    let currentQuestion = 0;
    const totalQuestions = questions.length;
    let switchCount = 0;

    function showQuestion(index) {
        questions.forEach((q, i) => {
            q.classList.remove('active-question');
            q.style.display = 'none';
        });
        questions[index].classList.add('active-question');
        questions[index].style.display = 'block';
        submitBtn.style.display = (index === totalQuestions - 1) ? 'inline-block' : 'none';
        currentQuestion = index;
    }

    function updateNavStatus() {
        questions.forEach((q, index) => {
            const inputs = q.querySelectorAll('input[type="radio"], textarea');
            let answered = false;
            inputs.forEach(input => {
                if ((input.type === 'radio' && input.checked) ||
                    (input.tagName.toLowerCase() === 'textarea' && input.value.trim() !== '')) {
                    answered = true;
                }
            });
            const navBtn = navButtons[index];
            navBtn.classList.remove('answered', 'unanswered', 'skipped');
            navBtn.classList.add(answered ? 'answered' : 'skipped');
        });
    }

    document.querySelectorAll('.next-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            updateNavStatus();
            if (currentQuestion < totalQuestions - 1) showQuestion(++currentQuestion);
        });
    });
    document.querySelectorAll('.prev-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            updateNavStatus();
            if (currentQuestion > 0) showQuestion(--currentQuestion);
        });
    });
    navButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            updateNavStatus();
            showQuestion(parseInt(btn.dataset.target));
        });
    });

    form.addEventListener('submit', function (e) {
        isSubmitting = true;
        examSubmitted = true;
        if (!confirm("Are you sure you want to submit this exam?")) {
            e.preventDefault();
            isSubmitting = false;
            examSubmitted = false;
        }
    });

    const timerInterval = setInterval(() => {
        const now = Math.floor(Date.now() / 1000);
        const timeLeft = examEndTime - now;

        if (timeLeft <= 0 && !examSubmitted) {
            clearInterval(timerInterval);
            alert("Time is up! The exam will now be submitted.");
            isSubmitting = true;
            examSubmitted = true;
            form.submit();
        }

        const min = Math.floor(timeLeft / 60);
        const sec = timeLeft % 60;
        timerElement.innerText = `${min}:${sec < 10 ? '0' + sec : sec}`;
    }, 1000);

    window.addEventListener('beforeunload', function (e) {
        if (!isSubmitting) {
            e.preventDefault();
            e.returnValue = "All changes or answered questions will be lost. Are you sure you want to reload the page?";
        }
    });

    history.pushState(null, null, location.href);
    window.onpopstate = function () {
        history.pushState(null, null, location.href);
        alert("Going back is disabled during the exam.");
    };

    document.querySelectorAll('input, textarea').forEach(el => {
        el.addEventListener('copy', e => e.preventDefault());
        el.addEventListener('paste', e => e.preventDefault());
        el.addEventListener('cut', e => e.preventDefault());
    });

    window.addEventListener("blur", () => {
        if (examSubmitted) return;
        switchCount++;
        logTabSwitch();
        alert(`⚠️ You left the exam tab (${switchCount})`);
if (switchCount >= 2) {
  alert("🚫 Too many tab switches. Submitting exam now.");
  examSubmitted = true;
  form.submit(); // ✅ Submit first
  // Optional: Disable fields afterwards (purely visual, not needed for submission)
  setTimeout(() => {
     window.location.href = "ex_timetable.php"; // redirect after submissio
   // form.querySelectorAll("input, textarea, select").forEach(el => el.disabled = true);
  }, 500); 
}
    });

    function logTabSwitch() {
        fetch('record_switch.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                user_id: "<?php echo $_SESSION['index_number']; ?>",
                exam_id: "<?php echo $examId; ?>"
            })
        })
        .then(res => res.json())
        .then(data => console.log("📝 Tab switch logged", data))
        .catch(err => console.error("🚨 Failed to log switch:", err));
    }

    document.addEventListener('contextmenu', event => event.preventDefault());

    showQuestion(currentQuestion);
    updateNavStatus();
});
</script>

</div>
</section>
</div>

<?php include_once('footer.php'); ?>