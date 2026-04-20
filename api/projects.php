<?php
/**
 * GET /api/projects.php
 * Returns all portfolio projects as a JSON array.
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: public, max-age=60');

require_once __DIR__ . '/../includes/db.php';

try {
    $pdo  = getDB();
    $stmt = $pdo->query(
        'SELECT id, title, category, description, image_url, grad_from, grad_to,
                tech_stack, live_url, github_url, featured, sort_order
         FROM projects
         ORDER BY sort_order ASC, id ASC'
    );
    $projects = $stmt->fetchAll();

    // Convert tech_stack string to array for easier front-end use
    foreach ($projects as &$project) {
        $project['tech_stack'] = array_map(
            'trim',
            explode(',', $project['tech_stack'])
        );
        $project['featured'] = (bool) $project['featured'];
    }
    unset($project);

    echo json_encode([
        'success' => true,
        'data'    => $projects,
        'count'   => count($projects),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to fetch projects.']);
}
