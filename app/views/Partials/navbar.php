<?php
use Framework\Session;
?>
<!-- Nav -->
    <header class="text-white p-4">
      <div class="container mx-auto flex justify-between items-center">
        <h1 class="text-3xl font-semibold">
          <a href="/listings/create" class="text-white">Prosple</a>
        </h1>
        <nav class="space-x-4 flex items-center gap-4">
          <?php if (Session::has('user')): ?>
            <!-- When logged in -->
            <div class="flex items-center gap-4">
              <span class="text-white">Welcome, <?php echo htmlspecialchars(Session::get('user')['name']); ?></span>
              <form method="POST" action="/logout" style="display: inline;">
                <button type="submit" class="hover:underline" style="background: none; border: none; cursor: pointer; color: #ffffff;">
                  Logout
                </button>
              </form>
              <a
                href="/listings/create"
                class="post-job-btn text-white px-4 py-2 rounded hover:shadow-md transition duration-300 font-semibold"
                ><i class="fa-solid fa-pen mr-2"></i>Post a Job</a
              >
            </div>
          <?php else: ?>
            <!-- When not logged in -->
            <a href="/login" class="hover:underline text-white">Login</a>
            <a href="/register" class="hover:underline text-white">Register</a>
          <?php endif; ?>
        </nav>
      </div>
    </header>