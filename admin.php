<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Questions</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        header {
            background-color: #2c3e50;
            color: white;
            padding: 1.5rem 0;
            text-align: center;
        }

        header h1 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .admin-panel {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .admin-panel h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #3498db;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2c3e50;
        }

        .form-group input[type="text"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        .btn-success {
            background-color: #27ae60;
        }

        .btn-success:hover {
            background-color: #219a52;
        }

        .btn-danger {
            background-color: #e74c3c;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .btn-secondary {
            background-color: #95a5a6;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
        }

        .questions-list {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .questions-list h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #3498db;
        }

        .question-item {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #3498db;
        }

        .question-item h4 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .question-item p {
            color: #666;
            margin-bottom: 1rem;
        }

        .question-actions {
            display: flex;
            gap: 0.5rem;
        }

        .question-actions .btn {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: #3498db;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }

        .empty-state p {
            font-size: 1.1rem;
        }

        .message {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
        }

        .message-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .hidden {
            display: none;
        }

        @media (max-width: 768px) {
            .question-actions {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>📋 Admin Panel - Manage Questions</h1>
    </header>

    <main class="container">
        <a href="index.html" class="back-link">← Back to Home</a>
        <a href="stats.php" class="back-link" style="margin-left: 1rem;">📊 View Statistics →</a>

        <?php
        require_once 'questions.php';

        $message = '';
        $messageType = '';

        // Handle form submissions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action'])) {
                if ($_POST['action'] === 'add') {
                    $question_text = trim($_POST['question_text'] ?? '');
                    $question_type = $_POST['question_type'] ?? 'text';
                    $options = trim($_POST['options'] ?? '');
                    
                    if (!empty($question_text)) {
                        $result = add_question($question_text, $question_type, $options);
                        if ($result) {
                            $message = 'Question added successfully!';
                            $messageType = 'success';
                        } else {
                            $message = 'Failed to add question.';
                            $messageType = 'error';
                        }
                    } else {
                        $message = 'Question text is required.';
                        $messageType = 'error';
                    }
                } elseif ($_POST['action'] === 'edit') {
                    $id = $_POST['id'] ?? '';
                    $question_text = trim($_POST['question_text'] ?? '');
                    $question_type = $_POST['question_type'] ?? 'text';
                    $options = trim($_POST['options'] ?? '');
                    
                    if (!empty($id) && !empty($question_text)) {
                        $result = update_question($id, $question_text, $question_type, $options);
                        if ($result) {
                            $message = 'Question updated successfully!';
                            $messageType = 'success';
                        } else {
                            $message = 'Failed to update question.';
                            $messageType = 'error';
                        }
                    } else {
                        $message = 'Question ID and text are required.';
                        $messageType = 'error';
                    }
                }
            }
        }

        // Handle delete action
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            $id = $_GET['id'];
            $result = delete_question($id);
            if ($result) {
                $message = 'Question deleted successfully!';
                $messageType = 'success';
            } else {
                $message = 'Failed to delete question.';
                $messageType = 'error';
            }
        }

        // Get all questions
        $questions = get_all_questions();
        ?>

        <?php if (!empty($message)): ?>
            <div class="message message-<?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Add/Edit Question Form -->
        <section class="admin-panel">
            <h2 id="form-title">➕ Add New Question</h2>
            
            <form method="POST" id="question-form">
                <input type="hidden" name="action" id="form-action" value="add">
                <input type="hidden" name="id" id="edit-id" value="">
                
                <div class="form-group">
                    <label for="question_text">Question Text *</label>
                    <textarea name="question_text" id="question_text" placeholder="Enter your question here..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="question_type">Question Type</label>
                    <select name="question_type" id="question_type" onchange="toggleOptionsField()">
                        <option value="text">Short Text</option>
                        <option value="textarea">Long Text</option>
                        <option value="radio">Multiple Choice (Single Answer)</option>
                        <option value="checkbox">Multiple Choice (Multiple Answers)</option>
                        <option value="dropdown">Dropdown</option>
                    </select>
                </div>

                <div class="form-group hidden" id="options-group">
                    <label for="options">Options (comma-separated)</label>
                    <input type="text" name="options" id="options" placeholder="Option 1, Option 2, Option 3">
                    <small style="color: #666;">Separate each option with a comma</small>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-success" id="submit-btn">Add Question</button>
                    <button type="button" class="btn btn-secondary" id="cancel-btn" onclick="resetForm()" style="display: none;">Cancel</button>
                </div>
            </form>
        </section>

        <!-- Questions List -->
        <section class="questions-list">
            <h2>📝 Existing Questions (<?php echo count($questions); ?>)</h2>
            
            <?php if (empty($questions)): ?>
                <div class="empty-state">
                    <p>No questions added yet. Use the form above to add your first question.</p>
                </div>
            <?php else: ?>
                <?php foreach ($questions as $question): ?>
                    <div class="question-item">
                        <h4>Q<?php echo htmlspecialchars($question['id']); ?>: <?php echo htmlspecialchars($question['question_text']); ?></h4>
                        <p>Type: <strong><?php echo htmlspecialchars(ucfirst($question['question_type'])); ?></strong>
                           <?php if (!empty($question['options'])): ?>
                               | Options: <?php echo htmlspecialchars($question['options']); ?>
                           <?php endif; ?>
                        </p>
                        <div class="question-actions">
                            <button type="button" class="btn btn-secondary" onclick="editQuestion(<?php echo $question['id']; ?>, '<?php echo addslashes($question['question_text']); ?>', '<?php echo $question['question_type']; ?>', '<?php echo addslashes($question['options'] ?? ''); ?>')">✏️ Edit</button>
                            <a href="admin.php?action=delete&id=<?php echo $question['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this question?')">🗑️ Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>

    <script>
        function toggleOptionsField() {
            const questionType = document.getElementById('question_type').value;
            const optionsGroup = document.getElementById('options-group');
            
            if (questionType === 'radio' || questionType === 'checkbox' || questionType === 'dropdown') {
                optionsGroup.classList.remove('hidden');
            } else {
                optionsGroup.classList.add('hidden');
            }
        }

        function editQuestion(id, questionText, questionType, options) {
            document.getElementById('form-title').textContent = '✏️ Edit Question (ID: ' + id + ')';
            document.getElementById('form-action').value = 'edit';
            document.getElementById('edit-id').value = id;
            document.getElementById('question_text').value = questionText;
            document.getElementById('question_type').value = questionType;
            document.getElementById('options').value = options;
            document.getElementById('submit-btn').textContent = 'Update Question';
            document.getElementById('cancel-btn').style.display = 'inline-block';
            
            toggleOptionsField();
            
            // Scroll to form
            document.querySelector('.admin-panel').scrollIntoView({ behavior: 'smooth' });
        }

        function resetForm() {
            document.getElementById('form-title').textContent = '➕ Add New Question';
            document.getElementById('form-action').value = 'add';
            document.getElementById('edit-id').value = '';
            document.getElementById('question_text').value = '';
            document.getElementById('question_type').value = 'text';
            document.getElementById('options').value = '';
            document.getElementById('submit-btn').textContent = 'Add Question';
            document.getElementById('cancel-btn').style.display = 'none';
            toggleOptionsField();
        }
    </script>
</body>
</html>
