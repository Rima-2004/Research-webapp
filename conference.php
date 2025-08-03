<?php
include_once 'db.php';

// Check if session is not active, then start the session
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

$title = '';
$type = '';
$conference_name = '';
$year = '';
$issn = '';
$place_of_conference = '';
$doc = '';
$doi = '';
$isbn_no = '';
$dop = '';
$author1 = '';
$author2 = '';
$author3 = '';
$nature_of_index = '';
$author4 = '';
$author5 = '';
$update = false;
$id = 0;

if (isset($_POST['save'])) {
    $stmt = $conn->prepare("INSERT INTO conference (Title, TYPE, conference_name, year, ISSN_NO, PLACE_OF_CONFERENCE, DOC, DOI, ISBN_NO, DOP, AUTHOR_1, AUTHOR_2, AUTHOR_3, `Nature of Index`, AUTHOR_4, AUTHOR_5) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssssssss", $title, $type, $conference_name, $year, $issn, $place_of_conference, $doc, $doi, $isbn_no, $dop, $author1, $author2, $author3, $nature_of_index, $author4, $author5);

    $title = $_POST['Title'];
    $type = $_POST['TYPE'];
    $conference_name = $_POST['conference_name'];
    $year = $_POST['year'];
    $issn = $_POST['ISSN_NO'];
    $place_of_conference = $_POST['PLACE_OF_CONFERENCE'];
    $doc = $_POST['DOC'];
    $doi = $_POST['DOI'];
    $isbn_no = $_POST['ISBN_NO'];
    $dop = $_POST['DOP'];
    $author1 = $_POST['AUTHOR_1'];
    $author2 = $_POST['AUTHOR_2'];
    $author3 = $_POST['AUTHOR_3'];
    $nature_of_index = $_POST['Nature_of_Index'];
    $author4 = $_POST['AUTHOR_4'];
    $author5 = $_POST['AUTHOR_5'];

    $stmt->execute();

    $_SESSION['message'] = "Record has been saved!";
    $_SESSION['msg_type'] = "success";

    header('location: conference.php');
}

if (isset($_GET['delete'])) {
    $title = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM conference WHERE Title=?");
    $stmt->bind_param("s", $title);
    $stmt->execute();

    $_SESSION['message'] = "Record has been deleted!";
    $_SESSION['msg_type'] = "danger";

    header('location: conference.php');
}

if (isset($_GET['edit'])) {
    $title = $_GET['edit'];
    $update = true;
    $stmt = $conn->prepare("SELECT * FROM conference WHERE Title=?");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $id = $row['id'];
        $title = $row['Title'];
        $type = $row['TYPE'];
        $conference_name = $row['conference_name'];
        $year = $row['year'];
        $issn = $row['ISSN_NO'];
        $place_of_conference = $row['PLACE_OF_CONFERENCE'];
        $doc = $row['DOC'];
        $doi = $row['DOI'];
        $isbn_no = $row['ISBN_NO'];
        $dop = $row['DOP'];
        $author1 = $row['AUTHOR_1'];
        $author2 = $row['AUTHOR_2'];
        $author3 = $row['AUTHOR_3'];
        $nature_of_index = $row['Nature of Index'];
        $author4 = $row['AUTHOR_4'];
        $author5 = $row['AUTHOR_5'];
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['Title'];
    $type = $_POST['TYPE'];
    $conference_name = $_POST['conference_name'];
    $year = $_POST['year'];
    $issn = $_POST['ISSN_NO'];
    $place_of_conference = $_POST['PLACE_OF_CONFERENCE'];
    $doc = $_POST['DOC'];
    $doi = $_POST['DOI'];
    $isbn_no = $_POST['ISBN_NO'];
    $dop = $_POST['DOP'];
    $author1 = $_POST['AUTHOR_1'];
    $author2 = $_POST['AUTHOR_2'];
    $author3 = $_POST['AUTHOR_3'];
    $nature_of_index = $_POST['Nature_of_Index'];
    $author4 = $_POST['AUTHOR_4'];
    $author5 = $_POST['AUTHOR_5'];

    $stmt = $conn->prepare("UPDATE conference SET Title=?, TYPE=?, conference_name=?, year=?, ISSN_NO=?, PLACE_OF_CONFERENCE=?, DOC=?, DOI=?, ISBN_NO=?, DOP=?, AUTHOR_1=?, AUTHOR_2=?, AUTHOR_3=?, `Nature of Index`=?, AUTHOR_4=?, AUTHOR_5=? WHERE id=?");
    $stmt->bind_param("ssssssssssssssssi", $title, $type, $conference_name, $year, $issn, $place_of_conference, $doc, $doi, $isbn_no, $dop, $author1, $author2, $author3, $nature_of_index, $author4, $author5, $id);
    $stmt->execute();

    $_SESSION['message'] = "Record has been updated!";
    $_SESSION['msg_type'] = "warning";

    header('location: conference.php');
}

$result = $conn->query("SELECT * FROM conference") or die($conn->error);

// Fetch search query if it exists
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Modify the SQL query to include search functionality
$query = "SELECT * FROM conference";

