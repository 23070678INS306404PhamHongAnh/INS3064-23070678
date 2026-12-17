<?php
// Each student has a name and an indexed list of test scores.
$students = [
    ['name' => 'Nguyen Minh Anh', 'scores' => [82, 90, 77, 88]],
    ['name' => 'Tran Gia Bao',    'scores' => [100, 100, 100, 100]],
    ['name' => 'Le Thanh Ha',     'scores' => [70, 70, 70, 70]],
    ['name' => 'Do Quang Minh',   'scores' => [0, 0, 0, 0]],
    ['name' => 'Bui Thu Trang',   'scores' => [88, 92, 94, 86]],
    ['name' => 'Hoang Linh Chi',  'scores' => [0, 75, 85, 80]],
    ['name' => 'Pham Duc Huy',    'scores' => [78, 82, 79, 81]],
];

function calculateAverage(array $scores): float
{
    $total = 0;
    $count = count($scores);
    for ($i = 0; $i < $count; $i++) {
        $total += $scores[$i];
    }
    return round($total / $count, 1);
}

function assignGrade(float $average): string
{
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}

$results = [];
foreach ($students as $student) {
    $scores = $student['scores'];
    $average = calculateAverage($scores);
    $results[] = $student + [
        'average' => $average,
        'highest' => max($scores),
        'lowest' => min($scores),
        'grade' => assignGrade($average),
    ];
}
// Sort before numbering rows so the highest average appears first.
usort($results, fn($a, $b) => $b['average'] <=> $a['average']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Grade Calculator | INS3064</title>
<style>
* {box-sizing:border-box}
body {background:#f2f5fa;color:#162943;margin:0;font:16px/1.5 system-ui,sans-serif}
main {width:min(1050px,94%);margin:6vh auto}
header {background:#152e50;color:white;padding:28px;border-radius:18px 18px 0 0}
small {color:#93e6d6;letter-spacing:2px;font-weight:700}
h1 {font-size:clamp(24px,4vw,36px);margin:8px 0}
p {margin:0;color:#d6e2f0}
section {background:white;overflow:auto;border-radius:0 0 18px 18px;box-shadow:0 10px 30px #1427440c}
table {width:100%;border-collapse:collapse;white-space:nowrap;font-variant-numeric:tabular-nums}
th,td {text-align:center;padding:14px 16px;border-bottom:1px solid #e6edf4}
thead {color:#425777;background:#e5edf8;font-size:14px}
:nth-child(2):is(th,td),:nth-child(3):is(th,td) {text-align:left}
tbody tr:hover {background:#f5faff}
td:nth-child(4) {font-weight:700}
b {display:inline-block;min-width:36px;padding:4px;border-radius:9px}
.A {color:#036548;background:#d8f7ea}
.B {color:#1755ab;background:#e0edff}
.C {color:#6740aa;background:#efe6ff}
.D {color:#8c4b00;background:#fff0ce}
.F {color:#a52636;background:#ffe1e5}
footer {margin:18px 4px;color:#465875;font-size:14px}
</style>
</head>
<body>
<main>
<header>
    <small>INS3064 &nbsp; / &nbsp; WEEK 02</small>
    <h1>Student Grade Calculator</h1>
    <p><?= count($results) ?> students · Ranked by average score</p>
</header>
<section aria-label="Student results" tabindex="0">
<table>
    <thead><tr>
        <th scope="col">Rank</th><th scope="col">Name</th><th scope="col">Scores</th>
        <th scope="col">Average</th><th scope="col">Highest</th><th scope="col">Lowest</th><th scope="col">Grade</th>
    </tr></thead>
    <tbody>
    <?php foreach ($results as $index => $row): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <th scope="row"><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></th>
            <td><?= implode(', ', $row['scores']) ?></td>
            <td><?= number_format($row['average'], 1) ?></td>
            <td><?= $row['highest'] ?></td>
            <td><?= $row['lowest'] ?></td>
            <td><b class="<?= $row['grade'] ?>"><?= $row['grade'] ?></b></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
</section>
<footer>Grade thresholds &nbsp; A ≥ 90 &nbsp; · &nbsp; B ≥ 80 &nbsp; · &nbsp; C ≥ 70 &nbsp; · &nbsp; D ≥ 60 &nbsp; · &nbsp; F &lt; 60</footer>
</main>
</body>
</html>
