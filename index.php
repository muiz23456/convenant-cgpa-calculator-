<?php
// Covenant University Student CGPA Calculator - academic project demonstration.
// The grading bands below are configurable sample values. Confirm the current
// official grading policy with Covenant University's handbook before submission.
function getGrade(float $score): array {
    if ($score >= 70) return ["A", 5];
    if ($score >= 60) return ["B", 4];
    if ($score >= 50) return ["C", 3];
    if ($score >= 45) return ["D", 2];
    if ($score >= 40) return ["E", 1];
    return ["F", 0];
}

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$studentName = "";
$matricNumber = "";
$level = "";
$session = "";
$semester = "First Semester";
$rows = [];
$results = [];
$totalUnits = 0;
$totalQualityPoints = 0;
$cgpa = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentName = trim($_POST["student_name"] ?? "");
    $matricNumber = trim($_POST["matric_number"] ?? "");
    $level = trim($_POST["level"] ?? "");
    $session = trim($_POST["session"] ?? "");
    $semester = trim($_POST["semester"] ?? "First Semester");

    $names = $_POST["course_name"] ?? [];
    $units = $_POST["credit_unit"] ?? [];
    $scores = $_POST["score"] ?? [];

    if ($studentName === "" || $matricNumber === "") {
        $error = "Please provide the student's full name and matriculation number.";
    } elseif (!is_array($names) || !is_array($units) || !is_array($scores) ||
              count($names) < 1 || count($names) !== count($units) || count($names) !== count($scores)) {
        $error = "Please enter at least one complete course.";
    } else {
        foreach ($names as $i => $courseName) {
            $courseName = trim((string)$courseName);
            $unit = filter_var($units[$i], FILTER_VALIDATE_INT);
            $score = filter_var($scores[$i], FILTER_VALIDATE_FLOAT);

            if ($courseName === "" || $unit === false || $unit < 1 || $unit > 6 ||
                $score === false || $score < 0 || $score > 100) {
                $error = "Please check every course: enter a course name, credit unit from 1–6, and score from 0–100.";
                break;
            }

            [$grade, $point] = getGrade((float)$score);
            $quality = $unit * $point;
            $rows[] = [
                "name" => $courseName,
                "unit" => $unit,
                "score" => (float)$score,
                "grade" => $grade,
                "point" => $point,
                "quality" => $quality
            ];
            $totalUnits += $unit;
            $totalQualityPoints += $quality;
        }

        if ($error === "" && $totalUnits > 0) {
            $cgpa = $totalQualityPoints / $totalUnits;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d3a">
    <title>Covenant University | CGPA Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<header class="topbar">
    <div class="container py-3 d-flex align-items-center justify-content-between gap-3">
        <a class="brand d-flex align-items-center gap-3 text-decoration-none" href="index.php">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 48 48" role="img">
                    <path d="M24 3 42 10v13c0 11-7.5 18-18 22C13.5 41 6 34 6 23V10L24 3Z" fill="none" stroke="currentColor" stroke-width="2.2"/>
                    <path d="M13 17c4-2 8-1 11 2 3-3 7-4 11-2v14c-4-2-8-1-11 2-3-3-7-4-11-2V17Z" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M24 19v14" stroke="currentColor" stroke-width="2"/>
                </svg>
            </span>
            <span>
                <span class="brand-name d-block">COVENANT UNIVERSITY</span>
                <span class="brand-sub d-block">STUDENT ACADEMIC PORTAL</span>
            </span>
        </a>
        <span class="portal-tag d-none d-sm-inline-flex">ACADEMIC TOOL</span>
    </div>
</header>

<section class="hero">
    <div class="container hero-inner">
        <div class="hero-copy">
            <div class="eyebrow"><span></span> STUDENT PERFORMANCE • 5.00 SCALE</div>
            <h1>Know your progress.<br><em>Own your excellence.</em></h1>
            <p>Calculate your grade points and semester GPA with a clear breakdown of every course.</p>
        </div>
        <div class="hero-art d-none d-md-flex" aria-hidden="true">
            <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
            <div class="art-card">
                <div class="art-cap">YOUR ACADEMIC SNAPSHOT</div>
                <div class="art-number">5.00</div>
                <div class="art-line"></div>
                <div class="art-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                <div class="art-foot">CONSISTENCY • DISCIPLINE • EXCELLENCE</div>
            </div>
            <div class="spark spark-a">✦</div><div class="spark spark-b">✧</div>
        </div>
    </div>
</section>

<main class="container content-wrap">
    <div class="page-intro d-flex flex-wrap justify-content-between align-items-end gap-2">
        <div>
            <div class="section-kicker">ACADEMIC RECORD</div>
            <h2>CGPA Calculator</h2>
            <p class="text-muted mb-0">Complete your details, then add the courses for this calculation.</p>
        </div>
        <div class="scale-chip"><span class="scale-dot"></span> Maximum grade point <strong>5.00</strong></div>
    </div>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger mt-4" role="alert"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" action="" id="cgpaForm">
        <section class="panel student-panel">
            <div class="panel-heading">
                <div class="step-number">01</div>
                <div><h3>Student information</h3><p>Enter the details exactly as they appear on your student record.</p></div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="student_name">Full name <span class="required">*</span></label>
                    <input class="form-control" id="student_name" name="student_name" value="<?= h($studentName) ?>" placeholder="e.g. John A. Doe" autocomplete="name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="matric_number">Matriculation number <span class="required">*</span></label>
                    <input class="form-control" id="matric_number" name="matric_number" value="<?= h($matricNumber) ?>" placeholder="Enter your matric number" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="level">Current level</label>
                    <select class="form-select" id="level" name="level">
                        <option value="">Select level</option>
                        <?php foreach (["100 Level","200 Level","300 Level","400 Level","500 Level","600 Level"] as $option): ?>
                            <option value="<?= h($option) ?>" <?= $level === $option ? "selected" : "" ?>><?= h($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="session">Academic session</label>
                    <input class="form-control" id="session" name="session" value="<?= h($session) ?>" placeholder="e.g. 2025/2026">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="semester">Semester</label>
                    <select class="form-select" id="semester" name="semester">
                        <option <?= $semester === "First Semester" ? "selected" : "" ?>>First Semester</option>
                        <option <?= $semester === "Second Semester" ? "selected" : "" ?>>Second Semester</option>
                    </select>
                </div>
            </div>
        </section>

        <section class="panel courses-panel">
            <div class="panel-heading courses-heading">
                <div class="step-number">02</div>
                <div><h3>Course details</h3><p>Enter the course code, credit unit and score obtained.</p></div>
                <div class="course-count ms-auto"><span id="courseCount">4</span> COURSES</div>
            </div>
            <div class="table-responsive course-table-wrap">
                <table class="table course-table mb-0" id="courseTable">
                    <thead><tr><th>COURSE CODE / TITLE</th><th>CREDIT UNIT</th><th>SCORE (%)</th><th></th></tr></thead>
                    <tbody>
                    <?php
                    $oldNames = $_POST["course_name"] ?? [];
                    $oldUnits = $_POST["credit_unit"] ?? [];
                    $oldScores = $_POST["score"] ?? [];
                    $rowCount = max(4, count($oldNames));
                    for ($i = 0; $i < $rowCount; $i++):
                    ?>
                        <tr>
                            <td><input class="form-control" name="course_name[]" value="<?= h($oldNames[$i] ?? "") ?>" placeholder="e.g. CSC 301" required></td>
                            <td><input class="form-control compact-input" type="number" name="credit_unit[]" min="1" max="6" step="1" value="<?= h($oldUnits[$i] ?? "") ?>" placeholder="3" required></td>
                            <td><input class="form-control compact-input" type="number" name="score[]" min="0" max="100" step="0.01" value="<?= h($oldScores[$i] ?? "") ?>" placeholder="85" required></td>
                            <td><button class="remove-row" type="button" aria-label="Remove course" title="Remove course">×</button></td>
                        </tr>
                    <?php endfor; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-actions">
                <button type="button" class="btn-add" id="addRow"><span>＋</span> Add another course</button>
                <span class="helper-text">Credit units: 1–6 &nbsp;·&nbsp; Score: 0–100</span>
            </div>
        </section>

        <div class="form-footer d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <p class="privacy-note mb-0"><span>ⓘ</span> Your entries are used only to calculate the result on this page.</p>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn-reset">Reset form</a>
                <button type="submit" class="btn-calculate">Calculate my GPA <span>→</span></button>
            </div>
        </div>
    </form>

    <?php if ($cgpa !== null && $error === ""): ?>
    <section class="result-section" id="result">
        <div class="result-topline">
            <div><div class="section-kicker">YOUR RESULT</div><h2>Academic performance summary</h2></div>
            <span class="result-status">CALCULATION COMPLETE</span>
        </div>
        <div class="result-card">
            <div class="result-student">
                <div class="avatar"><?= h(strtoupper(substr($studentName, 0, 1))) ?></div>
                <div><strong><?= h($studentName) ?></strong><span><?= h($matricNumber) ?><?= $level !== "" ? " · " . h($level) : "" ?></span></div>
                <div class="result-session ms-auto"><?= h($session ?: "Academic session not specified") ?><small><?= h($semester) ?></small></div>
            </div>
            <div class="result-metrics">
                <div class="cgpa-display"><span>GPA</span><strong><?= number_format($cgpa, 2) ?></strong><small>OUT OF 5.00</small></div>
                <div class="metric"><span>TOTAL CREDIT UNITS</span><strong><?= $totalUnits ?></strong></div>
                <div class="metric"><span>QUALITY POINTS</span><strong><?= $totalQualityPoints ?></strong></div>
                <div class="metric"><span>COURSES TAKEN</span><strong><?= count($rows) ?></strong></div>
            </div>
            <div class="result-table-wrap table-responsive">
                <table class="table result-table mb-0">
                    <thead><tr><th>COURSE</th><th>UNIT</th><th>SCORE</th><th>GRADE</th><th>GRADE POINT</th><th>QUALITY POINT</th></tr></thead>
                    <tbody>
                    <?php foreach ($rows as $course): ?>
                        <tr>
                            <td><?= h($course["name"]) ?></td>
                            <td><?= $course["unit"] ?></td>
                            <td><?= number_format($course["score"], 2) ?></td>
                            <td><span class="grade-pill"><?= h($course["grade"]) ?></span></td>
                            <td><?= $course["point"] ?></td>
                            <td><strong><?= $course["quality"] ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot><tr><th colspan="4">TOTAL</th><th><?= $totalQualityPoints ?></th><th><?= $totalUnits ?> units</th></tr></tfoot>
                </table>
            </div>
            <div class="formula-note">GPA = Total Quality Points ÷ Total Credit Units = <?= $totalQualityPoints ?> ÷ <?= $totalUnits ?>.</div>
        </div>
        <button class="print-button" type="button" onclick="window.print()">Print result / Save as PDF</button>
    </section>
    <?php endif; ?>

    <section class="grading-note">
        <div class="grading-icon">A+</div>
        <div>
            <strong>Grading reference used in this demonstration</strong>
            <p>A: 70–100 = 5 &nbsp; B: 60–69 = 4 &nbsp; C: 50–59 = 3 &nbsp; D: 45–49 = 2 &nbsp; E: 40–44 = 1 &nbsp; F: below 40 = 0</p>
            <small>This is a sample 5.00 scale for the project. Confirm Covenant University's current official grade boundaries, course-unit rules and GPA/CGPA calculation method with the University handbook or Registry before academic use.</small>
        </div>
    </section>
    <footer class="footer">
        <span> COVENANT UNIVERSITY · STUDENT CGPA CALCULATOR</span>
        <span>Academic project demonstration · Not an official University portal</span>
    </footer>
</main>

<script>
const tbody = document.querySelector("#courseTable tbody");
const count = document.getElementById("courseCount");
function updateCount() { count.textContent = tbody.querySelectorAll("tr").length; }
document.getElementById("addRow").addEventListener("click", () => {
    const row = document.createElement("tr");
    row.innerHTML = `
        <td><input class="form-control" name="course_name[]" placeholder="e.g. CSC 301" required></td>
        <td><input class="form-control compact-input" type="number" name="credit_unit[]" min="1" max="6" step="1" placeholder="3" required></td>
        <td><input class="form-control compact-input" type="number" name="score[]" min="0" max="100" step="0.01" placeholder="85" required></td>
        <td><button class="remove-row" type="button" aria-label="Remove course" title="Remove course">×</button></td>`;
    tbody.appendChild(row);
    updateCount();
    row.querySelector("input").focus();
});
document.addEventListener("click", event => {
    if (event.target.classList.contains("remove-row")) {
        if (tbody.querySelectorAll("tr").length > 1) {
            event.target.closest("tr").remove();
            updateCount();
        }
    }
});
updateCount();
</script>
</body>
</html>
