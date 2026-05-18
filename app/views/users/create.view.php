<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Prosple</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/css/style.css" />
    <link rel="stylesheet" href="/css/custom.css" />
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <!-- Navigation Bar -->
    <?php require basePath('app/views/Partials/navbar.php'); ?>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center py-12 px-4">
        <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
            <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">Create Account</h2>

            <!-- Display Validation Errors -->
            <?php loadPartial('errors', ['errors' => $errors ?? []]); ?>

            <form method="POST" action="/register" class="space-y-4">
                <!-- Full Name -->
                <div>
                    <label for="name" class="block text-gray-700 font-bold mb-2">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>"
                        placeholder="Enter your full name"
                        class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                        required
                    />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-gray-700 font-bold mb-2">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                        placeholder="Enter your email"
                        class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                        required
                    />
                </div>

                <!-- City -->
                <div>
                    <label for="city" class="block text-gray-700 font-bold mb-2">City</label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>"
                        placeholder="Enter your city"
                        class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                    />
                </div>

                <!-- State -->
                <div>
                    <label for="state" class="block text-gray-700 font-bold mb-2">State</label>
                    <input
                        type="text"
                        id="state"
                        name="state"
                        value="<?php echo htmlspecialchars($user['state'] ?? ''); ?>"
                        placeholder="Enter your state"
                        class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                    />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-gray-700 font-bold mb-2">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter password (min 6 characters)"
                        class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                        required
                    />
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="block text-gray-700 font-bold mb-2">Confirm Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                        required
                    />
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition"
                >
                    Register
                </button>
            </form>

            <!-- Link to Login -->
            <p class="text-center text-gray-600 mt-4">
                Already have an account?
                <a href="/login" class="text-blue-600 font-bold hover:text-blue-700">Login here</a>
            </p>
        </div>
    </main>

    <!-- Footer -->
    <?php require basePath('app/views/Partials/footer.php'); ?>
</body>
</html>
