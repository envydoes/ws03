<?php 
    loadPartial('head');
    loadPartial('navbar');
    loadPartial('flashMessages');
?>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.jb-page {
    background: #F0EEEA;
    min-height: 100vh;
    font-family: 'Poppins', 'Helvetica Neue', Arial, sans-serif;
    padding-bottom: 60px;
}

/* ── Teal hero banner ── */
.jb-hero {
    background: #97B3AE;
    padding: 28px 20px 30px;
    text-align: center;
    margin-bottom: 20px;
}
.jb-hero h2 {
    font-size: 22px;
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 6px;
}
.jb-hero p {
    font-size: 14px;
    color: rgba(255,255,255,0.85);
}

/* ── Wrapper ── */
.jb-wrap {
    max-width: 680px;
    margin: 0 auto;
    padding: 0 14px;
}

/* ── White cards ── */
.jb-card,
.jb-details-card,
.jb-apply-card {
    background: #ffffff;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
    margin-bottom: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    overflow: hidden;
}
.jb-card { padding: 18px 18px 20px; }
.jb-apply-card { padding: 18px; }

/* ── Top row: back + Edit/Delete ── */
.jb-card-toprow {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}
.jb-back {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #009494;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: opacity .15s;
}
.jb-back:hover { opacity: .7; }
.jb-actions { display: flex; gap: 8px; }

