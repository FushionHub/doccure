<?php if (!empty($features)): ?>
                <?php foreach ($features as $f): ?>
                  <div class="feature-item text-center">
                    <?php if (!empty($f['link'])): ?><a href="<?= htmlspecialchars($f['link']) ?>"><?php endif; ?>
                    <img src="<?= htmlspecialchars($f['image'] ?: 'assets/img/features/feature-01.jpg') ?>" class="img-fluid" alt="<?= htmlspecialchars($f['title'] ?? 'Feature') ?>" />
                    <?php if (!empty($f['link'])): ?></a><?php endif; ?>
                    <p><?= htmlspecialchars($f['title'] ?? '') ?></p>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <!-- fallback static feature -->
                <div class="feature-item text-center">
                  <img src="assets/img/features/feature-01.jpg" class="img-fluid" alt="Feature" />
                  <p>Patient Ward</p>
                </div>
              <?php endif; ?>