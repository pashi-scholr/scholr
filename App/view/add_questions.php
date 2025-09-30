<?php 
$exam_id = $_GET['exam_id'];
include_once('../controller/config.php');
include_once('head.php');

// Fetch logged-in user
$get_user = selectOne('user', ['index_number' => $_SESSION['index_number']]);
$owner = "";

switch ($get_user['type']) {
    case 'Admin':
        include_once('header_admin.php'); include_once('sidebar.php'); $owner = 0; break;
    case 'Teacher':
        include_once('header_teacher.php'); include_once('sidebar2.php'); $owner = $_SESSION['index_number']; break;
    case 'Student': include_once('header_student.php'); include_once('sidebar1.php'); break;
    case 'Parents': include_once('header_parents.php'); include_once('sidebar3.php'); break;
    case 'Institution':
        include_once('header_institution.php'); include_once('sidebar5.php');
        $get_institution = selectOne('institution_user', ['index_number' => $_SESSION['index_number']]);
        $owner = $get_institution['institution']; break;
}

// Fetch existing questions
$existing_questions = [];
$stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY position ASC, id ASC");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $existing_questions[] = $row;
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Create Exam <small>Add Questions</small></h1>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-body col-md-12">
                        <h2>Add Questions for Exam ID: <?= htmlspecialchars($exam_id) ?></h2>

                        <form method="POST" action="../index.php" id="question-form">
                            <input type="hidden" name="exam_id" value="<?= htmlspecialchars($exam_id) ?>">
                            <input type="hidden" name="action" value="save_questions">

                            <!-- Add Question Controls -->
                            <div class="form-inline mb-3">
                                <label for="question-type-select" class="mr-2">Question Type:</label>
                                <select id="question-type-select" class="form-control mr-2">
                                    <option value="">Select type</option>
                                    <?php if(isset($_GET['question_type'])  && ($_GET['question_type']=="multiple_choice" || $_GET['question_type']=="mixed")):?>
                                    <option value="mcq">Multiple Choice</option>
                                    <?php endif;?>
                                     <?php if(isset($_GET['question_type'])  && ($_GET['question_type']=="structured" || $_GET['question_type']=="mixed")):?>
                                    <option value="fill">Fill in the Blank</option>
                                    <option value="paragraph">Paragraph</option>
                                    <option value="essay">Essay</option>
                                    <?php endif;?>
                                </select>
                                <button type="button" class="btn btn-success" onclick="addQuestion()">Add Question</button>
                            </div>

                            <!-- Question Container -->
                            <div id="question-container" class="sortable-questions"></div>

                            <button type="submit" class="btn btn-primary" name="do" value="save_questions">Save All Questions</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- SortableJS -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
const existingQuestions = <?= json_encode($existing_questions) ?>;
let questionIndex = 0;

document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('question-container');

    if (existingQuestions.length > 0) {
        existingQuestions.forEach(q => {
            const id = `question-${questionIndex}`;
            const type = q.question_type.toLowerCase();

            let html = `<div class='question-block card p-3 mb-3 border' id='${id}'>
                <div class='d-flex justify-content-between align-items-center'>
                    <h4>Question ${questionIndex + 1} (${type.toUpperCase()})</h4>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeQuestion('${id}')">❌</button>
                </div>
                <input type='hidden' name='questions[${questionIndex}][question_id]' value='${q.id}'>
                <input type='hidden' name='questions[${questionIndex}][type]' value='${type}'>
                <div class='form-group'>
                    <input type='text' class='form-control' name='questions[${questionIndex}][question_text]' value="${q.question_text.replace(/"/g, '&quot;')}" placeholder='Enter question text' required>
                </div>`;

            if (type === 'multiple_choice' || type === 'mcq') {
                html += `
                <div class='form-group'>
                    <input type='text' class='form-control mb-2' name='questions[${questionIndex}][option_a]' value="${q.option_a}" placeholder='Option A' required>
                    <input type='text' class='form-control mb-2' name='questions[${questionIndex}][option_b]' value="${q.option_b}" placeholder='Option B' required>
                    <input type='text' class='form-control mb-2' name='questions[${questionIndex}][option_c]' value="${q.option_c}" placeholder='Option C' required>
                    <input type='text' class='form-control mb-2' name='questions[${questionIndex}][option_d]' value="${q.option_d}" placeholder='Option D' required>
                    <select class='form-control mb-2' name='questions[${questionIndex}][correct_option]' required>
                        <option value=''>Correct Option</option>
                        <option value='A' ${q.correct_option === 'A' ? 'selected' : ''}>A</option>
                        <option value='B' ${q.correct_option === 'B' ? 'selected' : ''}>B</option>
                        <option value='C' ${q.correct_option === 'C' ? 'selected' : ''}>C</option>
                        <option value='D' ${q.correct_option === 'D' ? 'selected' : ''}>D</option>
                    </select>
                </div>`;
            } else {
                html += `
                <div class='form-group'>
                    <textarea class='form-control' name='questions[${questionIndex}][answer_text]' placeholder='Expected answer'>${q.answer_text || ''}</textarea>
                </div>
                <div class='form-group'>
                    <input type='number' class='form-control' name='questions[${questionIndex}][marks]' value="${q.marks || 1}" placeholder='Marks' required>
                </div>`;
            }

            html += `</div>`;
            container.insertAdjacentHTML('beforeend', html);
            questionIndex++;
        });
    }

    new Sortable(container, {
        animation: 150,
        ghostClass: 'sortable-ghost'
    });
});

