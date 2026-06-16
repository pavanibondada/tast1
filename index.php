<?php

$conn = new mysqli("localhost", "root", "", "blog");

if ($conn->connect_error) {
    die("Connection failed");
}

// Delete record
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM posts WHERE id=$id");
}

// Insert record
if(isset($_POST['save'])){
    $title = $_POST['title'];
    $content = $_POST['content'];

    $conn->query("INSERT INTO posts(title,content)
    VALUES('$title','$content')");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog CRUD</title>
</head>
<body>

<h2>Add Post</h2>

<form method="POST">

Title:<br>
<input type="text" name="title"><br><br>

Content:<br>
<textarea name="content"></textarea><br><br>

<input type="submit" name="save" value="Save">

</form>

<hr>

<h2>Posts</h2>

<?php

$result = $conn->query("SELECT * FROM posts");

while($row = $result->fetch_assoc()){

    echo "<h3>".$row['title']."</h3>";

    echo "<p>".$row['content']."</p>";

    echo "<a href='?delete=".$row['id']."'>Delete</a>";

    echo "<hr>";
}

?>

</body>
</html>