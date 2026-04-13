<?php
error_reporting(0);
include('includes/config.php');

$studentCount = 0;
$classCount = 0;
$subjectCount = 0;
$resultCount = 0;
$latestNotice = null;
$noticeItems = array();

try {
    $studentStmt = $dbh->prepare("SELECT COUNT(*) FROM tblstudents");
    $studentStmt->execute();
    $studentCount = (int) $studentStmt->fetchColumn();

    $classStmt = $dbh->prepare("SELECT COUNT(*) FROM tblclasses");
    $classStmt->execute();
    $classCount = (int) $classStmt->fetchColumn();

    $subjectStmt = $dbh->prepare("SELECT COUNT(*) FROM tblsubjects");
    $subjectStmt->execute();
    $subjectCount = (int) $subjectStmt->fetchColumn();

    $resultStmt = $dbh->prepare("SELECT COUNT(DISTINCT StudentId) FROM tblresult");
    $resultStmt->execute();
    $resultCount = (int) $resultStmt->fetchColumn();

    $noticeStmt = $dbh->prepare("SELECT id, noticeTitle, noticeDetails, postingDate FROM tblnotice ORDER BY postingDate DESC LIMIT 5");
    $noticeStmt->execute();
    $noticeItems = $noticeStmt->fetchAll(PDO::FETCH_OBJ);

    if (!empty($noticeItems)) {
        $latestNotice = $noticeItems[0];
    }
} catch (Exception $e) {
    $studentCount = 0;
    $classCount = 0;
    $subjectCount = 0;
    $resultCount = 0;
    $latestNotice = null;
    $noticeItems = array();
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Student Result Management System landing page" />
        <meta name="author" content="" />
        <title>Student Result Management System</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="index.php">SRMS | Student Result Management</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" aria-current="page" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="find-result.php">Check Result</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin-login.php">Admin</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <header class="bg-image-full" style="background-image: url('images/background-image.jpg')">
            <div class="hero-shell container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <div class="hero-copy">
                            <span class="hero-kicker">Academic performance, simplified</span>
                            <div class="hero-actions">
                                <a class="btn btn-primary btn-lg" href="find-result.php">Check Student Result</a>
                                <a class="btn btn-outline-light btn-lg" href="admin-login.php">Admin Dashboard</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="hero-highlight">
                            <p class="hero-highlight-label">Latest Notice</p>
                            <?php if ($latestNotice) { ?>
                            <h2><?php echo htmlentities($latestNotice->noticeTitle); ?></h2>
                            <p><?php echo htmlentities(substr(strip_tags($latestNotice->noticeDetails), 0, 180)); ?><?php echo strlen(strip_tags($latestNotice->noticeDetails)) > 180 ? '...' : ''; ?></p>
                            <div class="hero-highlight-meta">
                                <span><?php echo date('d M Y', strtotime($latestNotice->postingDate)); ?></span>
                                <a href="notice-details.php?nid=<?php echo htmlentities($latestNotice->id); ?>">Read details</a>
                            </div>
                            <?php } else { ?>
                            <h2>Notices will appear here</h2>
                            <p>The homepage automatically highlights the most recent notice so students can immediately see new updates.</p>
                            <div class="hero-highlight-meta">
                                <span>Awaiting updates</span>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="landing-main">
            <section class="landing-section stats-section">
                <div class="container">
                    <div class="row g-4">
                        <div class="col-md-6 col-xl-3">
                            <div class="metric-card">
                                <span class="metric-label">Registered Students</span>
                                <strong class="metric-value" data-counter="<?php echo $studentCount; ?>"><?php echo $studentCount; ?></strong>
                                <p>Student records currently managed in the system.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="metric-card">
                                <span class="metric-label">Classes</span>
                                <strong class="metric-value" data-counter="<?php echo $classCount; ?>"><?php echo $classCount; ?></strong>
                                <p>Academic class and section combinations available.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="metric-card">
                                <span class="metric-label">Subjects</span>
                                <strong class="metric-value" data-counter="<?php echo $subjectCount; ?>"><?php echo $subjectCount; ?></strong>
                                <p>Subjects configured for academic result publishing.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="metric-card">
                                <span class="metric-label">Results Published</span>
                                <strong class="metric-value" data-counter="<?php echo $resultCount; ?>"><?php echo $resultCount; ?></strong>
                                <p>Students with at least one declared result entry.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="landing-section">
                <div class="container">
                    <div class="section-heading">
                        <span class="section-kicker">Platform overview</span>
                        <h2>Designed for quick access and organized academic communication</h2>
                        <p>Students can check results quickly, while administrators manage classes, subjects, notices, and result publication from the same system.</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="feature-card">
                                <h3>Fast Result Search</h3>
                                <p>Students can find their result with roll number and class in a simple, direct flow.</p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="feature-card">
                                <h3>Live Notice Board</h3>
                                <p>Recent notices surface on the homepage automatically so new academic announcements stay visible.</p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="feature-card">
                                <h3>Admin Control</h3>
                                <p>Manage students, subjects, classes, and published results through one central admin experience.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="landing-section notice-section">
                <div class="container">
                    <div class="row g-4 align-items-start">
                        <div class="col-lg-4">
                            <div class="section-heading section-heading-left">
                                <span class="section-kicker">Latest updates</span>
                                <h2>Recent notices from the institution</h2>
                                <p>The notice board below is loaded directly from the database and updates as soon as new notices are published.</p>
                                <a class="btn btn-primary" href="find-result.php">Go to Result Search</a>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="notice-board">
                                <?php if (!empty($noticeItems)) { ?>
                                    <?php foreach ($noticeItems as $notice) { ?>
                                    <article class="notice-item">
                                        <div class="notice-date"><?php echo date('d M Y', strtotime($notice->postingDate)); ?></div>
                                        <div class="notice-content">
                                            <h3><?php echo htmlentities($notice->noticeTitle); ?></h3>
                                            <p><?php echo htmlentities(substr(strip_tags($notice->noticeDetails), 0, 170)); ?><?php echo strlen(strip_tags($notice->noticeDetails)) > 170 ? '...' : ''; ?></p>
                                            <a href="notice-details.php?nid=<?php echo htmlentities($notice->id); ?>" target="_blank" rel="noopener noreferrer">Open notice</a>
                                        </div>
                                    </article>
                                    <?php } ?>
                                <?php } else { ?>
                                    <div class="notice-empty">
                                        <h3>No notices available</h3>
                                        <p>When administrators publish a notice, it will appear here automatically.</p>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="py-5 bg-dark">
            <div class="container">
                <p class="m-0 text-center text-white">Student Result Management System | <?php echo date('Y'); ?></p>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>
