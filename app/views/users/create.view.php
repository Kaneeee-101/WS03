<?php
    require basePath('App/views/partials/head.php'); ?>
<?php
    require basePath('App/views/partials/navbar.php'); ?>

    <!-- Registration Form Box -->
    <div class="flex justify-center items-center mt-20">
      <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-500 mx-6">
        <h2 class="text-4xl text-center font-bold mb-4">Register</h2>
        <?php loadPartial('errors', ['errors' => $errors ?? []]); ?>
        <?php loadPartial('message'); ?>
        <form method="POST" action="/auth/register">
          <div class="mb-4">
            <input
              type="text"
              name="name"
              placeholder="Full Name"
              value="<?= htmlspecialchars($user['name'] ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none <?= isset($errors['name']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['name'])) : ?>
              <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['name']) ?></p>
            <?php endif; ?>
          </div>
          <div class="mb-4">
            <input
              type="email"
              name="email"
              placeholder="Email Address"
              value="<?= htmlspecialchars($user['email'] ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none <?= isset($errors['email']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['email'])) : ?>
              <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['email']) ?></p>
            <?php endif; ?>
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="city"
              placeholder="City"
              value="<?= htmlspecialchars($user['city'] ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none <?= isset($errors['city']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['city'])) : ?>
              <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['city']) ?></p>
            <?php endif; ?>
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="state"
              placeholder="State"
              value="<?= htmlspecialchars($user['state'] ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none <?= isset($errors['state']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['state'])) : ?>
              <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['state']) ?></p>
            <?php endif; ?>
          </div>
          <div class="mb-4">
            <input
              type="password"
              name="password"
              placeholder="Password"
              class="w-full px-4 py-2 border rounded focus:outline-none <?= isset($errors['password']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['password'])) : ?>
              <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['password']) ?></p>
            <?php endif; ?>
          </div>
          <div class="mb-4">
            <input
              type="password"
              name="password_confirmation"
              placeholder="Confirm Password"
              class="w-full px-4 py-2 border rounded focus:outline-none <?= isset($errors['passwordConfirmation']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['passwordConfirmation'])) : ?>
              <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['passwordConfirmation']) ?></p>
            <?php endif; ?>
          </div>
          <button
            type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded focus:outline-none"
          >
            Register
          </button>

          <p class="mt-4 text-gray-500">
            Already have an account?
            <a class="text-blue-900" href="/auth/login">Login</a>
          </p>
        </form>
      </div>
    </div>
    <?php
    require basePath('App/views/partials/footer.php'); ?>