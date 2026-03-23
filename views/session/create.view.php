<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/nav.php') ?>

<main class="flex justify-center items-center mt-8">
    <div class="w-full max-w-xs">
        <form class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4" action="/session" method="POST">
            <h1 class="mb-6 text-center font-bold text-xl">Log In!</h1>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                    Email
                </label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="email" name="email" type="email" placeholder="Email" value="<?= old('email') ?>" required>

                <?php if (isset($errors['email'])) : ?>
                    <p class="text-red-500 text-xs italic">
                        <?= $errors['email'] ?>
                    </p>
                <?php endif ?>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                    Password
                </label>
                <input class="shadow appearance-none border border-red-500 rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline" id="password" name="password" type="password" placeholder="******************" required>

                <?php if (isset($errors['password'])) : ?>
                    <p class="text-red-500 text-xs italic">
                        <?= $errors['password'] ?>
                    </p>
                <?php endif ?>
            </div>
            <div class="flex items-center justify-center">
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                    Log In
                </button>
            </div>

            <div class="mt-6">
                <?php if (isset($errors['general'])) : ?>
                    <p class="text-red-500 text-xs italic">
                        <?= $errors['general'] ?>
                    </p>
                <?php endif ?>
            </div>

        </form>
        <p class="text-center text-gray-500 text-xs">
            &copy;2024. All rights reserved.
        </p>
    </div>
</main>

<?php require base_path('views/partials/footer.php') ?>