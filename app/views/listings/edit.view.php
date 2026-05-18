<?php 
    loadPartial('head');
    loadPartial('navbar');
    loadPartial('topbanner'); 
?>
<!-- Edit Job Form Box -->
    <section class="flex justify-center items-center mt-20">
      <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mx-6">
        <h2 class="text-4xl text-center font-bold mb-4">Edit Job Listing</h2>
        
        <!-- Error Messages -->
        <?php if (!empty($errors)): ?>
          <?php foreach($errors as $error): ?>
            <div class="message bg-red-100 border border-red-400 text-red-700 p-3 my-3 rounded">
              <?php echo htmlspecialchars($error); ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <form method="POST" action="/listing/<?php echo htmlspecialchars($listing->id); ?>">
          <!-- Hidden input for PUT method override (since HTML forms only support GET/POST) -->
          <input type="hidden" name="_method" value="PUT">
          
          <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
            Job Info
          </h2>
          <div class="mb-4">
            <input
              type="text"
              name="title"
              placeholder="Job Title"
              value="<?php echo htmlspecialchars($listing->title); ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
              required
            />
          </div>
          <div class="mb-4">
            <textarea
              name="description"
              placeholder="Job Description"
              class="w-full px-4 py-2 border rounded focus:outline-none"
              required
            ><?php echo htmlspecialchars($listing->description); ?></textarea>
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="salary"
              placeholder="Annual Salary"
              value="<?php echo htmlspecialchars($listing->salary); ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
              required
            />
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="requirements"
              placeholder="Requirements"
              value="<?php echo htmlspecialchars($listing->requirements ?? ''); ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="benefits"
              placeholder="Benefits"
              value="<?php echo htmlspecialchars($listing->benefits ?? ''); ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="tags"
              placeholder="Tags (comma separated)"
              value="<?php echo htmlspecialchars($listing->tags ?? ''); ?>"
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
              value="<?php echo htmlspecialchars($listing->company); ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
              required
            />
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="address"
              placeholder="Address"
              value="<?php echo htmlspecialchars($listing->address ?? ''); ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="city"
              placeholder="City"
              value="<?php echo htmlspecialchars($listing->city); ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
              required
            />
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="state"
              placeholder="State"
              value="<?php echo htmlspecialchars($listing->state ?? ''); ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <select
              name="location_type"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            >
              <option value="Local" <?php echo ($listing->location_type === 'Local') ? 'selected' : ''; ?>>Local</option>
              <option value="Remote" <?php echo ($listing->location_type === 'Remote') ? 'selected' : ''; ?>>Remote</option>
              <option value="Hybrid" <?php echo ($listing->location_type === 'Hybrid') ? 'selected' : ''; ?>>Hybrid</option>
            </select>
          </div>
          <div class="mb-4">
            <input
              type="text"
              name="phone"
              placeholder="Phone"
              value="<?php echo htmlspecialchars($listing->phone ?? ''); ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input
              type="email"
              name="email"
              placeholder="Email Address For Applications"
              value="<?php echo htmlspecialchars($listing->email); ?>"
              class="w-full px-4 py-2 border rounded focus:outline-none"
              required
            />
          </div>
          <button
            type="submit"
            class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 my-3 rounded focus:outline-none"
          >
            Update
          </button>
          <a
            href="/listing/<?php echo htmlspecialchars($listing->id); ?>"
            class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none"
          >
            Cancel
          </a>
        </form>
      </div>
    </section>

<?php loadPartial('footer'); ?>
