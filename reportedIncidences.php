<?php
// reportedIncidences.php
session_start();
include "db_connect.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$role   = $_SESSION['role'];
$userId = $_SESSION['user_id'];

// Optional search: lets a councillor look up one ticket by its ID
$searchTicketId = (isset($_GET['ticket_id']) && $_GET['ticket_id'] !== '')
    ? (int) $_GET['ticket_id']
    : null;

// Services (ID => full name)
$services = [
    1 => "Makana Local Municipality Electricity Department",
    2 => "Local Eskom Contact Centre",
    3 => "Makana Fire & Rescue Services",
    4 => "Public protector South Africa",
    5 => "Makana Local Municipality infrastructure",
    6 => "SPCA Grahamstown",
    7 => "Makana Local Municipality Human Settlements and Land Directorate",
    8 => "Community and social services",
    9 => "Water and Sanitation department",
];

// Short labels for the narrow dropdown
$shortNames = [
   1 => "Makana Electricity Department",
    2 => "Local Eskom Contact Centre",
    3 => "Makana Fire & Rescue Services",
    4 => "Public protector South Africa",
    5 => "Makana infrastructure",
    6 => "SPCA Grahamstown",
    7 => "Makana Human Settlements and Land Directorate",
    8 => "Community and social services",
    9 => "Water and Sanitation department"
];

// Ticket type (Title) => suggested ServiceID.
// This only marks a suggestion in the dropdown. It never assigns anything by itself.
$typeToService = [
    "Roads and Public Works"         => 5,  // Infrastructure
    "Waste and Environment"          => 8,  // Community Services
    "Water and Sanitation Crisis"    => 9,  // Water & Sanitation
    "Fire and Floods"                => 3,  // Fire & Rescue
    "Electricity and Infrastructure" => 1,  // Electricity Dept
];

// Status labels map
$statusLabels = [
    1 => "Open",
    2 => "In Progress",
    3 => "Resolved",
    4 => "Declined",
];

// Anyone except a Resident may assign a ticket (councillors do this)
$canAssign   = ($role !== "Resident");
$updateError = "";

