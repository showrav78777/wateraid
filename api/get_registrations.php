<?php
require_once 'config.php';

// Handle CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $conn = getDBConnection();

    // Get search and filter parameters
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $filter = isset($_GET['filter']) ? trim($_GET['filter']) : 'all';

    // Build query
    $whereConditions = [];
    $params = [];
    $types = '';

    if (!empty($search)) {
        $whereConditions[] = "(full_name LIKE ? OR email LIKE ? OR organization LIKE ?)";
        $searchParam = "%{$search}%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
        $types .= 'sss';
    }

    if ($filter !== 'all') {
        $whereConditions[] = "participation_type = ?";
        $params[] = $filter;
        $types .= 's';
    }

    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

    // Get registrations
    $query = "SELECT * FROM registrations {$whereClause} ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $registrations = [];

    while ($row = $result->fetch_assoc()) {
        $registrations[] = $row;
    }

    // Get statistics
    $statsQuery = "SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN participation_type = 'General' THEN 1 ELSE 0 END) as general,
        SUM(CASE WHEN participation_type = 'Student' THEN 1 ELSE 0 END) as students,
        SUM(CASE WHEN participation_type = 'Speaker' THEN 1 ELSE 0 END) as speakers
        FROM registrations";
    
    $statsResult = $conn->query($statsQuery);
    $statistics = $statsResult->fetch_assoc();

    echo json_encode([
        'success' => true,
        'registrations' => $registrations,
        'statistics' => [
            'total' => (int)$statistics['total'],
            'general' => (int)$statistics['general'],
            'students' => (int)$statistics['students'],
            'speakers' => (int)$statistics['speakers']
        ]
    ]);

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>