function addQuestion() {
    const select = document.getElementById('question-type-select');
    const type = select.value.toLowerCase();

    if (!type || !['mcq', 'fill', 'paragraph', 'essay'].includes(type)) {
        alert("Please select a valid question type.");
        return;
    }

    const id = `question-${questionIndex}`;
    let html = `<div class='question-block card p-3 mb-3 border' id='${id}'>
        <div class='d-flex justify-content-between align-items-center'>
            <h4>Question ${questionIndex + 1} (${type.toUpperCase()})</h4>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeQuestion('${id}')">❌</button>
        </div>
        <input type='hidden' name='questions[${questionIndex}][type]' value='${type}'>
        <div class='form-group'>
            <input type='text' class='form-control' name='questions[${questionIndex}][question_text]' placeholder='Enter question text' required>
        </div>`;

    if (type === 'mcq') {
        html += `
        <div class='form-group'>
            <input type='text' class='form-control mb-2' name='questions[${questionIndex}][option_a]' placeholder='Option A' required>
            <input type='text' class='form-control mb-2' name='questions[${questionIndex}][option_b]' placeholder='Option B' required>
            <input type='text' class='form-control mb-2' name='questions[${questionIndex}][option_c]' placeholder='Option C' required>
            <input type='text' class='form-control mb-2' name='questions[${questionIndex}][option_d]' placeholder='Option D' required>
            <select class='form-control mb-2' name='questions[${questionIndex}][correct_option]' required>
                <option value=''>Correct Option</option>
                <option value='A'>A</option>
                <option value='B'>B</option>
                <option value='C'>C</option>
                <option value='D'>D</option>
            </select>
        </div>`;
    } else {
        html += `
        <div class='form-group'>
            <textarea class='form-control' name='questions[${questionIndex}][answer_text]' placeholder='Expected answer'></textarea>
        </div>
        <div class='form-group'>
            <input type='number' class='form-control' name='questions[${questionIndex}][marks]' placeholder='Marks' required>
        </div>`;
    }

    html += `</div>`;
    document.getElementById('question-container').insertAdjacentHTML('beforeend', html);
    questionIndex++;
}

function removeQuestion(id) {
    const el = document.getElementById(id);
    if (!el) return;

    const questionIdInput = el.querySelector("input[name$='[question_id]']");
    if (questionIdInput) {
        const qid = questionIdInput.value;
        const deletedInput = document.createElement("input");
        deletedInput.type = "hidden";
        deletedInput.name = "deleted_questions[]";
        deletedInput.value = qid;
        document.getElementById("question-form").appendChild(deletedInput);
    }

    el.remove();
}
</script>

<style>
.sortable-ghost {
    opacity: 0.5;
    background-color: #f8f9fa;
}
.question-block {
    cursor: move;
    border-radius: 8px;
    background-color: #fff;
    padding: 15px;
}
</style>

<?php include_once('footer.php'); ?>
