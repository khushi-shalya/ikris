<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $article['title']; ?> - iKris Pharmaceuticals</title>
    <meta name="description" content="<?php echo $article['meta_description']; ?>">
    <meta name="keywords" content="<?php echo $article['meta_keywords']; ?>">
</head>

<body>

    <h1><?php echo $article['title']; ?></h1>
    <p><strong>Category:</strong> <?php echo ucfirst($article['category']); ?></p>
    <p><em>Published on:</em> <?php echo date('d M Y', strtotime($article['created_at'])); ?></p>

    <div>
        <?php echo $article['content']; ?>
    </div>

</body>

</html>