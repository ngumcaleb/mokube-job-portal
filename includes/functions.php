<?php
// MOKUBE Core Functions

/**
 * AI Match Engine Algorithm
 * Computes compatibility score (0-100%) between a seeker and a job based on skills.
 */
function calculateMatchScore($conn, $seekerId, $jobId) {
    // 1. Get Job Skills
    $jobSkills = [];
    $stmt = $conn->prepare("SELECT skill_id FROM job_skills WHERE job_id = ?");
    $stmt->bind_param("i", $jobId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $jobSkills[] = $row['skill_id'];
    }
    
    if (empty($jobSkills)) return 0;
    
    // 2. Get User Skills
    $userSkills = [];
    $stmt = $conn->prepare("SELECT skill_id FROM user_skills WHERE user_id = ?");
    $stmt->bind_param("i", $seekerId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $userSkills[] = $row['skill_id'];
    }
    
    // 3. Compute Match
    $matchCount = count(array_intersect($jobSkills, $userSkills));
    $baseScore = ($matchCount / count($jobSkills)) * 100;
    
    // 4. UI Boost: Give 5% if user has a professional summary
    $stmt = $conn->prepare("SELECT professional_summary FROM profiles_candidate WHERE user_id = ?");
    $stmt->bind_param("i", $seekerId);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if (!empty($res['professional_summary'])) {
        $baseScore = min(100, $baseScore + 5);
    }
    
    return round($baseScore);
}

/**
 * Profile Completion Algorithm
 * Calculates percentage of profile completion based on 5 criteria.
 */
function getSeekerProfileCompletion($conn, $seekerId) {
    $score = 0;
    
    // Fetch profile
    $stmt = $conn->prepare("SELECT main_cv_path, professional_summary FROM profiles_candidate WHERE user_id = ?");
    $stmt->bind_param("i", $seekerId);
    $stmt->execute();
    $profile = $stmt->get_result()->fetch_assoc();
    
    if ($profile) {
        if (!empty($profile['main_cv_path'])) $score += 20;
        if (!empty($profile['professional_summary'])) $score += 15;
    }
    
    // Check skills
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM user_skills WHERE user_id = ?");
    $stmt->bind_param("i", $seekerId);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()['count'] > 0) $score += 25;
    
    // Check education
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM education WHERE user_id = ?");
    $stmt->bind_param("i", $seekerId);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()['count'] > 0) $score += 20;
    
    // Check experience
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM experience WHERE user_id = ?");
    $stmt->bind_param("i", $seekerId);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()['count'] > 0) $score += 20;
    
    return min(100, $score);
}

/**
 * Handle Auth Check
 */
function redirectIfNotLoggedIn() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

/**
 * Handle Role Check
 */
function redirectIfWrongRole($allowedRoles) {
    if (!in_array($_SESSION['role'], $allowedRoles)) {
        header("Location: " . $_SESSION['role'] . ".php");
        exit();
    }
}
?>
