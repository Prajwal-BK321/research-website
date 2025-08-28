<?php
// index.php - Main page
$page_title = 'Advanced AI Research';
$page_description = 'Cutting-edge research in artificial intelligence, machine learning, and natural language processing';

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Advanced AI Research</h1>
            <p class="hero-subtitle">
                Pioneering breakthroughs in artificial intelligence, machine learning, 
                and natural language processing to shape the future of technology.
            </p>
            
            <div class="hero-stats">
                <?php foreach ($site_stats as $key => $value): ?>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo number_format($value); ?></span>
                        <span class="stat-label"><?php echo str_replace('_', ' ', ucwords($key, '_')); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Research Section -->
<section id="research" class="research-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Latest Research</h2>
            <p class="section-description">
                Explore our cutting-edge research papers and discoveries in artificial intelligence, 
                featuring innovative approaches to machine learning, natural language processing, 
                and ethical AI development.
            </p>
        </div>
        
        <div class="research-grid">
            <?php foreach ($research_papers as $paper): ?>
                <article class="research-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <a href="#paper-<?php echo md5($paper['title']); ?>">
                                <?php echo htmlspecialchars($paper['title']); ?>
                            </a>
                        </h3>
                        
                        <div class="card-meta">
                            <span><i class="fas fa-calendar"></i> <?php echo formatDate($paper['date']); ?></span>
                            <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($paper['authors']); ?></span>
                            <span class="status-badge <?php echo getStatusBadgeClass($paper['status']); ?>">
                                <?php echo htmlspecialchars($paper['status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <p class="card-description">
                        <?php echo htmlspecialchars($paper['description']); ?>
                    </p>
                    
                    <div class="card-tags">
                        <?php foreach ($paper['tags'] as $tag): ?>
                            <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="card-footer">
                        <strong>Category:</strong> <?php echo htmlspecialchars($paper['category']); ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 3rem;">
            <a href="#publications" class="btn btn-primary">
                <i class="fas fa-arrow-right"></i>
                View All Publications
            </a>
        </div>
    </div>
</section>

<!-- Abstract Modal (for detailed views) -->
<div id="abstractModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div id="modalContent">
            <!-- Dynamic content will be loaded here -->
        </div>
    </div>
</div>

<!-- Additional Sections -->
<section id="about" class="research-section" style="background: var(--bg-secondary);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">About Our Research</h2>
            <p class="section-description">
                Our research team is dedicated to advancing the field of artificial intelligence 
                through innovative methodologies, ethical practices, and collaborative partnerships 
                with leading institutions worldwide.
            </p>
        </div>
        
        <div class="research-grid">
            <div class="research-card">
                <h3><i class="fas fa-brain" style="color: var(--primary-color); margin-right: 0.5rem;"></i>Machine Learning</h3>
                <p>Developing next-generation algorithms for pattern recognition, predictive modeling, and automated decision-making systems.</p>
            </div>
            
            <div class="research-card">
                <h3><i class="fas fa-language" style="color: var(--primary-color); margin-right: 0.5rem;"></i>Natural Language Processing</h3>
                <p>Advancing language understanding, generation, and translation capabilities through innovative neural network architectures.</p>
            </div>
            
            <div class="research-card">
                <h3><i class="fas fa-eye" style="color: var(--primary-color); margin-right: 0.5rem;"></i>Computer Vision</h3>
                <p>Creating intelligent systems capable of interpreting and understanding visual information from the world around us.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>