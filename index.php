<?php
include_once 'db.php';

// Check if session is not active, then start the session
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

$title = '';
$type = '';
$publisher = '';
$year = '';
$issn = '';
$doi = '';
$isbn = '';
$author1 = '';
$author2 = '';
$author3 = '';
$author4 = '';
$author5 = '';
$index = '';
$volume = '';
$issue = '';
$pageNo = '';
$update = false;
$id = 0;

if (isset($_POST['save'])) {
    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO publication (Title, TYPE, `Name of PUBLISHER`, year, ISSN_NO, DOI, ISBN_NO, AUTHOR_1, AUTHOR_2, AUTHOR_3, AUTHOR_4, AUTHOR_5, `Index`, `VOLUME`, ISSUE, PAGE_NO) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssssssss", $title, $type, $publisher, $year, $issn, $doi, $isbn, $author1, $author2, $author3, $author4, $author5, $index, $volume, $issue, $pageNo);

    $title = $_POST['Title'];
    $type = $_POST['TYPE'];
    $publisher = $_POST['Name of PUBLISHER'];
    $year = $_POST['year'];
    $issn = $_POST['ISSN_NO'];
    $doi = $_POST['DOI'];
    $isbn = $_POST['ISBN_NO'];
    $author1 = $_POST['AUTHOR_1'];
    $author2 = $_POST['AUTHOR_2'];
    $author3 = $_POST['AUTHOR_3'];
    $author4 = $_POST['AUTHOR_4'];
    $author5 = $_POST['AUTHOR_5'];
    $index = $_POST['Index'];
    $volume = $_POST['VOLUME'];
    $issue = $_POST['ISSUE'];
    $pageNo = $_POST['PAGE_NO'];

    $stmt->execute();

    $_SESSION['message'] = "Record has been saved!";
    $_SESSION['msg_type'] = "success";

    header('location: index.php');
}

if (isset($_GET['delete'])) {
    $title = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM publication WHERE Title=?");
    $stmt->bind_param("s", $title);
    $stmt->execute();

    $_SESSION['message'] = "Record has been deleted!";
    $_SESSION['msg_type'] = "danger";

    header('location: index.php');
}

if (isset($_GET['edit'])) {
    $title = $_GET['edit'];
    $update = true;
    $stmt = $conn->prepare("SELECT * FROM publication WHERE Title=?");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $id = $row['id'];
        $title = $row['Title'];
        $type = $row['TYPE'];
        $publisher = $row['Name of PUBLISHER'];
        $year = $row['year'];
        $issn = $row['ISSN_NO'];
        $doi = $row['DOI'];
        $isbn = $row['ISBN_NO'];
        $author1 = $row['AUTHOR_1'];
        $author2 = $row['AUTHOR_2'];
        $author3 = $row['AUTHOR_3'];
        $author4 = $row['AUTHOR_4'];
        $author5 = $row['AUTHOR_5'];
        $index = $row['Index'];
        $volume = $row['VOLUME'];
        $issue = $row['ISSUE'];
        $pageNo = $row['PAGE_NO'];
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['Title'];
    $type = $_POST['TYPE'];
    $publisher = $_POST['Name of PUBLISHER'];
    $year = $_POST['year'];
    $issn = $_POST['ISSN_NO'];
    $doi = $_POST['DOI'];
    $isbn = $_POST['ISBN_NO'];
    $author1 = $_POST['AUTHOR_1'];
    $author2 = $_POST['AUTHOR_2'];
    $author3 = $_POST['AUTHOR_3'];
    $author4 = $_POST['AUTHOR_4'];
    $author5 = $_POST['AUTHOR_5'];
    $index = $_POST['Index'];
    $volume = $_POST['VOLUME'];
    $issue = $_POST['ISSUE'];
    $pageNo = $_POST['PAGE_NO'];

    $stmt = $conn->prepare("UPDATE publication SET Title=?, TYPE=?, `Name of PUBLISHER`=?, year=?, ISSN_NO=?, DOI=?, ISBN_NO=?, AUTHOR_1=?, AUTHOR_2=?, AUTHOR_3=?, AUTHOR_4=?, AUTHOR_5=?, `Index`=?, VOLUME=?, ISSUE=?, PAGE_NO=? WHERE id=?");
    $stmt->bind_param("ssssssssssssssssi", $title, $type, $publisher, $year, $issn, $doi, $isbn, $author1, $author2, $author3, $author4, $author5, $index, $volume, $issue, $pageNo, $id);
    $stmt->execute();

    $_SESSION['message'] = "Record has been updated!";
    $_SESSION['msg_type'] = "warning";

    header('location: index.php');
}

