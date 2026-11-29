<?php
// ward_briefing.php
// Councillor-only page: shows the ward's ticket counts and lets the councillor
// generate a short AI briefing (see ai_ward_summary.php).

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (($_SESSION['role'] ?? '') !== 'Councillor') {
    http_response_code(403);
    die("Access denied: ward councillors only. <a href='dashboard.php'>Return to Dashboard</a>");
}

include 'db_connect.php';

$userId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare('SELECT Ward FROM generalusers WHERE UserID = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
$wardId = $row ? (int) $row['Ward'] : 0;

$wardLabel = 'your ward';
$counts = [1 => 0, 2 => 0, 3 => 0, 4 => 0];

if ($wardId > 0) {
    $stmt = $conn->prepare('SELECT WardNumber, WardName FROM ward WHERE WardID = ?');
    $stmt->bind_param('i', $wardId);
    $stmt->execute();
    $ward = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($ward) {
        $wardLabel = 'Ward ' . $ward['WardNumber'] . ' (' . $ward['WardName'] . ')';
    }

    $stmt = $conn->prepare(
        'SELECT StatusID, COUNT(*) AS c FROM municipal_fault_tickets
         WHERE WardID_municipal = ? GROUP BY StatusID'
    );
    $stmt->bind_param('i', $wardId);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $counts[(int) $r['StatusID']] = (int) $r['c'];
    }
    $stmt->close();
}

$conn->close();
$total = array_sum($counts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>AI Ward Briefing</title>
    <style>
        /* The sidebar is fixed on the left, so keep the content clear of it */
        .wb-page { margin: 0 20px 40px 90px; max-width: 900px; }
        .wb-counts { display: flex; flex-wrap: wrap; gap: 12px; margin: 20px 0; }
        .wb-count {
            flex: 1 1 130px;
            background: #fff;
            border: 1px solid #dfe5ea;
            border-radius: 10px;
            padding: 14px 16px;
        }
        .wb-count strong { display: block; font-size: 1.6rem; color: #0a3654; }
        .wb-count span { color: #4a5560; font-size: 0.9rem; }
        .wb-note { color: #6b7783; font-size: 0.88rem; margin: 6px 0 16px; }
        .wb-result {
            display: none;
            background: #fff;
            border: 1px solid #dfe5ea;
            border-left: 5px solid #25a85a;
            border-radius: 8px;
            padding: 18px 20px;
            margin-top: 18px;
            white-space: pre-wrap;
            line-height: 1.6;
            text-align: left;
        }
        .wb-result.error { border-left-color: #c0392b; color: #a12020; }
        @media (max-width: 768px) { .wb-page { margin-left: 16px; margin-right: 16px; } }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="wb-page">
        <h2>AI Ward Briefing</h2>
        <p style="text-align:center;"><?php echo htmlspecialchars($wardLabel); ?></p>

        <div class="wb-counts">
            <div class="wb-count"><strong><?php echo $total; ?></strong><span>Total tickets</span></div>
            <div class="wb-count"><strong><?php echo $counts[1]; ?></strong><span>Open</span></div>
            <div class="wb-count"><strong><?php echo $counts[2]; ?></strong><span>In Progress</span></div>
            <div class="wb-count"><strong><?php echo $counts[3]; ?></strong><span>Resolved</span></div>
        </div>

        <button type="button" id="briefBtn">Generate AI briefing</button>
        <p class="wb-note">
            The AI reads only the type, priority, status, age and description of this ward's tickets.
            No names, addresses or contact details are sent. The briefing can contain mistakes, so
            check it against the ticket list before you act on it.
        </p>

        <div id="briefResult" class="wb-result" role="status"></div>

        <p style="margin-top:24px;">
            <a href="reportedIncidences.php"><button type="button">View Ward Tickets</button></a>
            <a href="dashboard.php"><button type="button">Back to Dashboard</button></a>
        </p>
    </div>

    <script>
    (function () {
        var btn = document.getElementById('briefBtn');
        var box = document.getElementById('briefResult');

        btn.addEventListener('click', function () {
            btn.disabled = true;
            box.className = 'wb-result';
            box.style.display = 'block';
            box.textContent = 'Writing your briefing...';

            fetch('ai_ward_summary.php', { method: 'POST' })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    if (d.status === 'ok') {
                        box.textContent = d.summary;
                    } else {
                        box.className = 'wb-result error';
                        box.textContent = d.message || 'The briefing could not be made.';
                    }
                })
                .catch(function () {
                    box.className = 'wb-result error';
                    box.textContent = 'Could not reach the server.';
                })
                .finally(function () { btn.disabled = false; });
        });
    })();
    </script>

    <?php include 'footer.php'; ?>
</body>
</html>
