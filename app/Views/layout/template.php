<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?= $this->include("layout/assets-bw"); ?>
    <?= $this->include("layout/assets-css"); ?>
</head>
<body>
    <?= $this->include("layout/navbar"); ?>
    <div class="container-fluid">
        <?= $this->renderSection("content"); ?>
    </div>
    <?= $this->include("layout/assets-js") ?>
</body>
</html>