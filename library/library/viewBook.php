<?php
    require_once "../classes/book.php";
    $bookObj = new Book();

    $search="";
    $genre="";

    if($_SERVER["REQUEST_METHOD"]=="GET"){
        $search = isset($_GET["search"])? trim(htmlspecialchars($_GET["search"])) : "";
        $genre = isset($_GET["genre"])? trim(htmlspecialchars($_GET["genre"])) : "";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books</title>
    <style>
        table{border-collapse: collapse;}
        tr,td{padding: 5px; }
        .addbookBtn{margin-bottom: 20px; border: 1px solid black; border-radius: 5px;  padding: 5px;}
        .addbookBtn a{text-decoration: none; color:blue;}
        form{margin-bottom: 10px;}
        input[type="search"], select, input[type="submit"]{ border: 1px solid black; border-radius: 5px; padding: 5px;}
        input[type="submit"]{ color: blue; cursor: pointer;}


    </style>
</head>
<body>
    <h1>List of Books</h1>
    <form action="" method="GET">
        <input type="search" name="search" id="search" value="<?= $search ?>" placeholder="Search book...">
        <input type="submit" value="Search">
    </form>
    <form action="" method="GET">
        <select name="genre" id="genre">
            <option value="">>--Select Genre--<</option>
            <option value="history" <?= (isset($_GET["genre"]) && $_GET["genre"]=="history")? "selected":"" ?>>History</option>
            <option value="science" <?= (isset($_GET["genre"]) && $_GET["genre"]=="science")? "selected":"" ?>>Science</option>
            <option value="fiction" <?= (isset($_GET["genre"]) && $_GET["genre"]=="fiction")? "selected":"" ?>>Fiction</option>
        </select>
        <input type="submit" value="Filter">
    </form>

    <button class="addbookBtn"><a href="addBook.php">Add Book</a></button><br>

    <table border="1">
        <tr>
            <td>Book ID</td>
            <td>Book Title</td>
            <td>Book Author</td>
            <td>Book Genre</td>
            <td>Publication Year</td>
        </tr>
  

    <?php  
    $no=1;
    foreach($bookObj->viewBook($search, $genre) as $book){
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $book["title"] ?></td>
        <td><?= $book["author"] ?></td>
        <td><?= $book["genre"] ?></td>
        <td><?= $book["publication_year"] ?></td>
    </tr>
    <?php } ?>
    </table>
</body>
</html>