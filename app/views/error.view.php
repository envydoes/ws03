<?php 
    loadPartial('head');
    loadPartial('navbar');
    loadPartial('topbanner'); 
?>
    <section>
      <div class="container mx-auto p-4 mt-4">
         <div class="text-center text-3xl mb-4 font-bold border border-blue-300 p-3">
             <?php echo htmlspecialchars($status); ?> Error
         </div>
         <p class="text-center text-2xl mb-4">
            <?php echo htmlspecialchars($message); ?>
         </p>
         <div class="text-center mt-6">
            <a href="/" class="text-indigo-500 hover:text-indigo-600 underline block mb-2">Go back to home</a>
            <a href="/listings" class="text-indigo-500 hover:text-indigo-600 underline block">Go back to listings</a>
         </div>
      </div>
    </section>

<?php loadPartial('footer'); ?>
