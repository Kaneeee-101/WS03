<?php
    require basePath('app/views/partials/head.php'); ?>
<?php
    require basePath('app/views/partials/navbar.php'); ?>
<?php loadPartial('message'); ?>
    <!-- Login Form Box -->
    <div class="flex justify-center items-center mt-20">
      <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-500 mx-6">
        <h2 class="text-4xl text-center font-bold mb-4">Login</h2>
        <?php loadPartial('errors', ['errors' => $errors ?? []]); ?>
        <?php if (!empty($errors['credentials'])) : ?>
          <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded mb-6">
            <?= htmlspecialchars($errors['credentials']) ?>
          </div>
        <?php endif; ?>
        <form method="POST" action="/auth/login">
          <div class="mb-4">
            <input
              type="email"
              name="email"
              placeholder="Email Address"
              required
              value="<?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none <?= isset($errors['email']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['email'])) : ?>
              <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['email']) ?></p>
            <?php endif; ?>
          </div>
          <div class="mb-4">
            <input
              type="password"
              name="password"
              placeholder="Password"
              required
              class="w-full px-4 py-2 border rounded focus:outline-none <?= isset($errors['password']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['password'])) : ?>
              <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['password']) ?></p>
            <?php endif; ?>
          </div>
          <button
            type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded focus:outline-none"
          >
            Login
          </button>

          <p class="mt-4 text-gray-500">
            Don't have an account?
            <a class="text-blue-900" href="/auth/register">Register</a>
          </p>
        </form>
      </div>
    </div>
<?php
    require basePath('app/views/partials/footer.php'); ?>