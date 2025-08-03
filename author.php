<?php
include_once 'db.php';

// Check if session is not active, then start the session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Initialize variables
$title = '';
$year = '';
$author1 = '';
$author2 = '';
$author3 = '';
$author4 = '';
$author5 = '';
$email_1 = '';
$email_2 = '';
$email_3 = '';
$clg_1 = '';
$clg_2 = '';
$clg_3 = '';
$update = false;
$id = 0;

if (isset($_POST['save'])) {
    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO author_detail (Title, year, AUTHOR_1, AUTHOR_2, AUTHOR_3, AUTHOR_4, AUTHOR_5, email_1, email_2, email_3, clg_1, clg_2, clg_3) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssssss", $title, $year, $author1, $author2, $author3, $author4, $author5, $email_1, $email_2, $email_3, $clg_1, $clg_2, $clg_3);

    $title = $_POST['Title'];
    $year = $_POST['year'];
    $author1 = $_POST['AUTHOR_1'];
    $author2 = $_POST['AUTHOR_2'];
    $author3 = $_POST['AUTHOR_3'];
    $author4 = $_POST['AUTHOR_4'];
    $author5 = $_POST['AUTHOR_5'];
    $email_1 = $_POST['email_1'];
    $email_2 = $_POST['email_2'];
    $email_3 = $_POST['email_3'];
    $clg_1 = $_POST['clg_1'];
    $clg_2 = $_POST['clg_2'];
    $clg_3 = $_POST['clg_3'];

    $stmt->execute();

    $_SESSION['message'] = "Record has been saved!";
    $_SESSION['msg_type'] = "success";

    header('location: author.php');
}

if (isset($_GET['delete'])) {
    $title = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM author_detail WHERE Title=?");
    $stmt->bind_param("s", $title);
    $stmt->execute();

    $_SESSION['message'] = "Record has been deleted!";
    $_SESSION['msg_type'] = "danger";

    header('location: author.php');
}

if (isset($_GET['edit'])) {
    $title = $_GET['edit'];
    $update = true;
    $stmt = $conn->prepare("SELECT * FROM author_detail WHERE Title=?");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $id = $row['id'];
        $title = $row['Title'];
        $year = $row['year'];
        $author1 = $row['AUTHOR_1'];
        $author2 = $row['AUTHOR_2'];
        $author3 = $row['AUTHOR_3'];
        $author4 = $row['AUTHOR_4'];
        $author5 = $row['AUTHOR_5'];
        $email_1 = $row['email_1'];
        $email_2 = $row['email_2'];
        $email_3 = $row['email_3'];
        $clg_1 = $row['clg_1'];
        $clg_2 = $row['clg_2'];
        $clg_3 = $row['clg_3'];
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['Title'];
    $year = $_POST['year'];
    $author1 = $_POST['AUTHOR_1'];
    $author2 = $_POST['AUTHOR_2'];
    $author3 = $_POST['AUTHOR_3'];
    $author4 = $_POST['AUTHOR_4'];
    $author5 = $_POST['AUTHOR_5'];
    $email_1 = $_POST['email_1'];
    $email_2 = $_POST['email_2'];
    $email_3 = $_POST['email_3'];
    $clg_1 = $_POST['clg_1'];
    $clg_2 = $_POST['clg_2'];
    $clg_3 = $_POST['clg_3'];

    $stmt = $conn->prepare("UPDATE author_detail SET Title=?, year=?, AUTHOR_1=?, AUTHOR_2=?, AUTHOR_3=?, AUTHOR_4=?, AUTHOR_5=?, email_1=?, email_2=?, email_3=?, clg_1=?, clg_2=?, clg_3=? WHERE id=?");
    $stmt->bind_param("ssssssssssssi", $title, $year, $author1, $author2, $author3, $author4, $author5, $email_1, $email_2, $email_3, $clg_1, $clg_2, $clg_3, $id);
    $stmt->execute();

    $_SESSION['message'] = "Record has been updated!";
    $_SESSION['msg_type'] = "warning";

    header('location: author.php');
}

$result = $conn->query("SELECT * FROM author_detail") or die($conn->error);

// Fetch search query if it exists
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Modify the SQL query to include search functionality
$query = "SELECT * FROM author_detail";

