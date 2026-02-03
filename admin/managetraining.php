<?php
include 'check.php'; // Teri trick: Auth aur Database connection sorted hai

// --- 1. AJAX DELETE HANDLER ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = $_POST['delete_id'];
    $table = $_POST['table_name'];
    $query->eQuery("DELETE FROM $table WHERE id = ?", [$id]);
    exit('success');
}

// --- 2. ADD DATA HANDLERS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_course') {
        $query->eQuery('INSERT INTO courses (title, short_description, duration, icon) VALUES (?, ?, ?, ?)', 
        [$_POST['title'], $_POST['desc'], $_POST['duration'], $_POST['icon']]);
    } elseif ($_POST['action'] === 'add_process') {
        $query->eQuery('INSERT INTO training_process (step_order, title, description) VALUES (?, ?, ?)', 
        [$_POST['step_order'], $_POST['title'], $_POST['desc']]);
    } elseif ($_POST['action'] === 'add_benefit') {
        $query->eQuery('INSERT INTO training_benefits (title, description) VALUES (?, ?)', 
        [$_POST['title'], $_POST['desc']]);
    }
    header("Location: managetraining.php");
    exit;
}

// --- 3. HERO UPDATE HANDLER ---
if (isset($_POST['update_hero'])) {
    $query->eQuery("UPDATE training_hero SET title=?, subtitle=? WHERE id=?", [$_POST['title'], $_POST['subtitle'], $_POST['id']]);
    header("Location: managetraining.php?success=1");
    exit;
}

// Fetch All Data
$hero = $query->select('training_hero')[0] ?? null;
$courses = $query->select('courses');
$processes = $query->select('training_process', '*', 'ORDER BY step_order ASC');
$benefits = $query->select('training_benefits');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Training Management</title>
    <?php include 'includes/css.php'; ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <?php include 'includes/header.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid"><h1>Manage Training Page</h1></div>
        </section>

        <section class="content">
            <div class="container-fluid">
                
                <div class="card card-primary">
                    <div class="card-header"><h3 class="card-title">Edit Hero Section</h3></div>
                    <form method="POST">
                        <div class="card-body">
                            <input type="hidden" name="id" value="<?= $hero['id'] ?>">
                            <div class="form-group">
                                <label>Main Title (HTML tags like &lt;br&gt; allowed)</label>
                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($hero['title']) ?>">
                            </div>
                            <div class="form-group">
                                <label>Subtitle</label>
                                <textarea name="subtitle" class="form-control"><?= htmlspecialchars($hero['subtitle']) ?></textarea>
                            </div>
                        </div>
                        <div class="card-footer"><button type="submit" name="update_hero" class="btn btn-success">Save Changes</button></div>
                    </form>
                </div>

                <div class="card">
                    <div class="card-header bg-olive">
                        <h3 class="card-title">Training Modules (Courses)</h3>
                        <button class="btn btn-default btn-sm float-right" data-toggle="modal" data-target="#courseModal">Add New Course</button>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered">
                            <thead><tr><th>№</th><th>Icon</th><th>Course</th><th>Duration</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php foreach ($courses as $i => $c): ?>
                                <tr id="row_courses_<?= $c['id'] ?>">
                                    <td><?= $i + 1 ?></td>
                                    <td><i class="<?= $c['icon'] ?>"></i></td>
                                    <td><?= htmlspecialchars($c['title']) ?></td>
                                    <td><?= $c['duration'] ?> Months</td>
                                    <td><button class="btn btn-danger btn-sm" onclick="deleteItem(<?= $c['id'] ?>, 'courses')">Delete</button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">Training Roadmap</h3>
                                <button class="btn btn-default btn-sm float-right" data-toggle="modal" data-target="#processModal">Add Step</button>
                            </div>
                            <div class="card-body p-0 table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead><tr><th>Step</th><th>Title</th><th>Action</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($processes as $p): ?>
                                        <tr id="row_training_process_<?= $p['id'] ?>">
                                            <td><?= $p['step_order'] ?></td>
                                            <td><?= $p['title'] ?></td>
                                            <td><button class="btn btn-danger btn-xs" onclick="deleteItem(<?= $p['id'] ?>, 'training_process')">Delete</button></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Trust Benefits</h3>
                                <button class="btn btn-default btn-sm float-right" data-toggle="modal" data-target="#benefitModal">Add Benefit</button>
                            </div>
                            <div class="card-body p-0 table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead><tr><th>Title</th><th>Action</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($benefits as $b): ?>
                                        <tr id="row_training_benefits_<?= $b['id'] ?>">
                                            <td><?= $b['title'] ?></td>
                                            <td><button class="btn btn-danger btn-xs" onclick="deleteItem(<?= $b['id'] ?>, 'training_benefits')">Delete</button></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>

    <div class="modal fade" id="courseModal"><div class="modal-dialog"><form class="modal-content" method="POST">
        <div class="modal-header"><h5>Add New Course</h5></div>
        <div class="modal-body">
            <input type="hidden" name="action" value="add_course">
            <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-group"><label>Description</label><textarea name="desc" class="form-control"></textarea></div>
            <div class="row">
                <div class="col-6"><label>Duration (Mo.)</label><input type="number" name="duration" class="form-control"></div>
                <div class="col-6"><label>Icon Class</label><input type="text" name="icon" class="form-control" placeholder="bi bi-star"></div>
            </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Add</button></div>
    </form></div></div>

    <div class="modal fade" id="processModal"><div class="modal-dialog"><form class="modal-content" method="POST">
        <div class="modal-header"><h5>Add Roadmap Step</h5></div>
        <div class="modal-body">
            <input type="hidden" name="action" value="add_process">
            <div class="form-group"><label>Step Order</label><input type="number" name="step_order" class="form-control" required></div>
            <div class="form-group"><label>Step Title</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-group"><label>Description</label><textarea name="desc" class="form-control"></textarea></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-info">Add Step</button></div>
    </form></div></div>

    <div class="modal fade" id="benefitModal"><div class="modal-dialog"><form class="modal-content" method="POST">
        <div class="modal-header"><h5>Add Trust Benefit</h5></div>
        <div class="modal-body">
            <input type="hidden" name="action" value="add_benefit">
            <div class="form-group"><label>Benefit Title</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-group"><label>Description</label><textarea name="desc" class="form-control"></textarea></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-warning">Add Benefit</button></div>
    </form></div></div>

    <?php include 'includes/footer.php'; ?>
</div>

<?php include 'includes/js.php'; ?>

<script>
function deleteItem(id, table) {
    Swal.fire({
      title: "Are you sure?",
text: "You won't be able to revert this!",
icon: "warning",
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete!'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                type: 'POST',
                url: '',
                data: { action: 'delete', delete_id: id, table_name: table },
                success: function(res) {
                    if(res === 'success') {
                        $('#row_' + table + '_' + id).fadeOut();
                        Swal.fire("Gaya!", "Data delete ho gaya.", "success");
                    }
                }
            });
        }
    });
}
</script>
</body>
</html>