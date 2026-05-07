<?php
$pageTitle = "Dashboard";
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$userId = $_SESSION['user_id'];
$user = getUserById($userId);
$userStats = getUserStats($userId);
$recentActivities = getRecentActivities($userId, 5);
$recentApplications = getUserAppliedJobs($userId, 5);
$recentReports = getUserReports($userId, 5);
?>
<?php include 'includes/header.php'; ?>

<div style="max-width:1200px; margin:0 auto; padding:20px; font-family:'Inter', sans-serif;">

    <!-- Welcome -->
    <div style="margin-bottom:30px;">
        <h1 style="color:#333;">Welcome back, <?php echo htmlspecialchars($user['first_name']); ?>! 👋</h1>
        <p style="color:#666;">Here's what's happening with your account today.</p>
    </div>

    <!-- Stats -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px,1fr)); gap:20px; margin-bottom:30px;">

        <div style="background:linear-gradient(135deg,#667eea,#764ba2); color:#fff; padding:20px; border-radius:10px; display:flex; gap:15px; align-items:center;">
            <i class="fas fa-briefcase" style="font-size:30px;"></i>
            <div>
                <h3><?php echo $userStats['total_applications']; ?></h3>
                <p>Jobs Applied</p>
            </div>
        </div>

        <div style="background:linear-gradient(135deg,#667eea,#764ba2); color:#fff; padding:20px; border-radius:10px; display:flex; gap:15px; align-items:center;">
            <i class="fas fa-flag" style="font-size:30px;"></i>
            <div>
                <h3><?php echo $userStats['total_reports']; ?></h3>
                <p>Reports Filed</p>
            </div>
        </div>

        <div style="background:linear-gradient(135deg,#667eea,#764ba2); color:#fff; padding:20px; border-radius:10px; display:flex; gap:15px; align-items:center;">
            <i class="fas fa-calendar-check" style="font-size:30px;"></i>
            <div>
                <h3><?php echo $userStats['member_days']; ?></h3>
                <p>Member Days</p>
            </div>
        </div>

    </div>

    <!-- Cards Grid -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(350px,1fr)); gap:25px;">

        <!-- Profile -->
        <div style="background:#fff; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
            <div style="padding:15px; border-bottom:1px solid #eee; display:flex; justify-content:space-between;">
                <h3><i class="fas fa-user-circle"></i> Profile</h3>
                <a href="pages/profile.php" style="color:#4a90e2; text-decoration:none;">Edit</a>
            </div>
            <div style="padding:15px;">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['first_name'].' '.$user['last_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></p>
                <p><strong>Account:</strong> <span style="background:#4a90e2; color:#fff; padding:3px 10px; border-radius:20px;"><?php echo ucfirst($user['user_type']); ?></span></p>
            </div>
        </div>

        <!-- Applications -->
        <div style="background:#fff; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
            <div style="padding:15px; border-bottom:1px solid #eee; display:flex; justify-content:space-between;">
                <h3><i class="fas fa-briefcase"></i> Applications</h3>
                <a href="pages/jobs.php" style="color:#4a90e2;">Browse</a>
            </div>
            <div style="padding:15px;">
                <?php if (empty($recentApplications)): ?>
                    <p>No applications yet.</p>
                <?php else: ?>
                    <?php foreach ($recentApplications as $job): ?>
                        <div style="padding:10px; background:#f8f9fa; margin-bottom:10px; border-radius:8px;">
                            <h4><?php echo htmlspecialchars($job['title']); ?></h4>
                            <p style="color:#4a90e2;"><?php echo htmlspecialchars($job['company']); ?></p>
                            <span style="font-size:12px; padding:3px 8px; background:#eee; border-radius:10px;">
                                <?php echo ucfirst($job['status']); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Reports -->
        <div style="background:#fff; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
            <div style="padding:15px; border-bottom:1px solid #eee; display:flex; justify-content:space-between;">
                <h3><i class="fas fa-flag"></i> Reports</h3>
                <a href="pages/report.php" style="color:#4a90e2;">New</a>
            </div>
            <div style="padding:15px;">
                <?php if (empty($recentReports)): ?>
                    <p>No reports filed.</p>
                <?php else: ?>
                    <?php foreach ($recentReports as $report): ?>
                        <div style="padding:10px; background:#f8f9fa; margin-bottom:10px; border-radius:8px;">
                            <h4><?php echo htmlspecialchars($report['violation_type']); ?></h4>
                            <p style="font-size:12px; color:#777;"><?php echo date('M j, Y', strtotime($report['created_at'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Activity -->
        <div style="background:#fff; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
            <div style="padding:15px; border-bottom:1px solid #eee;">
                <h3><i class="fas fa-history"></i> Activity</h3>
            </div>
            <div style="padding:15px;">
                <?php if (empty($recentActivities)): ?>
                    <p>No activity.</p>
                <?php else: ?>
                    <?php foreach ($recentActivities as $activity): ?>
                        <div style="margin-bottom:10px; padding:10px; background:#f8f9fa; border-radius:8px;">
                            <p><?php echo htmlspecialchars($activity['description']); ?></p>
                            <small style="color:#777;"><?php echo timeAgo($activity['created_at']); ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div style="margin-top:30px;">
        <h3>Quick Actions</h3>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:15px; margin-top:15px;">
            <a href="pages/jobs.php" style="text-align:center; padding:15px; background:#fff; border-radius:10px; text-decoration:none; color:#333; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                <i class="fas fa-search"></i><br>Find Jobs
            </a>
            <a href="pages/report.php" style="text-align:center; padding:15px; background:#fff; border-radius:10px; text-decoration:none; color:#333; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                <i class="fas fa-flag"></i><br>Report Issue
            </a>
            <a href="pages/stories.php" style="text-align:center; padding:15px; background:#fff; border-radius:10px; text-decoration:none; color:#333; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                <i class="fas fa-newspaper"></i><br>Stories
            </a>
            <a href="pages/rights.php" style="text-align:center; padding:15px; background:#fff; border-radius:10px; text-decoration:none; color:#333; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                <i class="fas fa-gavel"></i><br>Rights
            </a>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>