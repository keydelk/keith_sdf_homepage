<!DOCTYPE html>
<html lang="en-US">
    <?php
    $title = "Recipe title";
    $date_updated = date("Y-m-d", getlastmod());
    include "christmas-header.php";
    ?>

    <a href="#ingredients">Jump to ingredients</a>
    <!-- MAIN CONTENT HERE -->
    <h2 id="description">Description</h2>
    <p>

    </p>

     <br>
     <h3 id="ingredients">Ingredients</h3>
     <ul>
      <li></li>
     </ul>

     <br>
     <h3 id="directions">Directions</h3>
     <ol>
      <li></li>
     </ol>

    <br>
    <a href="index.php" class="button">&larr; Back to all recipes</a>
  </main>
  <footer>
    <p>Author: Keith Keydel</p>
    <!-- DON'T FORGET TO UPDATE THE DATE (both datetime attribute and display value) -->
    <p>Last Updated: <time datetime="2025-01-06">Month Day, Year</time></p>
    <p>
      Hosting for this site is provided by
      <a target=new href="http://sdf.org">The SDF Public Access UNIX System</a>
    </p>
  </footer>
</body>

</html>
