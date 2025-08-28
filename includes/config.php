<?php
// includes/config.php
// Configuration file for the research website

// Site Configuration
define('SITE_TITLE', 'AI Research Hub');
define('SITE_DESCRIPTION', 'Advanced AI Research and Development');
define('SITE_URL', 'http://localhost/research-website');
define('SITE_VERSION', '1.0.0');

// Database Configuration (if needed later)
define('DB_HOST', 'localhost');
define('DB_NAME', 'research_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Research Data
$research_papers = [
    [
        'title' => 'Advanced Language Models in Natural Language Processing',
        'description' => 'Exploring the capabilities and applications of large-scale language models in various NLP tasks.',
        'date' => '2025-01-15',
        'authors' => 'Dr. Jane Smith, Prof. Michael Johnson',
        'category' => 'Natural Language Processing',
        'status' => 'Published',
        'abstract' => 'This research investigates the performance of advanced language models across multiple domains including text generation, summarization, and question answering.',
        'tags' => ['AI', 'NLP', 'Machine Learning', 'Language Models']
    ],
    [
        'title' => 'Multimodal AI Systems: Bridging Vision and Language',
        'description' => 'A comprehensive study on integrating computer vision with natural language understanding.',
        'date' => '2024-12-20',
        'authors' => 'Dr. Sarah Chen, Dr. Robert Williams',
        'category' => 'Computer Vision',
        'status' => 'Under Review',
        'abstract' => 'We present a novel approach to combining visual and textual information for improved AI system performance.',
        'tags' => ['Computer Vision', 'Multimodal', 'Deep Learning', 'AI']
    ],
    [
        'title' => 'Ethical AI Development: Principles and Practices',
        'description' => 'Guidelines for responsible AI development and deployment in real-world applications.',
        'date' => '2025-02-01',
        'authors' => 'Prof. Emily Davis, Dr. Alex Thompson',
        'category' => 'AI Ethics',
        'status' => 'Draft',
        'abstract' => 'This paper outlines essential principles for ethical AI development and provides practical implementation strategies.',
        'tags' => ['Ethics', 'AI Safety', 'Responsible AI', 'Policy']
    ]
];

// Navigation Menu
$navigation = [
    'Home' => 'index.php',
    'Research' => '#research',
    'Publications' => '#publications',
    'Team' => '#team',
    'About' => '#about',
    'Contact' => '#contact'
];

// Site Statistics
$site_stats = [
    'total_papers' => count($research_papers),
    'active_researchers' => 12,
    'collaborations' => 8,
    'citations' => 1247
];

// Utility Functions
function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

function getStatusBadgeClass($status) {
    switch(strtolower($status)) {
        case 'published':
            return 'status-published';
        case 'under review':
            return 'status-review';
        case 'draft':
            return 'status-draft';
        default:
            return 'status-default';
    }
}

function generateMetaTags($title = '', $description = '') {
    $site_title = !empty($title) ? $title . ' - ' . SITE_TITLE : SITE_TITLE;
    $site_description = !empty($description) ? $description : SITE_DESCRIPTION;
    
    return [
        'title' => htmlspecialchars($site_title),
        'description' => htmlspecialchars($site_description)
    ];
}
?>