$result = $conn->query("SELECT * FROM publication") or die($conn->error);

// Fetch search query if it exists
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Modify the SQL query to include search functionality
$query = "SELECT * FROM publication";

// Add WHERE clause if search query exists
if (!empty($search)) {
    $query .= " WHERE Title LIKE '%$search%' OR year LIKE '%$search%' OR AUTHOR_1 LIKE '%$search%' OR AUTHOR_2 LIKE '%$search%' OR AUTHOR_3 LIKE '%$search%' OR AUTHOR_4 LIKE '%$search%' OR AUTHOR_5 LIKE '%$search%'";
}

// Execute the modified query
$result = $conn->query($query) or die($conn->error);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Research & publication</title>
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

<h2>all publication</h2>

<!-- Search Bar -->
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
<form action="index.php" method="GET" class="search-form">
    <input type="text" name="search" placeholder="Search..." class="search-input" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit" class="search-button">Search</button>
    <?php if (!empty($search)): ?>
        <a href="index.php" class="clear-search">Clear Search</a>
    <?php endif; ?>
</form>

<!-- Publication Form -->
<form action="index.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <input type="text" name="Title" placeholder="Title" value="<?php echo $title; ?>">
    <input type="text" name="TYPE" placeholder="Type" value="<?php echo $type; ?>">
    <input type="text" name="Name of PUBLISHER" placeholder="Publisher" value="<?php echo $publisher; ?>">
    <input type="text" name="year" placeholder="Year" value="<?php echo $year; ?>">
    <input type="text" name="ISSN_NO" placeholder="ISSN" value="<?php echo $issn; ?>">
    <input type="text" name="DOI" placeholder="DOI" value="<?php echo $doi; ?>">
    <input type="text" name="ISBN_NO" placeholder="ISBN" value="<?php echo $isbn; ?>">
    <input type="text" name="AUTHOR_1" placeholder="Author 1" value="<?php echo $author1; ?>">
    <input type="text" name="AUTHOR_2" placeholder="Author 2" value="<?php echo $author2; ?>">
    <input type="text" name="AUTHOR_3" placeholder="Author 3" value="<?php echo $author3; ?>">
    <input type="text" name="AUTHOR_4" placeholder="Author 4" value="<?php echo $author4; ?>">
    <input type="text" name="AUTHOR_5" placeholder="Author 5" value="<?php echo $author5; ?>">
    <input type="text" name="Index" placeholder="Index" value="<?php echo $index; ?>">
    <input type="text" name="VOLUME" placeholder="Volume" value="<?php echo $volume; ?>">
    <input type="text" name="ISSUE" placeholder="Issue" value="<?php echo $issue; ?>">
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


<!-- Publications Table -->
<table>
    <thead>
    <tr>
        <th>Title</th>
        <th>Type</th>
        <th>Publisher</th>
        <th>Year</th>
        <th>ISSN</th>
        <th>DOI</th>
        <th>ISBN</th>
        <th>Authors</th>
        <th>Index</th>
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
            <td><?php echo htmlspecialchars($row['TYPE']); ?></td>
            <td><?php echo htmlspecialchars($row['Name of PUBLISHER']); ?></td>
            <td><?php echo htmlspecialchars($row['year']); ?></td>
            <td><?php echo htmlspecialchars($row['ISSN_NO']); ?></td>
            <td><?php echo htmlspecialchars($row['DOI']); ?></td>
            <td><?php echo htmlspecialchars($row['ISBN_NO']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_1'] . ', ' . $row['AUTHOR_2'] . ', ' . $row['AUTHOR_3'] . ', ' . $row['AUTHOR_4'] . ', ' . $row['AUTHOR_5']); ?></td>
            <td><?php echo htmlspecialchars($row['Index']); ?></td>
            <td><?php echo htmlspecialchars($row['VOLUME']); ?></td>
            <td><?php echo htmlspecialchars($row['ISSUE']); ?></td>
            <td><?php echo htmlspecialchars($row['PAGE_NO']); ?></td>
            <td>
                <a href="index.php?delete=<?php echo urlencode($row['Title']); ?>" class="delete" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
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
