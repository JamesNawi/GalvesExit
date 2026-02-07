<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHS Exit Survey</title>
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
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }

        .survey-form {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .survey-form h2 {
            color: #2c3e50;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #3498db;
        }

        .survey-form p {
            margin-bottom: 1.5rem;
            color: #666;
        }

        .question-item {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #eee;
        }

        .question-item:last-of-type {
            border-bottom: none;
        }

        .question-item label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: #2c3e50;
            font-size: 1.1rem;
        }

        .question-item .required {
            color: #e74c3c;
        }

        .question-item input[type="text"],
        .question-item textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .question-item input[type="text"]:focus,
        .question-item textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .question-item textarea {
            min-height: 100px;
            resize: vertical;
        }

        .radio-group,
        .checkbox-group,
        .dropdown-group {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .radio-option,
        .checkbox-option,
        .dropdown-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .radio-option input,
        .checkbox-option input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .radio-option span,
        .checkbox-option span {
            font-size: 1rem;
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

        .btn-submit {
            width: 100%;
            padding: 1rem;
            font-size: 1.1rem;
            margin-top: 1rem;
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

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
        }

        .success-message h3 {
            margin-bottom: 0.5rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .privacy-note {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 5px;
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .survey-form {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>📝 SHS Exit Survey</h1>
    </header>

    <main class="container">
        <a href="index.html" class="back-link">← Back to Home</a>

        <?php
        require_once 'questions.php';

        $message = '';
        $messageType = '';
        $questions = get_all_questions();
        $showForm = true;

        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_survey'])) {
            $responses = [];
            $errors = [];

            foreach ($questions as $question) {
                $question_id = $question['id'];
                $field_name = 'q_' . $question_id;
                $question_type = $question['question_type'];
                
                if ($question_type === 'text' || $question_type === 'textarea') {
                    $responses[$question_id] = trim($_POST[$field_name] ?? '');
                } elseif ($question_type === 'radio' || $question_type === 'dropdown') {
                    $responses[$question_id] = $_POST[$field_name] ?? '';
                } elseif ($question_type === 'checkbox') {
                    $responses[$question_id] = $_POST[$field_name] ?? [];
                }
            }

            if (save_response($responses)) {
                $showForm = false;
                $message = 'success';
            } else {
                $message = 'There was an error submitting your response. Please try again.';
                $messageType = 'error';
            }
        }
        ?>

        <?php if ($showForm): ?>
            <?php if (!empty($message) && $messageType === 'error'): ?>
                <div class="error-message"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="POST" class="survey-form" id="survey-form">
                <h2>📋 Survey Questions</h2>
                <p>Please answer all questions below. Your responses are anonymous and will be used to improve our programs.</p>
                
                <div class="privacy-note">
                    <strong>🔒 Privacy Notice:</strong> This survey is anonymous. No personal identifying information is collected.
                </div>

                <?php if (empty($questions)): ?>
                    <div class="empty-state">
                        <p>No questions available at this time. Please check back later.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="question-item">
                            <label for="q_<?php echo $question['id']; ?>">
                                Q<?php echo $index + 1; ?>: <?php echo htmlspecialchars($question['question_text']); ?>
                            </label>
                            
                            <?php
                            $field_name = 'q_' . $question['id'];
                            $question_type = $question['question_type'];
                            $options = $question['options'] ?? '';
                            $options_list = $options ? array_map('trim', explode(',', $options)) : [];
                            ?>
                            
                            <?php if ($question_type === 'text'): ?>
                                <input type="text" name="<?php echo $field_name; ?>" id="<?php echo $field_name; ?>" placeholder="Your answer...">
                            
                            <?php elseif ($question_type === 'textarea'): ?>
                                <textarea name="<?php echo $field_name; ?>" id="<?php echo $field_name; ?>" placeholder="Write your detailed answer here..."></textarea>
                            
                            <?php elseif ($question_type === 'radio'): ?>
                                <div class="radio-group">
                                    <?php foreach ($options_list as $option): ?>
                                        <div class="radio-option">
                                            <input type="radio" name="<?php echo $field_name; ?>" id="<?php echo $field_name . '_' . htmlspecialchars($option); ?>" value="<?php echo htmlspecialchars($option); ?>">
                                            <label for="<?php echo $field_name . '_' . htmlspecialchars($option); ?>"><?php echo htmlspecialchars($option); ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            
                            <?php elseif ($question_type === 'checkbox'): ?>
                                <div class="checkbox-group">
                                    <?php foreach ($options_list as $option): ?>
                                        <div class="checkbox-option">
                                            <input type="checkbox" name="<?php echo $field_name; ?>[]" id="<?php echo $field_name . '_' . htmlspecialchars($option); ?>" value="<?php echo htmlspecialchars($option); ?>">
                                            <label for="<?php echo $field_name . '_' . htmlspecialchars($option); ?>"><?php echo htmlspecialchars($option); ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            
                            <?php elseif ($question_type === 'dropdown'): ?>
                                <select name="<?php echo $field_name; ?>" id="<?php echo $field_name; ?>">
                                    <option value="">Select an option...</option>
                                    <?php foreach ($options_list as $option): ?>
                                        <option value="<?php echo htmlspecialchars($option); ?>"><?php echo htmlspecialchars($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    
                    <button type="submit" name="submit_survey" class="btn btn-submit">Submit Survey</button>
                <?php endif; ?>
            </form>
        <?php else: ?>
            <div class="survey-form">
                <div class="success-message">
                    <h3>✅ Thank You!</h3>
                    <p>Your survey response has been submitted successfully.</p>
                    <p>We appreciate your time and valuable feedback.</p>
                    <a href="index.html" class="btn" style="margin-top: 1rem;">Return to Home</a>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
