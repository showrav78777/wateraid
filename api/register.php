<?php
require_once 'config.php';

// Handle CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get JSON input
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    // Validate required fields
    if (empty($data['fullName']) || empty($data['email']) || empty($data['phone']) || 
        empty($data['organization']) || empty($data['participationType'])) {
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled.']);
        exit;
    }

    // Sanitize input
    $fullName = trim($data['fullName']);
    $email = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
    $phone = trim($data['phone']);
    $organization = trim($data['organization']);
    $participationType = trim($data['participationType']);
    $dietaryRestriction = isset($data['dietaryRestriction']) ? trim($data['dietaryRestriction']) : '';
    $additionalComments = isset($data['additionalComments']) ? trim($data['additionalComments']) : '';

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
        exit;
    }

    $conn = getDBConnection();

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM registrations WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'This email is already registered.']);
        $stmt->close();
        $conn->close();
        exit;
    }

    // Insert registration
    $stmt = $conn->prepare("INSERT INTO registrations (full_name, email, phone, organization, participation_type, dietary_restriction, additional_comments, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssssss", $fullName, $email, $phone, $organization, $participationType, $dietaryRestriction, $additionalComments);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Registration successful!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>

