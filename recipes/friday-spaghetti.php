<!DOCTYPE html>
<html lang="en-US">
    <?php
    $title = "Spaghetti and Meatsauce";
    $date_updated = date("Y-m-d", getlastmod());
    include "christmas-header.php";
    ?>

    <a href="#ingredients">Jump to ingredients</a>
    <!-- MAIN CONTENT HERE -->

    <h2 id="description">Description</h2>
    <p>
        Jennie and I usually host a family dinner on Friday nights where we invite
        all our relatives in the Denver area. Since we often have 10–12 people
        over for dinner, we're often looking for a recipe that can feed that many.
        The sauce recipe is a variation of Budget Bytes'
        <a href="https://www.budgetbytes.com/the-best-weeknight-pasta-sauce/">
            The Best Weeknight Pasta Sauce
        </a> but with garlic (as spaghetti sauce needs garlic).
    </p>

    <br>
    <h3 id="ingredients">Ingredients</h3>
    <h4>Sauce</h4>
    <ul>
        <li>1 lb ground beef</li>
        <li>1 medium onion - chopped</li>
        <li>3–4 cloves garlic - diced (or more to taste)</li>
        <li>1 tbsp olive oil</li>
        <li>2 28 oz cans of crushed tomatoes</li>
        <li>4 tbsp butter</li>
        <li>2 tsp italian seasoning blend</li>
        <li>salt</li>
        <li>black pepper</li>
    </ul>
    <h4>Pasta</h4>
    <ul>
        <li>2 packages spaghetti or thin spaghetti (16 oz each)</li>
        <li>parmesan cheese (for serving)</li>
    </ul>

    <br>
    <h3 id="directions">Directions</h3>
    <ol>
        <li>In a dutch oven or large pot, heat 1 tbsp of oil over medium heat and add ground beef</li>
        <li>Cook until browned, about 5 minutes.</li>
        <li>Add butter, onion, and garlic. Cook until onion is translucent and garlic fragrent.</li>
        <li>Add crushed tomatoes, 2 tsp italian seasoning, and 1/8 tsp pepper.</li>
        <li>Bring to a low boil, stirring often</li>
        <li>Reduce heat and let simmer for about 30 minutes</li>
        <li>While sauce is simmering, bring a large pot of water (about 5 quarts) to a boil.</li>
        <li>Add about 2 tbsp salt to the water.</li>
        <li>Add spaghetti and cook about 10 minutes until desired firmness.</li>
        <li>Drain spaghetti</li>
        <li>Add about 1 tsp salt to the sauce and stir</li>
        <li>Serve with shredded parmesan</li>
    </ol>

    <br>
    <a href="index.php" class="button">&larr; Back to all recipes</a>
  </main>
  <footer>
      <p>Author: Keith Keydel</p>
      <!-- DON'T FORGET TO UPDATE THE DATE (both datetime attribute and display value) -->
      <p>Last Updated: <time datetime="2026-12-23">December 23, 2026</time></p>
      <p>
          Hosting for this site is provided by
          <a target=new href="http://sdf.org">The SDF Public Access UNIX System</a>
      </p>
  </footer>
</body>

</html>
