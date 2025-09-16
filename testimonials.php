<?php
// This file now expects the $testimonials variable to be passed from the including file
// If it's not set, we'll use fallback data
?>

<section class="testimonials-section py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4 text-warning fw-bold">TESTIMONIALS</h2>
    <p class="text-center mb-5">What our users say about our research platform.</p>

    <div class="d-flex overflow-auto gap-4 px-2 testimonials-container">
      <?php if (!empty($testimonials)): ?>
        <?php foreach ($testimonials as $t): ?>
          <div class="card flex-shrink-0 shadow-sm p-3 testimonial-card">
            <div class="text-center">
              <?php if (!empty($t['image_url'])): ?>
                <img src="<?php echo htmlspecialchars($t['image_url']); ?>" class="rounded-circle mb-3" style="width: 80px; height: 80px; object-fit: cover;" alt="<?php echo htmlspecialchars($t['author_name']); ?>">
              <?php else: ?>
                <div class="rounded-circle mb-3 d-inline-flex align-items-center justify-content-center bg-secondary text-white" style="width: 80px; height: 80px;">
                  <i class="fas fa-user fa-2x"></i>
                </div>
              <?php endif; ?>
              <p class="fst-italic text-muted">"<?php echo htmlspecialchars($t['content']); ?>"</p>
              
              <!-- Star rating -->
              <div class="mb-2">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <i class="fas fa-star <?php echo $i <= $t['rating'] ? 'text-warning' : 'text-secondary'; ?>"></i>
                <?php endfor; ?>
              </div>
              
              <h5 class="fw-semibold mb-0"><?php echo htmlspecialchars($t['author_name']); ?></h5>
              <?php if (!empty($t['author_position'])): ?>
                <p class="text-muted small"><?php echo htmlspecialchars($t['author_position']); ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- Fallback testimonials -->
        <?php
        $fallback_testimonials = [
          [
            'name' => 'Avinash Kr',
            'role' => 'Co-Founder & CEO',
            'text' => 'This platform has been invaluable for our research team. The quality of resources is exceptional.',
            'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80'
          ],
          [
            'name' => 'Bharat Kunal',
            'role' => 'Research Manager',
            'text' => 'The collection of research papers and thesis is comprehensive and well-organized.',
            'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=150&q=80'
          ],
          [
            'name' => 'Prabhakar D',
            'role' => 'University Professor',
            'text' => 'My students find this platform extremely useful for their academic research projects.',
            'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&q=80'
          ]
        ];

        foreach ($fallback_testimonials as $t) {
        ?>
        <div class="card flex-shrink-0 shadow-sm p-3 testimonial-card">
          <div class="text-center">
            <img src="<?= $t['image'] ?>" class="rounded-circle mb-3" style="width: 80px; height: 80px;" alt="<?= $t['name'] ?>">
            <p class="fst-italic text-muted">"<?= $t['text'] ?>"</p>
            <h5 class="fw-semibold mb-0"><?= $t['name'] ?></h5>
            <p class="text-muted small"><?= $t['role'] ?></p>
          </div>
        </div>
        <?php } ?>
      <?php endif; ?>
    </div>
  </div>
</section>