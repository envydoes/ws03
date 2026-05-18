<?php 
    loadPartial('head');
    loadPartial('navbar');
    loadPartial('topbanner');
    loadPartial('flashMessages');
?>

    <!-- Job Listings -->
    <section>
      <div class="container mx-auto p-4 mt-4">
        <div class="text-center text-3xl mb-4 font-bold border border-gray-300 p-3">
          <?php if (isset($keywords) && !empty($keywords)): ?>
            Search Results for "<?php echo htmlspecialchars($keywords); ?>"
          <?php else: ?>
            All Jobs
          <?php endif; ?>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
          <?php if (!empty($listings)): ?>
            <?php foreach ($listings as $listing): ?>
              <div class="rounded-lg shadow-md bg-white">
                <div class="p-4">
                  <h2 class="text-xl font-semibold"><?php echo htmlspecialchars($listing->title); ?></h2>
                  <p class="text-gray-700 text-lg mt-2">
                    <?php echo htmlspecialchars($listing->description); ?>
                  </p>
                  <ul class="my-4 bg-gray-100 p-4 rounded">
                    <li class="mb-2"><strong>Salary:</strong> <?php echo formatSalary($listing->salary ?? 'N/A'); ?></li>
                    <li class="mb-2">
                      <strong>Location:</strong> <?php echo htmlspecialchars($listing->city ?? 'N/A'); ?>, <?php echo htmlspecialchars($listing->state ?? ''); ?>
                      <span class="text-xs bg-blue-500 text-white rounded-full px-2 py-1 ml-2">
                        <?php echo htmlspecialchars($listing->location_type ?? 'Local'); ?>
                      </span>
                    </li>
                    <li class="mb-2">
                      <strong>Company:</strong> <?php echo htmlspecialchars($listing->company ?? 'N/A'); ?>
                    </li>
                  </ul>
                  <a href="/listing?id=<?php echo htmlspecialchars($listing->id); ?>"
                    class="block w-full text-center px-5 py-2.5 shadow-sm rounded border text-base font-medium text-indigo-700 bg-indigo-100 hover:bg-indigo-200"
                  >
                    Details
                  </a>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

      </section>
    <?php loadPartial('bottombanner'); ?>
     <?php loadPartial('footer'); ?>  
     
 
