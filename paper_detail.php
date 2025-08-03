<?php
include_once 'db.php';

// Check if session is not active, then start the session
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

$title = '';
$year = '';
$author1 = '';
$author2 = '';
$author3 = '';
$author4 = '';
$author5 = '';
$volume = '';
$issue = '';
$pageNo = '';
$update = false;
$id = 0;

if (isset($_POST['save'])) {
    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO paper_detail (Title, year, AUTHOR_1, AUTHOR_2, AUTHOR_3, AUTHOR_4, AUTHOR_5, VOLUME, ISSUE, PAGE_NO) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sdssssssss", $title, $year, $author1, $author2, $author3, $author4, $author5, $volume, $issue, $pageNo);

    $title = $_POST['Title'];
    $year = $_POST['Year'];
    $author1 = $_POST['AUTHOR_1'];
    $author2 = $_POST['AUTHOR_2'];
    $author3 = $_POST['AUTHOR_3'];
    $author4 = $_POST['AUTHOR_4'];
    $author5 = $_POST['AUTHOR_5'];
    $volume = $_POST['Volume'];
    $issue = $_POST['Issue'];
    $pageNo = $_POST['PAGE_NO'];

    $stmt->execute();

    $_SESSION['message'] = "Record has been saved!";
    $_SESSION['msg_type'] = "success";

    header('location: paper_detail.php');
}

if (isset($_GET['delete'])) {
    $title = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM paper_detail WHERE Title=?");
    $stmt->bind_param("s", $title);
    $stmt->execute();

    $_SESSION['message'] = "Record has been deleted!";
    $_SESSION['msg_type'] = "danger";

    header('location: paper_detail.php');
}

if (isset($_GET['edit'])) {
    $title = $_GET['edit'];
    $update = true;
    $stmt = $conn->prepare("SELECT * FROM paper_detail WHERE Title=?");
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
        $volume = $row['VOLUME'];
        $issue = $row['ISSUE'];
        $pageNo = $row['PAGE_NO'];
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['Title'];
    $year = $_POST['Year'];
    $author1 = $_POST['AUTHOR_1'];
    $author2 = $_POST['AUTHOR_2'];
    $author3 = $_POST['AUTHOR_3'];
    $author4 = $_POST['AUTHOR_4'];
    $author5 = $_POST['AUTHOR_5'];
    $volume = $_POST['Volume'];
    $issue = $_POST['Issue'];
    $pageNo = $_POST['PAGE_NO'];

    $stmt = $conn->prepare("UPDATE paper_detail SET Title=?, year=?, AUTHOR_1=?, AUTHOR_2=?, AUTHOR_3=?, AUTHOR_4=?, AUTHOR_5=?, VOLUME=?, ISSUE=?, PAGE_NO=? WHERE id=?");
    $stmt->bind_param("ssssssssssi", $title, $year, $author1, $author2, $author3, $author4, $author5, $volume, $issue, $pageNo, $id);
    $stmt->execute();

    $_SESSION['message'] = "Record has been updated!";
    $_SESSION['msg_type'] = "warning";

    header('location: paper_detail.php');
}

// Check if a search query is present
if (isset($_GET['search'])) {
    // Process the search query
    $search = $_GET['search'];
    $search_term = "%$search%";
    $stmt = $conn->prepare("SELECT * FROM paper_detail WHERE Title LIKE ? OR year LIKE ? OR AUTHOR_1 LIKE ? OR AUTHOR_2 LIKE ? OR AUTHOR_3 LIKE ? OR AUTHOR_4 LIKE ? OR AUTHOR_5 LIKE ?");
    $stmt->bind_param("sssssss", $search_term, $search_term, $search_term, $search_term, $search_term, $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // If no search query, display all records
    $result = $conn->query("SELECT * FROM paper_detail") or die($conn->error);
}

// Check if clear search option is clicked
if (isset($_GET['clear-search'])) {
    // Redirect to paper_detail.php without the search query
    header("Location: paper_detail.php");
    exit();
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Paper Detail</title>
    <link rel="stylesheet" href="styles.css">
</head>
<style>  #navbar {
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
        #researchTitle {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    display: flex;
    margin-top: 120px;
    justify-content: center;
    background-color: rgb(88, 215, 122);
    font-weight: bold;
    padding: 80px; /* Increased padding */
    border-radius: 10px; /* Rounded corners */
    /* CSS styles for the search form */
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

<h2>Paper Detail</h2>
<div id="navbar">
<a href="webapp.html?table=home">home</a>
        <a href="index.php?table=publication">All Publications</a>
        <a href="conference.php?table=conference">Conference</a>
        <a href="journal.php?table=journal">Journal Paper</a>
        <a href="author.php?table=author_detail">Author Detail</a>
        <a href="book_chapter.php?table=book_chapter">Book Chapter</a>
        <a href="paper_detail.php?table=paper_detail">Paper Detail</a>
    </div>
<!-- Modify the HTML Form to include a clear search button -->
<div class="button">
<form action="paper_detail.php" method="GET" class="search-form">
    <input type="text" name="search" placeholder="Search..." class="search-input">
    <button type="submit" class="search-button">Search</button>
    <?php if (isset($_GET['search'])): ?>
        <button type="submit" class="clear-search">Clear Search</button>
    <?php endif; ?>
</form>
    </div>



<!-- Paper Detail Form -->
<form action="paper_detail.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <input type="text" name="Title" placeholder="Title" value="<?php echo $title; ?>">
    <input type="number" name="Year" placeholder="Year" value="<?php echo $year; ?>">
    <input type="text" name="AUTHOR_1" placeholder="Author 1" value="<?php echo $author1; ?>">
    <input type="text" name="AUTHOR_2" placeholder="Author 2" value="<?php echo $author2; ?>">
    <input type="text" name="AUTHOR_3" placeholder="Author 3" value="<?php echo $author3; ?>">
    <input type="text" name="AUTHOR_4" placeholder="Author 4" value="<?php echo $author4; ?>">
    <input type="text" name="AUTHOR_5" placeholder="Author 5" value="<?php echo $author5; ?>">
    <input type="number" name="Volume" placeholder="Volume" value="<?php echo $volume; ?>">
    <input type="text" name="Issue" placeholder="Issue" value="<?php echo $issue; ?>">
    <input type="text" name="PAGE_NO" placeholder="Page No" value="<?php echo $pageNo; ?>">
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

<!-- Paper Detail Table -->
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
        <th>Volume</th>
        <th>Issue</th>
        <th>Page No</th>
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
            <td><?php echo htmlspecialchars($row['VOLUME']); ?></td>
            <td><?php echo htmlspecialchars($row['ISSUE']); ?></td>
            <td><?php echo htmlspecialchars($row['PAGE_NO']); ?></td>
            <td>
                <a href="paper_detail.php?delete=<?php echo urlencode($row['Title']); ?>" class="delete" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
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
