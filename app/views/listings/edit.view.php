<?php
    require basePath('app/views/partials/head.php'); ?>
<?php
    require basePath('app/views/partials/navbar.php'); ?>
<?php
    require basePath('app/views/partials/top-banner.php'); ?>
      <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mx-6">
        <h2 class="text-4xl text-center font-bold mb-2">Edit Job Listing</h2>
        <p class="text-center text-gray-600 mb-6">Update your job listing details before publishing.</p>

           <?php
            $errors = $errors ?? [];
            loadpartial('errors');
           ?>

        <form method="POST" action="/listing/<?= $listing->id ?>/edit">
          <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
            Job Info
          </h2>
          <div class="mb-4">
            <input
              type="text"
              name="title"
              placeholder="Job Title"
              value="<?= htmlspecialchars($listing->title ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <textarea
              name="description"
              placeholder="Job Description"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            ><?= htmlspecialchars($listing->description ?? '') ?></textarea>
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="salary"
              placeholder="Annual Salary"
              value="<?= htmlspecialchars($listing->salary ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="requirements"
              placeholder="Requirements"
              value="<?= htmlspecialchars($listing->requirements ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="benefits"
              placeholder="Benefits"
              value="<?= htmlspecialchars($listing->benefits ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="tags"
              placeholder="Tags"
              value="<?= htmlspecialchars($listing->tags ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
            Company Info & Location
          </h2>
          <div class="mb-4">
            <input
              type="text"
              name="company"
              placeholder="Company Name"
              value="<?= htmlspecialchars($listing->company ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="city"
              placeholder="City"
              value="<?= htmlspecialchars($listing->city ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="state"
              placeholder="State"
              value="<?= htmlspecialchars($listing->state ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input  
              type="text"
              name="phone"
              placeholder="Phone"
              value="<?= htmlspecialchars($listing->phone ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input
              type="email"
              name="email"
              placeholder="Email Address For Applications"
              value="<?= htmlspecialchars($listing->email ?? '') ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <button
            class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 my-3 rounded focus:outline-none"
          >
            Save Changes
          </button>
          <a
            href="/listing/<?= $listing->id ?>"
            class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none"
          >
            Cancel
          </a>
        </form>
      </div>
    </section>
 <?php
    require basePath('app/views/partials/bottom-banner.php'); ?>
<?php
    require basePath('app/views/partials/footer.php'); ?>