// Add WHERE clause if search query exists
if (!empty($search)) {
    $query .= " WHERE Title LIKE '%$search%' OR year LIKE '%$search%' OR AUTHOR_1 LIKE '%$search%' OR AUTHOR_2 LIKE '%$search%' OR AUTHOR_3 LIKE '%$search%' OR AUTHOR_4 LIKE '%$search%' OR AUTHOR_5 LIKE '%$search%' OR email_1 LIKE '%$search%' OR email_2 LIKE '%$search%' OR email_3 LIKE '%$search%' OR clg_1 LIKE '%$search%' OR clg_2 LIKE '%$search%' OR clg_3 LIKE '%$search%'";
}

// Execute the modified query
$result = $conn->query($query) or die($conn->error);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Author Details</title>
    <link rel="stylesheet" href="styles.css">
</head>
<style>
    #navbar {
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between; /* Add space between items */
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
        padding: 15px; /* Increased padding */
        border-radius: 10px; /* Rounded corners */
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

<h2>Author Details</h2>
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
<form action="author.php" method="GET" class="search-form">
    <input type="text" name="search" placeholder="Search..." class="search-input" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit" class="search-button">Search</button>
    <?php if (!empty($search)): ?>
        <a href="author.php" class="clear-search">Clear Search</a>
    <?php endif; ?>
</form>


<!-- Author Details Form -->
<form action="author.php" method="POST">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
    <input type="text" name="Title" placeholder="Title" value="<?php echo htmlspecialchars($title); ?>">
    <input type="number" name="year" placeholder="Year" value="<?php echo htmlspecialchars($year); ?>">
    <input type="text" name="AUTHOR_1" placeholder="Author 1" value="<?php echo htmlspecialchars($author1); ?>">
    <input type="text" name="AUTHOR_2" placeholder="Author 2" value="<?php echo htmlspecialchars($author2); ?>">
    <input type="text" name="AUTHOR_3" placeholder="Author 3" value="<?php echo htmlspecialchars($author3); ?>">
    <input type="text" name="AUTHOR_4" placeholder="Author 4" value="<?php echo htmlspecialchars($author4); ?>">
    <input type="text" name="AUTHOR_5" placeholder="Author 5" value="<?php echo htmlspecialchars($author5); ?>">
    <input type="text" name="email_1" placeholder="Email 1" value="<?php echo htmlspecialchars($email_1); ?>">
    <input type="text" name="email_2" placeholder="Email 2" value="<?php echo htmlspecialchars($email_2); ?>">
    <input type="text" name="email_3" placeholder="Email 3" value="<?php echo htmlspecialchars($email_3); ?>">
    <input type="text" name="clg_1" placeholder="College 1" value="<?php echo htmlspecialchars($clg_1); ?>">
    <input type="text" name="clg_2" placeholder="College 2" value="<?php echo htmlspecialchars($clg_2); ?>">
    <input type="text" name="clg_3" placeholder="College 3" value="<?php echo htmlspecialchars($clg_3); ?>">
    <?php if ($update == true): ?>
        <input type="submit" name="update" value="Update">
    <?php else: ?>
        <input type="submit" name="save" value="Save">
    <?php endif; ?>
</form>

<!-- Session Message Display Area -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="msg <?php echo $_SESSION['msg_type']; ?>">
        <?php
        echo $_SESSION['message'];
        unset($_SESSION['message']);
        ?>
    </div>
<?php endif; ?>

<!-- Author Details Table -->
<table>
    <thead>
    <tr>
        <th>Title</th>
        <th>Year</th>
        <th>Author 1</th>
        <th>Author 2</th>
        <th>Author 3</th>
        <th>Author 4</th>
        <th>Author 5</th>
        <th>Email 1</th>
        <th>Email 2</th>
        <th>Email 3</th>
        <th>College 1</th>
        <th>College 2</th>
        <th>College 3</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['Title']); ?></td>
            <td><?php echo htmlspecialchars($row['year']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_1']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_2']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_3']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_4']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_5']); ?></td>
            <td><?php echo htmlspecialchars($row['email_1']); ?></td>
            <td><?php echo htmlspecialchars($row['email_2']); ?></td>
            <td><?php echo htmlspecialchars($row['email_3']); ?></td>
            <td><?php echo htmlspecialchars($row['clg_1']); ?></td>
            <td><?php echo htmlspecialchars($row['clg_2']); ?></td>
            <td><?php echo htmlspecialchars($row['clg_3']); ?></td>
            <td>
                <a href="author.php?delete=<?php echo urlencode($row['Title']); ?>" class="delete" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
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
