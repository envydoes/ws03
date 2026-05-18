<?php 
    loadPartial('head');
    loadPartial('navbar');
    loadPartial('flashMessages');
    loadPartial('showcase'); 
    loadPartial('topbanner');
?>

<section style="background:#F0EEEA; padding: 32px 16px 48px;">
  <div style="max-width:1200px; margin:0 auto;">

    <!-- Section Header -->
    <div style="text-align:center; margin-bottom:40px;">
      <h2 style="font-size:28px; font-weight:800; color:black; font-family:'Poppins',sans-serif;">Recent Jobs</h2>
    </div>

    <!-- Job Cards Grid (3 columns) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom:30px;">
      <?php if (!empty($listings)): ?>
        <?php foreach ($listings as $listing): ?>

          <div style="
            background: #ffffff;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow: hidden;
            font-family: 'Poppins', 'Helvetica Neue', Arial, sans-serif;
            display: flex;
            flex-direction: column;
          ">
          <!-- Title + Description -->
          <div style="padding: 18px 18px 14px;">
            <h3 style="font-size:16px; font-weight:700; color:#111111 !important; margin-bottom:8px; font-family:'Poppins',sans-serif;">
              <?php echo htmlspecialchars($listing->title); ?>
            </h3>
            <p style="font-size:14px; color:#555555; line-height:1.6; margin:0;">
              <?php echo htmlspecialchars(substr($listing->description, 0, 120)); ?>
            </p>
          </div>

          <!-- Meta box -->
          <div style="
            margin: 0 18px 14px;
            background: #f5f5f5;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 14px;
            color: #333333;
            line-height: 2;
            flex-grow: 1;
          ">
            <div>
              <strong style="color:#111111;">Salary:</strong>
              <?php echo formatSalary($listing->salary ?? 'N/A'); ?>
            </div>
            <div>
              <strong style="color:#111111;">Location:</strong>
              <?php echo htmlspecialchars($listing->city ?? 'N/A'); ?><?php echo $listing->state ? ',' . htmlspecialchars($listing->state) : ''; ?>
              <span style="
                display:inline-block;
                background:#F2C3B9;
                color:#555;
                font-size:11px;
                font-weight:700;
                padding:2px 10px;
                border-radius:999px;
                margin-left:6px;
                vertical-align:middle;
              "><?php echo htmlspecialchars($listing->location_type ?? 'Local'); ?></span>
            </div>
            <div>
              <strong style="color:#111111;">Tags:</strong>
              <?php echo htmlspecialchars($listing->tags ?? 'development, coding, java, python'); ?>
            </div>
          </div>

          <!-- Details button -->
          <a href="/listing/<?php echo htmlspecialchars($listing->id); ?>" style="
            display: block;
            text-align: center;
            padding: 12px;
            background: #d6f0f0;
            color: #000000;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            border-top: 1px solid #e0e0e0;
            font-family: 'Poppins', sans-serif;
          " onmouseover="this.style.background='#b8e4e4'" onmouseout="this.style.background='#d6f0f0'">
            Details
          </a>

        </div>

      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Show All Jobs -->
    <div style="text-align:center; margin-top:30px;">
      <a href="/listings" style="
        font-size:15px;
        font-weight:600;
        color:#97B3AE;
        text-decoration:none;
        font-family:'Poppins',sans-serif;
      ">
        <i class="fa fa-arrow-right" style="margin-right:6px;"></i>Show All Jobs
      </a>
    </div>

  </div>
</section>
<?php loadPartial('bottombanner'); ?>
<?php loadPartial('footer'); ?>