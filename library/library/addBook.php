<?php
    require_once "../classes/book.php";
    $bookObj = new Book();

    $book = ["title"=>"", "author"=>"", "genre"=>"", "publication_year"=>""];
    $errors = ["title"=>"", "author"=>"", "genre"=>"", "publication_year"=>""];

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $book["title"]=trim(htmlspecialchars($_POST["title"]));
        $book["author"]=trim(htmlspecialchars($_POST["author"]));
        $book["genre"]=trim(htmlspecialchars($_POST["genre"]));
        $book["publication_year"]=trim(htmlspecialchars($_POST["publication_year"]));

        if(empty($book["title"])){
            $errors["title"] = "Book title is required";
        }
        elseif($bookObj->isBookExist($book["title"])){
            $errors["title"] = "Book title already exists";
        }

        if(empty($book["author"])){
            $errors["author"] = "Book author is required";
        }

        if(empty($book["genre"])){
            $errors["genre"] = "Book genre is required";
        }

        if(empty($book["publication_year"])){
            $errors["publication_year"] = "Book publication year is required";
        }
        elseif($book["publication_year"] > 2025){
            $errors["publication_year"] = "Book publication year must be in the past";
        }

        if(empty(array_filter($errors))){
            $bookObj->title = $book["title"];
            $bookObj->author = $book["author"];
            $bookObj->genre = $book["genre"];
            $bookObj->publication_year = $book["publication_year"];

            if($bookObj->addBook()){
                header("Location: viewBook.php");
            }else{
                echo "Failed to add a book!";
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>

    <style>
        label {display: block;}
        span, .error {color:red; margin:0; font-style: italic; font-size: 12px;}
        input[type="submit"]{ color: blue; cursor: pointer; border: 1px solid black; border-radius: 5px; padding: 5px; margin-top: 5px;}
    </style>
</head>
<body>
    <h1>Add Book</h1>

    <form action="" method="POST">
        <label for="">Field with <span>*</span> is required</label>

        <label for="title">Book Title<span>*</span></label>
        <input type="text"  name="title" id="title" value="<?= $book["title"]?>"><br>
        <p class="error"> <?= $errors["title"] ?></p>

        <label for="author">Book Author<span>*</span></label>
        <input  type="text" name="author" id="author" value="<?= $book["author"]?>"><br>
        <p class="error"> <?= $errors["author"] ?></p>

        <label for="genre">Book Genre<span>*</span></label>
        <select name="genre" id="genre">
            <option value="">>--Select Genre--<</option>
            <option value="history" <?= (isset($book["genre"]) && $book["genre"]=="history")? "selected":"" ?>>History</option>
            <option value="science" <?= (isset($book["genre"]) && $book["genre"]=="science")? "selected":"" ?>>Science</option>
            <option value="fiction" <?= (isset($book["genre"]) && $book["genre"]=="fiction")? "selected":"" ?>>Fiction</option>
        </select><br>
        <p class="error"> <?= $errors["genre"] ?></p>

        <label for="publication_year">Book Publication Year<span>*</span></label>
        <input type="number" name="publication_year" id="publication_year" value="<?= $book["publication_year"]?>">
        <p class="error"> <?= $errors["publication_year"] ?></p>

        <input type="submit" value="Save Book">

    </form>
    
</body>
</html>