// Process assignment submitted with the Assign button
if ($canAssign && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_ticket'], $_POST['ticket_id'])) {
    $ticketIdToAssign = intval($_POST['ticket_id']);
    $newServiceID     = !empty($_POST['service_id']) ? intval($_POST['service_id']) : null;

    try {
        $updateStmt = $conn->prepare("UPDATE municipal_fault_tickets SET ServiceID = ? WHERE TicketID = ?");
        if (!$updateStmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $updateStmt->bind_param("ii", $newServiceID, $ticketIdToAssign);
        if (!$updateStmt->execute()) {
            throw new Exception("Update failed: " . $updateStmt->error);
        }
        $updateStmt->close();

        // Remember (front-end only) that this ticket was assigned by the councillor,
        // so the page can show a tick. Picking "Unassigned" removes the tick again.
        if ($newServiceID !== null) {
            $_SESSION['assigned_tickets'][$ticketIdToAssign] = true;
        } else {
            unset($_SESSION['assigned_tickets'][$ticketIdToAssign]);
        }

        // Reload the page so refreshing doesn't resubmit the form
        header("Location: reportedIncidences.php");
        exit();
    } catch (Throwable $e) {
        // Shown above the table so you can see why it failed
        $updateError = $e->getMessage();
    }
}

// Base SQL query
$sql = "SELECT t.TicketID, t.Title, t.Description, t.DateReported, t.Priority,
               t.Location, t.WardID_municipal, t.StatusID, t.ServiceID,
               s.ServiceName, u.Username AS ReportedBy
        FROM municipal_fault_tickets t
        LEFT JOIN municipal_services s ON t.ServiceID = s.ServiceID
        LEFT JOIN generalusers u ON t.ReportedByUserID = u.UserID";

if ($role === "Resident") {
    $sql .= " WHERE t.ReportedByUserID = ?";
    $stmt = $conn->prepare($sql . " ORDER BY t.DateReported DESC");
    $stmt->bind_param("i", $userId);

} elseif ($role === "Councillor") {
    $wardStmt = $conn->prepare("SELECT Ward FROM generalusers WHERE UserID = ?");
    $wardStmt->bind_param("i", $userId);
    $wardStmt->execute();
    $wardRow = $wardStmt->get_result()->fetch_assoc();
    $wardStmt->close();
    $councillorWard = $wardRow ? intval($wardRow['Ward']) : 0;

    if ($searchTicketId !== null) {
        // Still scoped to this councillor's own ward - they can't look up
        // a ticket ID belonging to another ward.
        $sql .= " WHERE t.WardID_municipal = ? AND t.TicketID = ?";
        $stmt = $conn->prepare($sql . " ORDER BY t.DateReported DESC");
        $stmt->bind_param("ii", $councillorWard, $searchTicketId);
    } else {
        $sql .= " WHERE t.WardID_municipal = ?";
        $stmt = $conn->prepare($sql . " ORDER BY t.DateReported DESC");
        $stmt->bind_param("i", $councillorWard);
    }

} else {
    $stmt = $conn->prepare($sql . " ORDER BY t.DateReported DESC");
}

if (!$stmt) {
    die("SQL error: " . $conn->error);
}

$stmt->execute();
$result = $stmt->get_result();
$rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Load comments for whichever tickets are being shown above, grouped by ticket.
// Everyone who can see a ticket in the table can also see its comments.
$commentsByTicket = [];
if (!empty($rows)) {
    $ticketIds = array_map(fn($r) => (int) $r["TicketID"], $rows);
    $placeholders = implode(",", array_fill(0, count($ticketIds), "?"));
    $types = str_repeat("i", count($ticketIds));

    $commentStmt = $conn->prepare(
        "SELECT c.ticketID, c.commentText, c.commentDate, u.Username
         FROM comments c
         LEFT JOIN generalusers u ON u.UserID = c.councillorID
         WHERE c.ticketID IN ($placeholders)
         ORDER BY c.commentDate ASC"
    );
    $commentStmt->bind_param($types, ...$ticketIds);
    $commentStmt->execute();
    $commentResult = $commentStmt->get_result();
    while ($c = $commentResult->fetch_assoc()) {
        $commentsByTicket[$c["ticketID"]][] = $c;
    }
    $commentStmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Reported Incidents</title>
    <style>
        /* Reported Incidents: one readable table that fits the screen.
           All classes start with "ri-" so style.css cannot clash with them. */

        /* header.php puts the page content inside a flex row. Without min-width: 0
           a wide table makes the whole page wider than the screen and the left
           side (the Ticket column) gets pushed out of view. */
        .logged-in-layout { min-width: 0; }
        .logged-in-page   { min-width: 0; max-width: 100%; box-sizing: border-box; }

        /* The sidebar is position: fixed on the left (65px wide when closed) and
           sits on top of the page, so this page's content starts to its right.
           Without this margin the first column was hidden underneath the sidebar. */
        .ri-page { margin: 0 20px 0 90px; }
        .ri-wrap {
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            overflow-x: auto;
            background: #fff;
            border: 1px solid #dfe5ea;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .ri-wrap .ri-table {
            margin: 0;
            border-radius: 0;
            box-shadow: none;
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
            table-layout: auto;
            font-size: 0.92rem;
            color: #1f2933;
        }
        .ri-wrap .ri-table th {
            text-align: left;
            padding: 12px 14px;
            background: #0a3654;
            color: #fff;
            font-weight: 600;
            white-space: nowrap;
        }
        .ri-wrap .ri-table td {
            height: auto;
            text-align: left;
            padding: 14px;
            vertical-align: top;
            white-space: normal;
            overflow-wrap: anywhere;
            border-bottom: 1px solid #eef1f4;
            line-height: 1.45;
        }
        .ri-wrap .ri-table tbody tr:last-child td { border-bottom: 0; }
        .ri-wrap .ri-table tbody tr:hover { background: #f7fafc; }

        .ri-wrap .ri-c-ticket   { width: 120px; }
        .ri-wrap .ri-c-type     { width: 150px; }
        .ri-wrap .ri-c-ward     { width: 64px; text-align: center; }
        .ri-wrap .ri-c-priority { width: 96px; }
        .ri-wrap .ri-c-status   { width: 112px; }
        .ri-wrap .ri-c-assign   { width: 210px; }
        .ri-wrap .ri-c-comments { width: 230px; }

        .ri-id    { font-weight: 700; color: #0a3654; }
        .ri-meta  { display: block; margin-top: 2px; font-size: 0.8rem; color: #6b7783; }
        .ri-where { display: block; margin-top: 4px; font-size: 0.85rem; color: #4a5560; }

        .ri-pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .ri-pill-low      { background: #eef1f4; color: #4a5560; }
        .ri-pill-normal   { background: #e3f0fb; color: #0a3654; }
        .ri-pill-high     { background: #fff1e0; color: #9a5300; }
        .ri-pill-urgent   { background: #fde7e7; color: #a12020; }
        .ri-pill-open     { background: #e3f0fb; color: #0a3654; }
        .ri-pill-progress { background: #fff6d6; color: #7a5b00; }
        .ri-pill-resolved { background: #e3f4e8; color: #17692f; }
        .ri-pill-declined { background: #eef1f4; color: #4a5560; }

        .ri-wrap .ri-assign-form { margin: 0; padding: 0; width: 100%; max-width: none; background: none; box-shadow: none; border: 0; }
        .ri-assign-form select {
            width: 100%;
            max-width: 100%;
            font-size: 0.82rem;
            padding: 4px 6px;
        }
        .ri-assign-form button {
            width: 100%;
            margin: 6px 0 0;
            font-size: 0.82rem;
            padding: 4px 14px;
            cursor: pointer;
        }
        .ri-comment { margin-bottom: 10px; }
        .ri-comment:last-child { margin-bottom: 0; }
        .ri-comment small { display: block; color: #6b7783; margin-top: 2px; }
        .ri-empty { color: #8a949e; font-style: italic; }

        @media (max-width: 768px) {
            .ri-page { margin-left: 16px; margin-right: 16px; }
        }
    </style>
</head>
<body>
    <?php include "header.php"; ?>

    <div class="ri-page">
    <h2>Reported Incidents</h2>

    <?php if ($role === "Councillor"): ?>
        <form method="GET" action="reportedIncidences.php" style="margin-bottom:15px;">
            <label for="ticket_id">Search by Ticket ID:</label>
            <input type="number" id="ticket_id" name="ticket_id" min="1"
                   value="<?php echo htmlspecialchars($searchTicketId ?? ''); ?>"
                   placeholder="e.g. 42">
            <button type="submit">Search</button>
            <?php if ($searchTicketId !== null): ?>
                <a href="reportedIncidences.php" style="margin-left:8px;">Clear</a>
            <?php endif; ?>
        </form>
    <?php endif; ?>

    <?php if ($updateError !== ""): ?>
        <p style="color:#b00020; font-weight:bold;">
            Could not save the assignment: <?php echo htmlspecialchars($updateError); ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($rows)): ?>
        <div class="ri-wrap">
            <table class="ri-table">
                <thead>
                    <tr>
                        <th class="ri-c-ticket">Ticket</th>
                        <th class="ri-c-type">Type</th>
                        <th class="ri-c-details">Details</th>
                        <th class="ri-c-ward">Ward</th>
                        <th class="ri-c-priority">Priority</th>
                        <th class="ri-c-status">Status</th>
                        <th class="ri-c-assign">Assigned to</th>
                        <th class="ri-c-comments">Comments</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $statusClass = [1 => "open", 2 => "progress", 3 => "resolved", 4 => "declined"];
                foreach ($rows as $row):
                    $ticketComments = $commentsByTicket[$row["TicketID"]] ?? [];
                    $priorityKey = strtolower(preg_replace('/[^a-z]/i', '', (string)($row["Priority"] ?? "")));
                    $priorityClass = in_array($priorityKey, ["low", "normal", "high", "urgent"], true) ? $priorityKey : "normal";
                    $statusKey = $statusClass[(int)$row["StatusID"]] ?? "open";
                ?>
                    <tr>
                        <td>
                            <span class="ri-id">#<?php echo htmlspecialchars($row["TicketID"]); ?></span>
                            <span class="ri-meta"><?php echo htmlspecialchars($row["DateReported"]); ?></span>
                            <span class="ri-meta">by <?php echo htmlspecialchars($row["ReportedBy"] ?? "unknown"); ?></span>
                        </td>

                        <td><?php echo htmlspecialchars($row["Title"]); ?></td>

                        <td>
                            <?php echo htmlspecialchars($row["Description"]); ?>
                            <span class="ri-where"><?php echo htmlspecialchars($row["Location"]); ?></span>
                        </td>

                        <td class="ri-c-ward"><?php echo htmlspecialchars($row["WardID_municipal"]); ?></td>

                        <td><span class="ri-pill ri-pill-<?php echo $priorityClass; ?>"><?php echo htmlspecialchars($row["Priority"]); ?></span></td>

                        <td><span class="ri-pill ri-pill-<?php echo $statusKey; ?>"><?php echo htmlspecialchars($statusLabels[$row["StatusID"]] ?? "Unknown"); ?></span></td>

                        <td>
                            <?php if ($canAssign && !empty($_SESSION['assigned_tickets'][$row['TicketID']]) && !empty($row['ServiceID'])): ?>
                                <!-- Already assigned: tick replaces the Assign button -->
                                <span style="color:#2e7d32; font-weight:bold; font-size:16px;">&#10003;</span>
                                <span title="<?php echo htmlspecialchars($services[$row['ServiceID']] ?? ''); ?>">
                                    <?php echo htmlspecialchars($shortNames[$row['ServiceID']] ?? 'Assigned'); ?>
                                </span>
                            <?php elseif ($canAssign): ?>
                                <?php $suggestedId = $typeToService[$row['Title']] ?? null; ?>
                                <form method="POST" action="" class="ri-assign-form">
                                    <input type="hidden" name="ticket_id" value="<?php echo (int)$row['TicketID']; ?>">
                                    <input type="hidden" name="assign_ticket" value="1">

                                    <select name="service_id">
                                        <option value="" selected>Unassigned</option>
                                        <?php foreach ($services as $svcId => $svcName): ?>
                                            <option value="<?php echo $svcId; ?>" title="<?php echo htmlspecialchars($svcName); ?>">
                                                <?php
                                                echo $svcId . ' - ' . htmlspecialchars($shortNames[$svcId]);
                                                if ($svcId === $suggestedId) { echo ' (suggested)'; }
                                                ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="submit">Assign</button>
                                </form>
                            <?php else: ?>
                                <?php echo htmlspecialchars($services[$row['ServiceID']] ?? "Unassigned"); ?>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if (!empty($ticketComments)): ?>
                                <?php foreach ($ticketComments as $c): ?>
                                    <div class="ri-comment">
                                        <?php echo nl2br(htmlspecialchars($c["commentText"])); ?>
                                        <small>
                                            <?php echo htmlspecialchars($c["Username"] ?? "Councillor"); ?>,
                                            <?php echo htmlspecialchars($c["commentDate"]); ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="ri-empty">No comments yet</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>
            <?php
            echo $searchTicketId !== null
                ? "No ticket #" . htmlspecialchars($searchTicketId) . " was found in your ward."
                : "No incidents found.";
            ?>
        </p>
    <?php endif; ?>

    <p><a href="dashboard.php"><button>Back to Dashboard</button></a></p>
    </div>

    <?php
    $stmt->close();
    $conn->close();
    include "footer.php";
    ?>
</body>
</html>