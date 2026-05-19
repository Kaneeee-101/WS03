<?php
    require basePath('app/views/partials/head.php'); ?>
<?php
    require basePath('app/views/partials/navbar.php'); ?>

    <!-- Job Post Form Box -->
    <section class="flex justify-center items-center mt-20">
      <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mx-6">
        <h2 class="text-4xl text-center font-bold mb-4">Create Job Listing</h2>
        <?php loadPartial('message'); ?>
        <form method="POST" action="/listings/create">
          <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">Job Info</h2>

          <div class="mb-4">
            <input
              type="text"
              name="title"
              placeholder="Job Title"
              value="<?= htmlspecialchars($listing['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none bg-white text-black placeholder-white <?= isset($errors['title']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['title'])) : ?>
              <p class="bg-red-500 text-white text-sm mt-2 px-3 py-2 rounded"><?= htmlspecialchars($errors['title']) ?></p>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <textarea
              name="description"
              placeholder="Job Description"
              class="w-full px-4 py-2 border rounded focus:outline-none bg-white text-black placeholder-white <?= isset($errors['description']) ? 'border-red-500' : '' ?>"
              rows="5"
            ><?= htmlspecialchars($listing['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            <?php if (!empty($errors['description'])) : ?>
              <p class="bg-red-500 text-white text-sm mt-2 px-3 py-2 rounded"><?= htmlspecialchars($errors['description']) ?></p>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <input
              type="text"
              name="salary"
              placeholder="Annual Salary"
              value="<?= htmlspecialchars($listing['salary'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none bg-white text-black placeholder-white <?= isset($errors['salary']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['salary'])) : ?>
              <p class="bg-red-500 text-white text-sm mt-2 px-3 py-2 rounded"><?= htmlspecialchars($errors['salary']) ?></p>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <input
              type="text"
              name="requirements"
              placeholder="Requirements"
              value="<?= htmlspecialchars($listing['requirements'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none bg-white text-black placeholder-white <?= isset($errors['requirements']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['requirements'])) : ?>
              <p class="bg-red-500 text-white text-sm mt-2 px-3 py-2 rounded"><?= htmlspecialchars($errors['requirements']) ?></p>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <input
              type="text"
              name="benefits"
              placeholder="Benefits"
              value="<?= htmlspecialchars($listing['benefits'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none bg-white text-black placeholder-white <?= isset($errors['benefits']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['benefits'])) : ?>
              <p class="bg-red-500 text-white text-sm mt-2 px-3 py-2 rounded"><?= htmlspecialchars($errors['benefits']) ?></p>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <input
              type="text"
              name="tags"
              placeholder="Tags"
              value="<?= htmlspecialchars($listing['tags'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none bg-white text-black placeholder-white <?= isset($errors['tags']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['tags'])) : ?>
              <p class="bg-red-500 text-white text-sm mt-2 px-3 py-2 rounded"><?= htmlspecialchars($errors['tags']) ?></p>
            <?php endif; ?>
          </div>

          <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">Company Info & Location</h2>

          <div class="mb-4">
            <input
              type="text"
              name="company"
              placeholder="Company Name"
              value="<?= htmlspecialchars($listing['company'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none bg-white text-black placeholder-white <?= isset($errors['company']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['company'])) : ?>
              <p class="bg-red-500 text-white text-sm mt-2 px-3 py-2 rounded"><?= htmlspecialchars($errors['company']) ?></p>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <input
              type="text"
              name="city"
              placeholder="City"
              value="<?= htmlspecialchars($listing['city'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none bg-white text-black placeholder-white <?= isset($errors['city']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['city'])) : ?>
              <p class="bg-red-500 text-white text-sm mt-2 px-3 py-2 rounded"><?= htmlspecialchars($errors['city']) ?></p>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <input
              type="text"
              name="state"
              placeholder="State"
              value="<?= htmlspecialchars($listing['state'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none bg-white text-black placeholder-white <?= isset($errors['state']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['state'])) : ?>
              <p class="bg-red-500 text-white text-sm mt-2 px-3 py-2 rounded"><?= htmlspecialchars($errors['state']) ?></p>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <input
              type="text"
              name="phone"
              placeholder="Phone"
              value="<?= htmlspecialchars($listing['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none bg-white text-black placeholder-white <?= isset($errors['phone']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['phone'])) : ?>
              <p class="bg-red-500 text-white text-sm mt-2 px-3 py-2 rounded"><?= htmlspecialchars($errors['phone']) ?></p>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <input
              type="email"
              name="email"
              placeholder="Email Address For Applications"
              value="<?= htmlspecialchars($listing['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none bg-white text-black placeholder-white <?= isset($errors['email']) ? 'border-red-500' : '' ?>"
            />
            <?php if (!empty($errors['email'])) : ?>
              <p class="bg-red-500 text-white text-sm mt-2 px-3 py-2 rounded"><?= htmlspecialchars($errors['email']) ?></p>
            <?php endif; ?>
          </div>

          <button
            type="submit"
            class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 my-3 rounded focus:outline-none"
          >
            Save
          </button>

          <a
            href="/listings"
            class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none"
          >
            Cancel
          </a>
        </form>
      </div>
    </section>

<?php
    require basePath('app/views/partials/footer.php'); ?>