// Add WHERE clause if search query exists
if (!empty($search)) {
    $query .= " WHERE Title LIKE '%$search%' OR TYPE LIKE '%$search%' OR conference_name LIKE '%$search%' OR year LIKE '%$search%' OR ISSN_NO LIKE '%$search%' OR PLACE_OF_CONFERENCE LIKE '%$search%' OR DOC LIKE '%$search%' OR DOI LIKE '%$search%' OR ISBN_NO LIKE '%$search%' OR DOP LIKE '%$search%' OR AUTHOR_1 LIKE '%$search%' OR AUTHOR_2 LIKE '%$search%' OR AUTHOR_3 LIKE '%$search%' OR `Nature of Index` LIKE '%$search%' OR AUTHOR_4 LIKE '%$search%' OR AUTHOR_5 LIKE '%$search%'";
}

// Execute the modified query
$result = $conn->query($query) or die($conn->error);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Conference</title>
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

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    th {
        background-color: #f2f2f2;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #ddd;
    }

    .msg {
        margin: 20px 0;
        padding: 10px;
        border-radius: 5px;
        text-align: center;
    }

    .msg.success {
        background-color: #d4edda;
        color: #155724;
    }

    .msg.warning {
        background-color: #fff3cd;
        color: #856404;
    }

    .msg.danger {
        background-color: #f8d7da;
        color: #721c24;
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

<h2>Conference</h2>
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
<form action="conference.php" method="GET" class="search-form">
    <input type="text" name="search" placeholder="Search..." class="search-input" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit" class="search-button">Search</button>
    <?php if (!empty($search)): ?>
        <a href="conference.php" class="clear-search">Clear Search</a>
    <?php endif; ?>
</form>


<!-- Conference Form -->
<form action="conference.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <input type="text" name="Title" placeholder="Title" value="<?php echo htmlspecialchars($title); ?>">
    <input type="text" name="TYPE" placeholder="Type" value="<?php echo htmlspecialchars($type); ?>">
    <input type="text" name="conference_name" placeholder="Conference Name" value="<?php echo htmlspecialchars($conference_name); ?>">
    <input type="text" name="year" placeholder="Year" value="<?php echo htmlspecialchars($year); ?>">
    <input type="text" name="ISSN_NO" placeholder="ISSN" value="<?php echo htmlspecialchars($issn); ?>">
    <input type="text" name="PLACE_OF_CONFERENCE" placeholder="Place of Conference" value="<?php echo htmlspecialchars($place_of_conference); ?>">
    <input type="text" name="DOC" placeholder="DOC" value="<?php echo htmlspecialchars($doc); ?>">
    <input type="text" name="DOI" placeholder="DOI" value="<?php echo htmlspecialchars($doi); ?>">
    <input type="text" name="ISBN_NO" placeholder="ISBN" value="<?php echo htmlspecialchars($isbn_no); ?>">
    <input type="text" name="DOP" placeholder="DOP" value="<?php echo htmlspecialchars($dop); ?>">
    <input type="text" name="AUTHOR_1" placeholder="Author 1" value="<?php echo htmlspecialchars($author1); ?>">
    <input type="text" name="AUTHOR_2" placeholder="Author 2" value="<?php echo htmlspecialchars($author2); ?>">
    <input type="text" name="AUTHOR_3" placeholder="Author 3" value="<?php echo htmlspecialchars($author3); ?>">
    <input type="text" name="Nature_of_Index" placeholder="Nature of Index" value="<?php echo htmlspecialchars($nature_of_index); ?>">
    <input type="text" name="AUTHOR_4" placeholder="Author 4" value="<?php echo htmlspecialchars($author4); ?>">
    <input type="text" name="AUTHOR_5" placeholder="Author 5" value="<?php echo htmlspecialchars($author5); ?>">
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

<!-- Conference Table -->
<table>
    <thead>
    <tr>
        <th>Title</th>
        <th>Type</th>
        <th>Conference Name</th>
        <th>Year</th>
        <th>ISSN</th>
        <th>Place of Conference</th>
        <th>DOC</th>
        <th>DOI</th>
        <th>ISBN</th>
        <th>DOP</th>
        <th>Author 1</th>
        <th>Author 2</th>
        <th>Author 3</th>
        <th>Nature of Index</th>
        <th>Author 4</th>
        <th>Author 5</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['Title']); ?></td>
            <td><?php echo htmlspecialchars($row['TYPE']); ?></td>
            <td><?php echo htmlspecialchars($row['conference_name']); ?></td>
            <td><?php echo htmlspecialchars($row['year']); ?></td>
            <td><?php echo htmlspecialchars($row['ISSN_NO']); ?></td>
            <td><?php echo htmlspecialchars($row['PLACE_OF_CONFERENCE']); ?></td>
            <td><?php echo htmlspecialchars($row['DOC']); ?></td>
            <td><?php echo htmlspecialchars($row['DOI']); ?></td>
            <td><?php echo htmlspecialchars($row['ISBN_NO']); ?></td>
            <td><?php echo htmlspecialchars($row['DOP']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_1']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_2']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_3']); ?></td>
            <td><?php echo htmlspecialchars($row['Nature of Index']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_4']); ?></td>
            <td><?php echo htmlspecialchars($row['AUTHOR_5']); ?></td>
            <td>
                <a href="conference.php?delete=<?php echo urlencode($row['Title']); ?>" class="delete" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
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
