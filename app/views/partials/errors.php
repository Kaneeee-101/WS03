 <?php if (!empty($errors)) : ?>
          <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded mb-6">
            <ul class="list-disc list-inside">
              <?php foreach ($errors as $error) : ?>
                <li><?= htmlspecialchars($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>