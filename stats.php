<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Survey Statistics</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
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

        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card h3 {
            font-size: 2.5rem;
            color: #3498db;
            margin-bottom: 0.5rem;
        }

        .stat-card p {
            color: #666;
            font-size: 0.9rem;
        }

        .stat-card.total-responses h3 {
            color: #27ae60;
        }

        .stat-card.total-questions h3 {
            color: #9b59b6;
        }

        .questions-stats {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .questions-stats h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #3498db;
        }

        .question-stat {
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #eee;
        }

        .question-stat:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .question-stat h3 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }

        .question-stat .question-type {
            color: #666;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }

        .chart-container {
            position: relative;
            height: 300px;
            margin-top: 1rem;
        }

        .text-answers {
            margin-top: 1rem;
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            max-height: 200px;
            overflow-y: auto;
        }

        .text-answers h4 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .text-answers ul {
            list-style: none;
            padding: 0;
        }

        .text-answers li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
            color: #555;
        }

        .text-answers li:last-child {
            border-bottom: none;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }

        .empty-state p {
            font-size: 1.1rem;
        }

        .nav-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .nav-tabs .btn {
            padding: 0.75rem 1.5rem;
        }

        .nav-tabs .btn.active {
            background-color: #2c3e50;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .chart-container {
                height: 250px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>📊 Survey Statistics</h1>
    </header>

    <main class="container">
        <a href="index.html" class="back-link">← Back to Home</a>
        <a href="admin.php" class="back-link" style="margin-left: 1rem;">← Back to Admin Panel</a>

        <?php
        require_once 'questions.php';

        $questions = get_all_questions();
        $responses = get_all_responses();
        $overall_stats = get_overall_stats();
        ?>

        <!-- Overview Stats -->
        <section class="stats-overview">
            <div class="stat-card total-responses">
                <h3><?php echo $overall_stats['total_responses']; ?></h3>
                <p>Total Responses</p>
            </div>
            <div class="stat-card total-questions">
                <h3><?php echo $overall_stats['total_questions']; ?></h3>
                <p>Total Questions</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $overall_stats['first_response_date'] ? date('M d, Y', strtotime($overall_stats['first_response_date'])) : '-'; ?></h3>
                <p>First Response</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $overall_stats['last_response_date'] ? date('M d, Y', strtotime($overall_stats['last_response_date'])) : '-'; ?></h3>
                <p>Last Response</p>
            </div>
        </section>

        <!-- Questions Stats -->
        <section class="questions-stats">
            <h2>📈 Question Statistics</h2>
            
            <?php if (empty($questions)): ?>
                <div class="empty-state">
                    <p>No questions added yet. Add questions to see statistics.</p>
                    <a href="admin.php" class="btn" style="margin-top: 1rem;">Go to Admin Panel</a>
                </div>
            <?php elseif (empty($responses)): ?>
                <div class="empty-state">
                    <p>No survey responses yet. Share the survey link to collect responses.</p>
                    <p style="margin-top: 0.5rem; font-size: 0.9rem;">Survey URL: <strong><?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . '/survey-form.php'; ?></strong></p>
                </div>
            <?php else: ?>
                <?php foreach ($questions as $index => $question): ?>
                    <?php 
                        $stats = get_question_stats(
                            $question['id'], 
                            $question['question_type'], 
                            $question['options'] ?? ''
                        );
                    ?>
                    <div class="question-stat" id="q-<?php echo $question['id']; ?>">
                        <h3>Q<?php echo $index + 1; ?>: <?php echo htmlspecialchars($question['question_text']); ?></h3>
                        <p class="question-type">
                            Type: <strong><?php echo htmlspecialchars(ucfirst($question['question_type'])); ?></strong>
                            | Total Answers: <strong><?php echo $stats['total_responses']; ?></strong>
                        </p>
                        
                        <?php if ($question['question_type'] === 'text' || $question['question_type'] === 'textarea'): ?>
                            <?php if (!empty($stats['answers'])): ?>
                                <div class="text-answers">
                                    <h4>Unique Answers (<?php echo $stats['unique_answers']; ?>):</h4>
                                    <ul>
                                        <?php foreach ($stats['answers'] as $answer): ?>
                                            <li><?php echo htmlspecialchars($answer); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php else: ?>
                                <p style="color: #999; font-style: italic;">No text answers yet.</p>
                            <?php endif; ?>
                        
                        <?php else: ?>
                            <div class="chart-container">
                                <canvas id="chart-<?php echo $question['id']; ?>"></canvas>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>

    <?php if (!empty($questions) && !empty($responses)): ?>
        <script>
            <?php foreach ($questions as $question): ?>
                <?php 
                    $stats = get_question_stats(
                        $question['id'], 
                        $question['question_type'], 
                        $question['options'] ?? ''
                    );
                ?>
                
                <?php if ($question['question_type'] !== 'text' && $question['question_type'] !== 'textarea'): ?>
                    <?php if (!empty($stats['answers'])): ?>
                        new Chart(document.getElementById('chart-<?php echo $question['id']; ?>'), {
                            type: 'bar',
                            data: {
                                labels: <?php echo json_encode(array_keys($stats['answers'])); ?>,
                                datasets: [{
                                    label: 'Responses',
                                    data: <?php echo json_encode(array_values($stats['answers'])); ?>,
                                    backgroundColor: [
                                        'rgba(52, 152, 219, 0.8)',
                                        'rgba(46, 204, 113, 0.8)',
                                        'rgba(155, 89, 182, 0.8)',
                                        'rgba(241, 196, 15, 0.8)',
                                        'rgba(231, 76, 60, 0.8)',
                                        'rgba(26, 188, 156, 0.8)',
                                        'rgba(230, 126, 34, 0.8)',
                                        'rgba(149, 165, 166, 0.8)'
                                    ],
                                    borderColor: [
                                        'rgba(52, 152, 219, 1)',
                                        'rgba(46, 204, 113, 1)',
                                        'rgba(155, 89, 182, 1)',
                                        'rgba(241, 196, 15, 1)',
                                        'rgba(231, 76, 60, 1)',
                                        'rgba(26, 188, 156, 1)',
                                        'rgba(230, 126, 34, 1)',
                                        'rgba(149, 165, 166, 1)'
                                    ],
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: {
                                            stepSize: 1
                                        }
                                    }
                                }
                            }
                        });
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </script>
    <?php endif; ?>
</body>
</html>
