<?php
include_once 'db.php';

// Check if session is not active, then start the session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Initialize variables
$issn = '';
$title = '';
$type = '';
$journal_name = '';
$index = '';
$author1 = '';
$author2 = '';
$author3 = '';
$author4 = '';
$author5 = '';
$impact_factor = '';
$year = '';
$update = false;
$id = 0;

if (isset($_POST['save'])) {
    // Prepare SQL statement for inserting into the journal table
    $stmt = $conn->prepare("INSERT INTO journal (ISSN_NO, Title, TYPE, journal_name, `Index`, AUTHOR_1, AUTHOR_2, AUTHOR_3, AUTHOR_4, AUTHOR_5, impact_factor, year) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssssd", $issn, $title, $type, $journal_name, $index, $author1, $author2, $author3, $author4, $author5, $impact_factor, $year);

    // Assign values from POST data
    $issn = $_POST['ISSN_NO'];
    $title = $_POST['Title'];
    $type = $_POST['TYPE'];
    $journal_name = $_POST['journal_name'];
    $index = $_POST['Index'];
    $author1 = $_POST['AUTHOR_1'];
    $author2 = $_POST['AUTHOR_2'];
    $author3 = $_POST['AUTHOR_3'];
    $author4 = $_POST['AUTHOR_4'];
    $author5 = $_POST['AUTHOR_5'];
    $impact_factor = $_POST['impact_factor'];
    $year = $_POST['Year'];

    // Execute the SQL statement
    $stmt->execute();

    $_SESSION['message'] = "Record has been saved!";
    $_SESSION['msg_type'] = "success";

    // Redirect back to the journal page
    header('location: journal.php');
    exit();
}

if (isset($_GET['delete'])) {
    $title = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM journal WHERE Title=?");
    $stmt->bind_param("s", $title);
    $stmt->execute();

    $_SESSION['message'] = "Record has been deleted!";
    $_SESSION['msg_type'] = "danger";

    header('location: journal.php');
    exit();
}

if (isset($_GET['edit'])) {
    $title = $_GET['edit'];
    $update = true;
    $stmt = $conn->prepare("SELECT * FROM journal WHERE Title=?");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $id = $row['id'];
        $issn = $row['ISSN_NO'];
        $title = $row['Title'];
        $type = $row['TYPE'];
        $journal_name = $row['journal_name'];
        $index = $row['Index'];
        $author1 = $row['AUTHOR_1'];
        $author2 = $row['AUTHOR_2'];
        $author3 = $row['AUTHOR_3'];
        $author4 = $row['AUTHOR_4'];
        $author5 = $row['AUTHOR_5'];
        $impact_factor = $row['impact_factor'];
        $year = $row['year'];
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $issn = $_POST['ISSN_NO'];
    $title = $_POST['Title'];
    $type = $_POST['TYPE'];
    $journal_name = $_POST['journal_name'];
    $index = $_POST['Index'];
    $author1 = $_POST['AUTHOR_1'];
    $author2 = $_POST['AUTHOR_2'];
    $author3 = $_POST['AUTHOR_3'];
    $author4 = $_POST['AUTHOR_4'];
    $author5 = $_POST['AUTHOR_5'];
    $impact_factor = $_POST['impact_factor'];
    $year = $_POST['Year'];

    $stmt = $conn->prepare("UPDATE journal SET ISSN_NO=?, Title=?, TYPE=?, journal_name=?, `Index`=?, AUTHOR_1=?, AUTHOR_2=?, AUTHOR_3=?, AUTHOR_4=?, AUTHOR_5=?, impact_factor=?, year=? WHERE id=?");
    $stmt->bind_param("ssssssssssdsi", $issn, $title, $type, $journal_name, $index, $author1, $author2, $author3, $author4, $author5, $impact_factor, $year, $id);
    $stmt->execute();

    $_SESSION['message'] = "Record has been updated!";
    $_SESSION['msg_type'] = "warning";

    header('location: journal.php');
    exit();
}

$result = $conn->query("SELECT * FROM journal") or die($conn->error);

// Fetch search query if it exists
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Modify the SQL query to include search functionality
$query = "SELECT * FROM journal";

// Add WHERE clause if search query exists
if (!empty($search)) {
    $query .= " WHERE Title LIKE '%$search%' OR ISSN_NO LIKE '%$search%' OR journal_name LIKE '%$search%' OR AUTHOR_1 LIKE '%$search%' OR AUTHOR_2 LIKE '%$search%' OR AUTHOR_3 LIKE '%$search%' OR AUTHOR_4 LIKE '%$search%' OR AUTHOR_5 LIKE '%$search%' OR TYPE LIKE '%$search%' OR `Index` LIKE '%$search%' OR impact_factor LIKE '%$search%' OR year LIKE '%$search%'";
}

// Execute the modified query
$result = $conn->query($query) or die($conn->error);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Journal</title>
    <link rel="stylesheet" href="styles.css">
