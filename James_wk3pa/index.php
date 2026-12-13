  
 
<?php 
// Name: Zion James 
// Assignment: 3.4 Performance Assessment 
//Details: This php file has an application through interacting 
//with the MySQL.
// Connect to the database 
$conn = new mysqli("localhost", "ecpi_user", '', "sdc310_wk3pa"); 
//Personal information fields defined
$persfields = [ 
    "Name" => "Name", 
    "DateOfBirth" => "Date of Birth", 
    "FavoriteColor" => "Favorite Color", 
    "FavoritePlaceToVisits" => "Favorite Place To Visit", 
    "NickName" => "Nickname" 
]; 
//Info submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $id = (int)($_POST["Personal_Id"] ?? 0); 
    $values = []; 
    foreach ($persfields as $field => $label) 
        $values[] = $_POST[$field] ?? ""; 
    // Add personal information 
    if (isset($_POST["add"])) { 
        $sqlstate = $conn->prepare("INSERT INTO personal_info 
            (Name, DateOfBirth, FavoriteColor, FavoritePlaceToVisits, NickName) 
            VALUES (?, ?, ?, ?, ?)"); 
        $sqlstate->bind_param("sssss", ...$values); 
    } 
    //Updating personal info
    elseif (isset($_POST["update"])) { 
        $sqlstate = $conn->prepare("UPDATE personal_info SET 
            Name=?, DateOfBirth=?, FavoriteColor=?, 
            FavoritePlaceToVisits=?, NickName=? WHERE Personal_Id=?"); 
        $values[] = $id; 
        $sqlstate->bind_param("sssssi", ...$values); 
    } 
    //Deleting all personal info 
    elseif (isset($_POST["delete"])) { 
        $sqlstate = $conn->prepare("DELETE FROM personal_info WHERE Personal_Id=?"); 
        $sqlstate->bind_param("i", $id); 
    } 
    //Executing changes and refresh page 
    if (isset($sqlstate)) $sqlstate->execute(); 
    header("Location: index.php"); 
    exit; 
} 
//Gathering database records 
$records = $conn->query("SELECT * FROM personal_info"); 
?> 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Zion James Wk 3 Performance Assessment</title> 
</head> 
<body>
<h1>Zion James Wk 3 Performance Assessment</h1> 
<!--Adding personal info form --> 
<form method="post"> 
    <?php foreach ($persfields as $field => $label): ?> 
        <?= $label ?>: 
        <input name="<?= $field ?>" required 
               type="<?= $field == "DateOfBirth" ? "date" : "text" ?>"> 
        <br><br> 
    <?php endforeach; ?> 
    <button name="add">Add</button> 
</form> 
<h2>Personal Information</h2> 
<!-- Display database records --> 
<table border="1" cellpadding="5"> 
    <tr> 
        <th>ID</th> 
        <?php foreach ($persfields as $label): ?> 
            <th><?= $label ?></th> 
        <?php endforeach; ?> 
        <th>Actions</th> 
    </tr> 
    <!-- Editable records with update and delete buttons --> 
    <?php while ($record = $records->fetch_assoc()): ?> 
        <tr> 
            <td><?= $record["Personal_Id"] ?></td> 
            <?php foreach ($persfields as $field => $label): ?> 
                <td> 
                    <input name="<?= $field ?>" 
                           form="r<?= $record["Personal_Id"] ?>" 
                           type="<?= $field == "DateOfBirth" ? "date" : "text" ?>" 
                           value="<?= htmlspecialchars($record[$field]) ?>" required> 
                </td> 
            <?php endforeach; ?> 
            <td> 
                <form method="post" id="r<?= $record["Personal_Id"] ?>"> 
                    <input type="hidden" name="Personal_Id" 
                           value="<?= $record["Personal_Id"] ?>"> 
                    <button name="update">Update</button> 
                    <button name="delete" formnovalidate>Delete</button> 
                </form> 
            </td> 
        </tr> 
    <?php endwhile; ?> 
</table> 
</body> 
</html> 
<?php 
// Close database connection 
$conn->close(); 
?> 