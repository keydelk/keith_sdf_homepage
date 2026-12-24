<!DOCTYPE html>
<html lang="en-US">
    <?php
    $title = "Recipies";
    $date_updated = date("Y-m-d", getlastmod());
    include "christmas-header.php";
    ?>

    <p>A collection of my recipes and family recipes.</p>
    <p>Recipes</p>
    <!-- Add recipies here -->
    <ul>
        <li><a href="/recipes/red-chili.php">Chili</a></li>
        <li><a href="/recipes/keydel-stollen.php">Stollen</a></li>
	    <li><a href="/recipes/swiss-potato-soup.php">Swiss Potato Sausage Soup</a></li>
        <li><a href="/recipes/friday-spaghetti.php">Spaghetti and Meat Sauce</a></li>
        <li><a href="/recipes/baked-potatoes.php">Baked Potatoes</a></li>
    </ul>
    </main>

    <?php include "../footer.php" ?>

</body>

</html>