</head>
<style>
    #navbar {
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
    }

    #navbar a {
        padding: 10px;
        text-decoration: none;
        color: #333;
        font-weight: bold;
        border: 1px solid #333;
        border-radius: 4px;
        margin-right: 10px;
        display: flex;
        justify-content: space-between;
        background-color: rgb(88, 215, 122);
        font-weight: bold;
        padding: 15px;
        border-radius: 10px;
    }

    #researchTitle {
        text-align: center;
        margin-bottom: 20px;
        font-size: 24px;
        display: flex;
        margin-top: 120px;
        justify-content: center;
        background-color: rgb(88, 215, 122);
        font-weight: bold;
        padding: 80px;
        border-radius: 10px;
    }
    .search-form {
    display: flex;
    align-items: center;
}


.search-input {
    padding: 8px;
    margin-right: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    width: 200px;
}

.search-button, .clear-search {
    padding: 8px 12px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.clear-search {
    background-color:#dc3545;
}

/* Adjustments for button position when search bar is empty */
.clear-search {
    display: <?php echo isset($_GET['search']) ? 'inline-block' : 'none'; ?>;
}
</style>
<body>

<h2>Journal</h2>
<div id="navbar">
<a href="webapp.html?table=home">home</a>
    <a href="index.php?table=publication">All Publications</a>
    <a href="conference.php?table=conference">Conference</a>
    <a href="journal.php?table=journal">Journal Paper</a>
    <a href="author.php?table=author_detail">Author Detail</a>
    <a href="book_chapter.php?table=book_chapter">Book Chapter</a>
    <a href="paper_detail.php?table=paper_detail">Paper Detail</a>
</div>
<!-- Search Form -->
<form action="journal.php" method="GET" class="search-form">
    <input type="text" name="search" placeholder="Search..." class="search-input" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit" class="search-button">Search</button>
    <?php if (!empty($search)): ?>
        <a href="journal.php" class="clear-search">Clear Search</a>
    <?php endif; ?>
</form>


<!-- Journal Form -->
<form action="journal.php" method="POST">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
    <input type="text" name="ISSN_NO" placeholder="ISSN" value="<?php echo htmlspecialchars($issn); ?>">
    <input type="text" name="Title" placeholder="Title" value="<?php echo htmlspecialchars($title); ?>">
    <input type="text" name="TYPE" placeholder="Type" value="<?php echo htmlspecialchars($type); ?>">
    <input type="text" name="journal_name" placeholder="Journal Name" value="<?php echo htmlspecialchars($journal_name); ?>">
    <input type="text" name="Index" placeholder="Index" value="<?php echo htmlspecialchars($index); ?>">
    <input type="text" name="AUTHOR_1" placeholder="Author 1" value="<?php echo htmlspecialchars($author1); ?>">
    <input type="text" name="AUTHOR_2" placeholder="Author 2" value="<?php echo htmlspecialchars($author2); ?>">
    <input type="text" name="AUTHOR_3" placeholder="Author 3" value="<?php echo htmlspecialchars($author3); ?>">
    <input type="text" name="AUTHOR_4" placeholder="Author 4" value="<?php echo htmlspecialchars($author4); ?>">
    <input type="text" name="AUTHOR_5" placeholder="Author 5" value="<?php echo htmlspecialchars($author5); ?>">
    <input type="text" name="impact_factor" placeholder="Impact Factor" value="<?php echo htmlspecialchars($impact_factor); ?>">
    <input type="text" name="Year" placeholder="Year" value="<?php echo htmlspecialchars($year); ?>">
    <?php if ($update == true): ?>
        <input type="submit" name="update" value="Update">
    <?php else: ?>
        <input type="submit" name="save" value="Save">
    <?php endif; ?>
</form>

<!-- Session Message Display Area -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="msg <?php echo htmlspecialchars($_SESSION['msg_type']); ?>">
        <?php
        echo htmlspecialchars($_SESSION['message']);
        unset($_SESSION['message']);
        ?>
    </div>
<?php endif; ?>

<!-- Journal Table -->
<table>
    <thead>
    <tr>
        <th>ISSN</th>
        <th>Title</th>
        <th>Type</th>
        <th>Journal Name</th>
        <th>Index</th>
        <th>Author 1</th>
        <th>Author 2</th>
        <th>Author 3</th>
        <th>Author 4</th>
        <th>Author 5</th>
        <th>Impact Factor</th>
        <th>Year</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['ISSN_NO']); ?></td>
            <td><?php echo htmlspecialchars($row['Title']); ?></td>
            <td><?php echo htmlspecialchars($row['TYPE']); ?></td>
            <td><?php echo htmlspecialchars($row['journal_name']); ?></td>
            <td><?php echo htmlspecialchars($row['Index']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_1']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_2']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_3']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_4']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_5']); ?></td>
            <td><?php echo htmlspecialchars($row['impact_factor']); ?></td>
            <td><?php echo htmlspecialchars($row['year']); ?></td>
            <td>
                
                <a href="journal.php?delete=<?php echo urlencode($row['Title']); ?>" class="delete" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('.delete').on('click', function () {
            return confirm('Are you sure you want to delete this record?');
        });
    });
</script>

</body>
</html>