.jb-btn-edit {
    background: #009494;
    color: #fff !important;
    border: none;
    border-radius: 8px;
    padding: 8px 20px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: background .15s;
}
.jb-btn-edit:hover { background: #007a7a; }

.jb-btn-delete {
    background: #ef4444;
    color: #fff !important;
    border: none;
    border-radius: 8px;
    padding: 8px 20px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: background .15s;
}
.jb-btn-delete:hover { background: #dc2626; }

/* ── Title & description ── */
.jb-title {
    font-size: 20px;
    font-weight: 800;
    color: #111111;
    margin-bottom: 8px;
}
.jb-desc {
    font-size: 14px;
    color: #444;
    line-height: 1.65;
    margin-bottom: 16px;
}

/* ── Meta box (salary / location / tags) ── */
.jb-meta-box {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 14px 16px;
    font-size: 14px;
    color: #333;
    line-height: 2.1;
    background: #f9f9f9;
}
.jb-meta-box strong { color: #111111; font-weight: 700; }

/* Orange badge (Local) */
.jb-badge {
    display: inline-block;
    background: #F2C3B9;
    color: #555;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 12px;
    border-radius: 999px;
    margin-left: 7px;
    vertical-align: middle;
}

/* ── Job Details card ── */
.jb-details-header {
    padding: 16px 18px 14px;
    font-size: 17px;
    font-weight: 800;
    color: #111111;
    border-bottom: 1px solid #ebebf0;
}
.jb-details-section {
    padding: 14px 18px;
    border-bottom: 1px solid #ebebf0;
}
.jb-details-section:last-child { border-bottom: none; }

/* Teal section headings */
.jb-details-section h3 {
    font-size: 14px;
    font-weight: 700;
    color: #97B3AE;
    margin-bottom: 7px;
}
.jb-details-section p {
    font-size: 14px;
    color: #444;
    line-height: 1.65;
}

/* ── Apply area ── */
.jb-apply-hint {
    font-size: 13.5px;
    color: #555;
    margin-bottom: 14px;
    line-height: 1.5;
}
.jb-contact-info {
    font-size: 14px;
    color: #444;
    line-height: 2;
    margin-bottom: 16px;
}
.jb-contact-info strong { color: #111111; }
.jb-contact-info a { color: #97B3AE; text-decoration: none; }
.jb-contact-info a:hover { text-decoration: underline; }

/* Apply Now — light teal */
.jb-btn-apply {
    display: block;
    width: 100%;
    background: #d6f0f0;
    color: #97B3AE;
    border: none;
    border-radius: 8px;
    padding: 14px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    text-align: center;
    transition: background .15s;
}
.jb-btn-apply:hover { background: #b8e4e4; }

/* ── "Looking to hire?" banner ── */
.jb-hire-banner {
    background: #97B3AE;
    border-radius: 8px;
    padding: 22px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 30px;
}
.jb-hire-text h4 {
    font-size: 16px;
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 4px;
}
.jb-hire-text p {
    font-size: 13px;
    color: rgba(255,255,255,0.85);
    line-height: 1.4;
}

/* Post a Job — orange accent */
.jb-btn-post {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #F2C3B9;
    color: #fff !important;
    border: none;
    border-radius: 8px;
    padding: 11px 18px;
    font-size: 13px;
    font-weight: 800;
    white-space: nowrap;
    cursor: pointer;
    text-decoration: none;
    flex-shrink: 0;
    transition: background .15s;
}
.jb-btn-post:hover { background: #e8a88f; }

/* ── Footer ── */
.jb-footer {
    background: #97B3AE;
    text-align: center;
    padding: 22px 16px;
    font-size: 13px;
    color: #ffffff;
}
</style>

<div class="jb-page">

    <!-- Teal hero banner -->
    <div class="jb-hero">
        <h2>Unlock Your Career Potential</h2>
        <p>Discover the perfect job opportunity for you.</p>
    </div>

    <div class="jb-wrap">

        <!-- ── JOB CARD ── -->
        <div class="jb-card">
            <div style="padding: 18px 18px 14px;">
                <h3 class="jb-title"><?php echo htmlspecialchars($listing->title); ?></h3>
                <p class="jb-desc"><?php echo htmlspecialchars($listing->description); ?></p>
            </div>
            <div style="margin: 0 18px 14px;">
                <div class="jb-meta-box">
                    <div><strong>Salary:</strong> <?php echo formatSalary($listing->salary ?? 'N/A'); ?></div>
                    <div>
                        <strong>Location:</strong>
                        <?php echo htmlspecialchars($listing->city ?? 'N/A'); ?><?php echo $listing->state ? ',' . htmlspecialchars($listing->state) : ''; ?>
                        <span class="jb-badge"><?php echo htmlspecialchars($listing->location_type ?? 'Local'); ?></span>
                    </div>
                    <div><strong>Tags:</strong> <?php echo htmlspecialchars($listing->tags ?? 'development, coding, java, python'); ?></div>
                </div>
            </div>
        </div>

        <!-- ── JOB DETAILS ── -->
        <div class="jb-details-card">
            <div class="jb-details-header">Job Details</div>
            <div class="jb-details-section">
                <h3>Requirements</h3>
                <p><?php echo htmlspecialchars($listing->requirements ?? 'No requirements specified.'); ?></p>
            </div>
            <div class="jb-details-section">
                <h3>Benefits</h3>
                <p><?php echo htmlspecialchars($listing->benefits ?? 'No benefits specified.'); ?></p>
            </div>
        </div>

        <!-- ── APPLY ── -->
        <div class="jb-apply-card">
            <div class="jb-details-header">Contact & Apply</div>
            <div style="padding: 14px 18px;">
                <?php if (!empty($listing->contact_email)): ?>
                <p class="jb-contact-info">
                    <strong>Email:</strong><br />
                    <a href="mailto:<?php echo htmlspecialchars($listing->contact_email); ?>">
                        <?php echo htmlspecialchars($listing->contact_email); ?>
                    </a>
                </p>
                <?php endif; ?>
                <?php if (!empty($listing->contact_phone)): ?>
                <p class="jb-contact-info">
                    <strong>Phone:</strong><br />
                    <?php echo htmlspecialchars($listing->contact_phone); ?>
                </p>
                <?php endif; ?>
                <p class="jb-apply-hint">Ready to apply? Send your resume and a brief cover letter to the email above.</p>
            </div>
        </div>

        <!-- ── Looking to hire? ── -->
        <div class="jb-hire-banner">
            <div class="jb-hire-text">
                <h4>Looking to hire?</h4>
                <p>Post your job listing now and find the perfect candidate.</p>
            </div>
            <a href="/listings/create" class="jb-btn-post">
                <i class="fa-solid fa-pen"></i> Post a Job
            </a>
        </div>

    </div>

    <div class="jb-footer">© 2026 Prosple. All rights reserved.</div>

</div>

<?php loadPartial('footer'); ?>