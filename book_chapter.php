<?php
include_once 'db.php';

// Check if session is not active, then start the session
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Initialize variables
$issb = '';
$title = '';
$volume = '';
$pageNo = '';
$natureOfIndex = '';
$year = '';
$update = false;
$id = 0;

if (isset($_POST['save'])) {
    // Prepare SQL statement for inserting into the book_chapter table
    $stmt = $conn->prepare("INSERT INTO book_chapter (ISSB, TITLE, VOLUME, PAGE_NO, NATURE_OF_INDEX, YEAR) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdssd", $issb, $title, $volume, $pageNo, $natureOfIndex, $year);

    // Assign values from POST data
    $issb = $_POST['ISSB'];
    $title = $_POST['Title'];
    $volume = $_POST['Volume'];
    $pageNo = $_POST['PAGE_NO'];
    $natureOfIndex = $_POST['NATURE_OF_INDEX'];
    $year = $_POST['year'];

    // Execute the SQL statement
    $stmt->execute();

    $_SESSION['message'] = "Record has been saved!";
    $_SESSION['msg_type'] = "success";

    // Redirect back to the book_chapter page
    header('location: book_chapter.php');
    exit();
}

if (isset($_GET['delete'])) {
    $title = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM book_chapter WHERE TITLE=?");
    $stmt->bind_param("s", $title);
    $stmt->execute();

    $_SESSION['message'] = "Record has been deleted!";
    $_SESSION['msg_type'] = "danger";

    header('location: book_chapter.php');
    exit();
}

if (isset($_GET['edit'])) {
    $title = $_GET['edit'];
    $update = true;
    $stmt = $conn->prepare("SELECT * FROM book_chapter WHERE TITLE=?");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $id = $row['id'];
        $issb = $row['ISSB'];
        $title = $row['TITLE'];
        $volume = $row['VOLUME'];
        $pageNo = $row['PAGE_NO'];
        $natureOfIndex = $row['NATURE_OF_INDEX'];
        $year = $row['YEAR'];
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $issb = $_POST['ISSB'];
    $title = $_POST['Title'];
    $volume = $_POST['Volume'];
    $pageNo = $_POST['PAGE_NO'];
    $natureOfIndex = $_POST['NATURE_OF_INDEX'];
    $year = $_POST['year'];

    $stmt = $conn->prepare("UPDATE book_chapter SET ISSB=?, TITLE=?, VOLUME=?, PAGE_NO=?, NATURE_OF_INDEX=?, YEAR=? WHERE id=?");
    $stmt->bind_param("ssdssdi", $issb, $title, $volume, $pageNo, $natureOfIndex, $year, $id);
    $stmt->execute();

    $_SESSION['message'] = "Record has been updated!";
    $_SESSION['msg_type'] = "warning";

    header('location: book_chapter.php');
    exit();
}

$result = $conn->query("SELECT * FROM book_chapter") or die($conn->error);

// Fetch search query if it exists
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Modify the SQL query to include search functionality
$query = "SELECT * FROM book_chapter";

// Add WHERE clause if search query exists
if (!empty($search)) {
    $query .= " WHERE ISSB LIKE '%$search%' OR TITLE LIKE '%$search%' OR VOLUME LIKE '%$search%' OR PAGE_NO LIKE '%$search%' OR NATURE_OF_INDEX LIKE '%$search%' OR YEAR LIKE '%$search%'";
}

// Execute the modified query
$result = $conn->query($query) or die($conn->error);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Chapters</title>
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

<h2>Book Chapters</h2>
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
<form action="book_chapter.php" method="GET" class="search-form">
    <input type="text" name="search" placeholder="Search..." class="search-input" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit" class="search-button">Search</button>
    <?php if (!empty($search)): ?>
        <a href="book_chapter.php" class="clear-search">Clear Search</a>
    <?php endif; ?>
</form>

<!-- Book Chapter Form -->
<form action="book_chapter.php" method="POST">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
    <input type="text" name="ISSB" placeholder="ISSB" value="<?php echo htmlspecialchars($issb); ?>">
    <input type="text" name="Title" placeholder="Title" value="<?php echo htmlspecialchars($title); ?>">
    <input type="number" name="Volume" placeholder="Volume" value="<?php echo htmlspecialchars($volume); ?>">
    <input type="text" name="PAGE_NO" placeholder="Page No" value="<?php echo htmlspecialchars($pageNo); ?>">
    <input type="text" name="NATURE_OF_INDEX" placeholder="Nature of Index" value="<?php echo htmlspecialchars($natureOfIndex); ?>">
    <input type="number" name="year" placeholder="Year" value="<?php echo htmlspecialchars($year); ?>">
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

<!-- Book Chapters Table -->
<table>
    <thead>
    <tr>
        <th>ISSB</th>
        <th>Title</th>
        <th>Volume</th>
        <th>Page No</th>
        <th>Nature of Index</th>
        <th>Year</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['ISSB']); ?></td>
            <td><?php echo htmlspecialchars($row['TITLE']); ?></td>
            <td><?php echo htmlspecialchars($row['VOLUME']); ?></td>
            <td><?php echo htmlspecialchars($row['PAGE_NO']); ?></td>
            <td><?php echo htmlspecialchars($row['NATURE_OF_INDEX']); ?></td>
            <td><?php echo htmlspecialchars($row['YEAR']); ?></td>
            <td>
                <a href="book_chapter.php?delete=<?php echo urlencode($row['TITLE']); ?>" class="delete" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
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
