<?php
use Framework\Session;
?>
<!-- Nav -->
    <header class="bg-blue-900 text-white p-4">
      <div class="container mx-auto flex justify-between items-center">
        <h1 class="text-3xl font-semibold">
          <a href="/listings/create" style="color: white !important;">Prosple</a>
        </h1>
        <nav class="space-x-4 flex items-center gap-4">
          <?php if (Session::has('user')): ?>
            <!-- When logged in -->
            <div class="flex items-center gap-4">
              <span class="text-white">Welcome, <?php echo htmlspecialchars(Session::get('user')['name']); ?></span>
              <a
                href="/listings/create"
                class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded hover:shadow-md transition duration-300"
                ><i class="fa fa-edit"></i> Post a Job</a
              >
              <form method="POST" action="/logout" style="display: inline;">
                <button type="submit" class="text-white hover:underline" style="background: none; border: none; cursor: pointer;">
                  Logout
                </button>
              </form>
            </div>
          <?php else: ?>
            <!-- When not logged in -->
            <a href="/login" class="hover:underline" style="color: white !important;">Login</a>
            <a href="/register" class="hover:underline" style="color: white !important;">Register</a>
          <?php endif; ?>
        </nav>
      </div>
    </header>