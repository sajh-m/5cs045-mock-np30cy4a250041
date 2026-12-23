<?php
require 'connect.php';

$sql = "SELECT * FROM exam_books";
$books = $pdo->query($sql);


?>
<html>
<head>
<title>Exam Books</title>
<link rel='stylesheet' href="styles.css">
</head>
<body>

	<h1>Exam Books</h1>

	<form method="POST" action='add.php'>
		<label>Book Name:<input type="text" name="title"></label><br><br>
		<label>Pages:<input type="text" name="pages"></label><br><br>
		<button type="submit">Submit</button>
	</form>

	<div class="card-container">

			<?php foreach ($books as $book): ?>
				<div class="card">

					<label><?= htmlspecialchars($book['bookID'])  ?></label><br>
					<label>Title: <?= htmlspecialchars($book['title'])  ?></label><br>
					<label>Pages: <?= htmlspecialchars($book['pages'])  ?></label><br>

				</div>
			<?php endforeach; ?>			
		
	</div>
</body>
</html>