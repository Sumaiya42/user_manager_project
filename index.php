<?php
// -------------------------
// DATABASE CONNECTION
// -------------------------
$pdo = new PDO("mysql:host=localhost;dbname=User_Manager;charset=utf8","root","");

// -------------------------
// SESSION START
// -------------------------
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// -------------------------
// CHECK LOGIN + BLOCKED USER
// -------------------------
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch current user status
$stmt = $pdo->prepare("SELECT status FROM user_account WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Blocked user cannot proceed
if (!$user || $user['status'] === 'Blocked') {
    session_destroy();
    header("Location: login.php");
    exit();
}

// -------------------------
// OPTIONAL: Update last activity
// -------------------------
$stmt = $pdo->prepare("UPDATE user_account SET last_login=NOW() WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);

// -------------------------
// FETCH USERS SORTED BY LAST LOGIN
// -------------------------
$stmt = $pdo->query("
    SELECT id, name, email, status, last_login
    FROM user_account
    ORDER BY last_login DESC
");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// -------------------------
// STATUS MESSAGES
// -------------------------
$status_message = '';
if (isset($_SESSION['status_message'])) {
    $status_message = $_SESSION['status_message'];
    unset($_SESSION['status_message']);
}

// Message for empty selection (JS will set this)
$selection_message = '';
if (isset($_SESSION['selection_message'])) {
    $selection_message = $_SESSION['selection_message'];
    unset($_SESSION['selection_message']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h3 class="mb-4">User Management</h3>

    <?php if($status_message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($status_message) ?></div>
    <?php endif; ?>

    <?php if($selection_message): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($selection_message) ?></div>
    <?php endif; ?>

    <!-- Toolbar -->
    <div class="mb-3 d-flex gap-2">
        <button id="blockBtn" class="btn btn-warning" title="Block selected users" disabled>Block</button>
        <button id="unblockBtn" class="btn btn-success" title="Unblock selected users" disabled>
            <i class="bi bi-unlock"></i>
        </button>
        <button id="deleteBtn" class="btn btn-danger" title="Delete selected users" disabled>
            <i class="bi bi-trash"></i>
        </button>
        <button id="deleteUnverifiedBtn" class="btn btn-danger" title="Delete selected unverified users" disabled>
            <i class="bi bi-trash-fill"></i>
        </button>
    </div>

    <form id="bulkForm" method="POST" style="display:none;">
        <input type="hidden" name="ids[]" id="idContainer">
    </form>

    <!-- User Table -->
<table class="table table-striped table-borderless">
    <thead class="table-light">
        <tr>
            <th style="width: 40px;">
                <input type="checkbox" id="select-all">
            </th>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Last Seen</th>
        </tr>
    </thead>
    <tbody>
    <?php if (count($users) === 0): ?>
        <tr>
            <td colspan="5" class="text-center text-muted">No users found.</td>
        </tr>
    <?php endif; ?>

    <?php foreach ($users as $u): ?>
        <tr>
            <td><input type="checkbox" class="row-check" value="<?= $u['id'] ?>"></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['status']) ?></td>
            <td><?= $u['last_login'] ? date("F j, Y g:i A", strtotime($u['last_login'])) : "N/A" ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>


</div>

<script>
// -------------------------
// SELECT / DESELECT ALL
// -------------------------
document.getElementById('select-all').addEventListener('change', function() {
    document.querySelectorAll('.row-check').forEach(ch => ch.checked = this.checked);
    toggleToolbarButtons();
});

// -------------------------
// GET SELECTED IDS
// -------------------------
function getSelectedIds() {
    let ids = [];
    document.querySelectorAll('.row-check:checked').forEach(ch => ids.push(ch.value));
    return ids;
}

// -------------------------
// TOGGLE TOOLBAR BUTTONS ENABLE/DISABLE
// -------------------------
const blockBtn = document.getElementById("blockBtn");
const unblockBtn = document.getElementById("unblockBtn");
const deleteBtn = document.getElementById("deleteBtn");
const deleteUnverifiedBtn = document.getElementById("deleteUnverifiedBtn");

function toggleToolbarButtons() {
    const anyChecked = document.querySelectorAll('.row-check:checked').length > 0;
    blockBtn.disabled = !anyChecked;
    unblockBtn.disabled = !anyChecked;
    deleteBtn.disabled = !anyChecked;
    deleteUnverifiedBtn.disabled = !anyChecked;
}

// Attach change event for each row checkbox
document.querySelectorAll('.row-check').forEach(c => {
    c.addEventListener('change', toggleToolbarButtons);
});

// -------------------------
// BULK ACTION FUNCTION
// -------------------------
function performBulkAction(action) {
    let ids = getSelectedIds();
    if (ids.length === 0) {
        // Show warning message instead of alert
        let div = document.createElement('div');
        div.className = 'alert alert-warning';
        div.innerText = 'No users selected!';
        document.querySelector('.container').prepend(div);
        setTimeout(() => div.remove(), 3000); // remove after 3 sec
        return;
    }

    let form = document.getElementById("bulkForm");
    form.action = action + ".php";
    form.innerHTML = "";

    ids.forEach(id => {
        form.innerHTML += `<input type="hidden" name="ids[]" value="${id}">`;
    });

    form.submit();
}

// -------------------------
// BUTTON EVENTS
// -------------------------
blockBtn.addEventListener('click', () => performBulkAction("block"));
unblockBtn.addEventListener('click', () => performBulkAction("unblock"));
deleteBtn.addEventListener('click', () => performBulkAction("delete"));
deleteUnverifiedBtn.addEventListener('click', () => performBulkAction("delete_unverified"));
</script>

</body>
</html>
