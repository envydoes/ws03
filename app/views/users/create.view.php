<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Prosple</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <!-- Navigation Bar -->
    <header class="bg-blue-900 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-3xl font-semibold">
                <a href="/listings/create" style="color: white !important;">Prosple</a>
            </h1>
            <nav class="space-x-4">
                <a href="/login" class="hover:underline" style="color: white !important;">Login</a>
                <a href="/register" class="hover:underline" style="color: white !important;">Register</a>
            </nav>
        </div>
    </header>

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
    <footer class="bg-gray-900 text-white text-center py-6 mt-12">
        <p>Copyright © 2024, All Rights Reserved</p>
    </footer>
</body>
</html>
