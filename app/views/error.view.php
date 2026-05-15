<?php
    require basePath('app/views/partials/head.php'); ?>
<?php
    require basePath('app/views/partials/navbar.php'); ?>
<?php
    require basePath('app/views/partials/top-banner.php'); ?>

<section>
    <div class="container mx-auto p-4 mt-4">
        <div class="text-center text-3xl mb-4 font-bold border 
        border-gray-300 p-3"><?= $status ?></div>
        <p class="text-center text-2xl mb-4"> <?= $message ?>

        </p>

        <a href="/listings" class="block text-center text-white bg-blue-500 hover:bg-blue-700 px-4 py-2 rounded">Go Back to Listings</a>
</div>
</section>
