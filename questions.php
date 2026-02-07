<?php
/**
 * Questions Management - File-based storage for survey questions
 */

define('QUESTIONS_FILE', 'data/questions.json');
define('RESPONSES_FILE', 'data/responses.json');

// Ensure data directory exists
if (!is_dir('data')) {
    mkdir('data', 0755, true);
}

// Initialize questions file if it doesn't exist
if (!file_exists(QUESTIONS_FILE)) {
    file_put_contents(QUESTIONS_FILE, json_encode([], JSON_PRETTY_PRINT));
}

/**
 * Get all questions from storage
 */
function get_all_questions() {
    if (!file_exists(QUESTIONS_FILE)) {
        return [];
    }
    
    $content = file_get_contents(QUESTIONS_FILE);
    $questions = json_decode($content, true);
    
    if (!is_array($questions)) {
        return [];
    }
    
    // Sort by ID
    usort($questions, function($a, $b) {
        return ($a['id'] ?? 0) - ($b['id'] ?? 0);
    });
    
    return $questions;
}

/**
 * Get a single question by ID
 */
function get_question_by_id($id) {
    $questions = get_all_questions();
    
    foreach ($questions as $question) {
        if (($question['id'] ?? 0) == $id) {
            return $question;
        }
    }
    
    return null;
}

/**
 * Add a new question
 */
function add_question($question_text, $question_type = 'text', $options = '') {
    $questions = get_all_questions();
    
    // Get next ID
    $max_id = 0;
    foreach ($questions as $q) {
        if (($q['id'] ?? 0) > $max_id) {
            $max_id = $q['id'];
        }
    }
    
    $new_question = [
        'id' => $max_id + 1,
        'question_text' => $question_text,
        'question_type' => $question_type,
        'options' => $options,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    $questions[] = $new_question;
    
    return file_put_contents(QUESTIONS_FILE, json_encode($questions, JSON_PRETTY_PRINT)) !== false;
}

/**
 * Update an existing question
 */
function update_question($id, $question_text, $question_type = 'text', $options = '') {
    $questions = get_all_questions();
    
    $updated = false;
    foreach ($questions as &$question) {
        if (($question['id'] ?? 0) == $id) {
            $question['question_text'] = $question_text;
            $question['question_type'] = $question_type;
            $question['options'] = $options;
            $question['updated_at'] = date('Y-m-d H:i:s');
            $updated = true;
            break;
        }
    }
    
    if ($updated) {
        return file_put_contents(QUESTIONS_FILE, json_encode($questions, JSON_PRETTY_PRINT)) !== false;
    }
    
    return false;
}

/**
 * Delete a question
 */
function delete_question($id) {
    $questions = get_all_questions();
    $original_count = count($questions);
    
    $questions = array_filter($questions, function($question) use ($id) {
        return ($question['id'] ?? 0) != $id;
    });
    
    if (count($questions) < $original_count) {
        return file_put_contents(QUESTIONS_FILE, json_encode(array_values($questions), JSON_PRETTY_PRINT)) !== false;
    }
    
    return false;
}

/**
 * Save survey response
 */
function save_response($responses) {
    if (!file_exists(RESPONSES_FILE)) {
        file_put_contents(RESPONSES_FILE, json_encode([], JSON_PRETTY_PRINT));
    }
    
    $content = file_get_contents(RESPONSES_FILE);
    $responses_data = json_decode($content, true);
    
    if (!is_array($responses_data)) {
        $responses_data = [];
    }
    
    $responses_data[] = [
        'id' => count($responses_data) + 1,
        'responses' => $responses,
        'submitted_at' => date('Y-m-d H:i:s')
    ];
    
    return file_put_contents(RESPONSES_FILE, json_encode($responses_data, JSON_PRETTY_PRINT)) !== false;
}

/**
 * Get all responses
 */
function get_all_responses() {
    if (!file_exists(RESPONSES_FILE)) {
        return [];
    }
    
    $content = file_get_contents(RESPONSES_FILE);
    $responses = json_decode($content, true);
    
    return is_array($responses) ? $responses : [];
}

/**
 * Get statistics for a specific question
 */
function get_question_stats($question_id, $question_type, $options = '') {
    $responses = get_all_responses();
    $stats = [
        'total_responses' => count($responses),
        'answers' => []
    ];
    
    if ($question_type === 'text' || $question_type === 'textarea') {
        // For text questions, collect all unique answers
        $all_answers = [];
        foreach ($responses as $response) {
            if (isset($response['responses'][$question_id])) {
                $answer = trim($response['responses'][$question_id]);
                if (!empty($answer)) {
                    $all_answers[] = $answer;
                }
            }
        }
        $stats['answers'] = $all_answers;
        $stats['unique_answers'] = count(array_unique($all_answers));
        
    } elseif ($question_type === 'radio' || $question_type === 'dropdown') {
        // For radio/dropdown, count each option
        $options_list = $options ? array_map('trim', explode(',', $options)) : [];
        $counts = array_fill_keys($options_list, 0);
        
        foreach ($responses as $response) {
            if (isset($response['responses'][$question_id])) {
                $answer = trim($response['responses'][$question_id]);
                if (isset($counts[$answer])) {
                    $counts[$answer]++;
                } elseif (!empty($answer)) {
                    $counts[$answer] = 1;
                }
            }
        }
        
        $stats['answers'] = $counts;
        
    } elseif ($question_type === 'checkbox') {
        // For checkbox, count each option
        $options_list = $options ? array_map('trim', explode(',', $options)) : [];
        $counts = array_fill_keys($options_list, 0);
        
        foreach ($responses as $response) {
            if (isset($response['responses'][$question_id]) && is_array($response['responses'][$question_id])) {
                foreach ($response['responses'][$question_id] as $answer) {
                    $answer = trim($answer);
                    if (isset($counts[$answer])) {
                        $counts[$answer]++;
                    } elseif (!empty($answer)) {
                        $counts[$answer] = 1;
                    }
                }
            }
        }
        
        $stats['answers'] = $counts;
    }
    
    return $stats;
}

/**
 * Get overall survey statistics
 */
function get_overall_stats() {
    $responses = get_all_responses();
    $questions = get_all_questions();
    
    return [
        'total_responses' => count($responses),
        'total_questions' => count($questions),
        'first_response_date' => !empty($responses) ? $responses[0]['submitted_at'] : null,
        'last_response_date' => !empty($responses) ? end($responses)['submitted_at'] : null
    ];
}
