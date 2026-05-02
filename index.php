<?php include("layouts/header.php"); ?>

<?php include("layouts/sidebar.php"); ?>

<div style="margin-left:220px;">


<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if($page == "home"){
    include("pages/home.php");
}
elseif($page == "about"){
    include("pages/about.php");
}
elseif($page == "contact"){
    include("pages/contact.php");
}
else{
    echo "Page not found";
}
?>

</div>

<?php include("layouts/footer.php"); ?>