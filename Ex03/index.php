<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Exercise 03 - Queens, NY</title>

    <!--Google Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Orbitron:wght@400;500;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!--ExternalCSS-->
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <!--Header-->
    <header>

        <!--Logo-->
        <a href="index.php" class="logo-link">
            <img src="images/logo.png" alt="Queens logo" class="logo">
        </a>

        <!--Mobile Menu-->
        <nav class="mobile-menu">

        <button type="button" class="menu-button" aria-label="Open navigation menu">
            ☰ Menu
        </button>

        <ul class="menu-list">
            <li><a href="https://people.rit.edu/~em5694/Homepage/">HOME</a></li>
            <li><a href="https://people.rit.edu/~em5694/Ex02/index.php">Exercise 2</a></li>
            <li><a href="https://www.rit.edu/" target="_blank">RIT</a></li>
            <li>
                <a href="https://www.rit.edu/study/graduate" target="_blank">
                    RIT Graduate Degrees
                </a>
            </li>
        </ul>

    </nav>

    </header>


    <!--Main Content -->
    <main>

        <section class="intro">

            <h1>Queens, New York</h1>

            <p>
                Welcome to my Queens hometown survey! Tell me about your
                experience visiting Queens and some of the places and
                activities you enjoyed.
            </p>

        </section>


        <!--Survey Form -->
        <form action="process.php" method="post" onsubmit="return validateForm();">

            <!--Visitor name-->
            <div class="form-section">

                <label for="visitor-name">Your Name:</label>

                <input
                    type="text"
                    id="visitor-name"
                    name="visitor"
                    maxlength="50"
                    placeholder="Enter your name">

            </div>


            <!--Favorite activity-->
            <fieldset>

                <legend>
                    What activity did you enjoy most in Queens?
                </legend>

                <div class="radio-option">

                    <input
                        type="radio"
                        id="activity-food"
                        name="fplace"
                        value="Trying Queens food">

                    <label for="activity-food">
                        Trying Queens food
                    </label>

                </div>

                <div class="radio-option">

                    <input
                        type="radio"
                        id="activity-parks"
                        name="fplace"
                        value="Visiting parks">

                    <label for="activity-parks">
                        Visiting parks
                    </label>

                </div>

                <div class="radio-option">

                    <input
                        type="radio"
                        id="activity-museums"
                        name="fplace"
                        value="Visiting museums">

                    <label for="activity-museums">
                        Visiting museums
                    </label>

                </div>

                <div class="radio-option">

                    <input
                        type="radio"
                        id="activity-sports"
                        name="fplace"
                        value="Watching sports">

                    <label for="activity-sports">
                        Watching sports
                    </label>

                </div>

            </fieldset>


            <!--Places of Interest-->
            <fieldset>

                <legend>
                    Which Queens locations did you visit?
                </legend>

                <div class="checkbox-option">

                    <input
                        type="checkbox"
                        id="location-flushing"
                        name="locations[]"
                        value="Flushing Meadows Corona Park">

                    <label for="location-flushing">
                        Flushing Meadows Corona Park
                    </label>

                </div>

                <div class="checkbox-option">

                    <input
                        type="checkbox"
                        id="location-citi"
                        name="locations[]"
                        value="Citi Field">

                    <label for="location-citi">
                        Citi Field
                    </label>

                </div>

                <div class="checkbox-option">

                    <input
                        type="checkbox"
                        id="location-astoria"
                        name="locations[]"
                        value="Astoria">

                    <label for="location-astoria">
                        Astoria
                    </label>

                </div>

                <div class="checkbox-option">

                    <input
                        type="checkbox"
                        id="location-rockaway"
                        name="locations[]"
                        value="Rockaway Beach">

                    <label for="location-rockaway">
                        Rockaway Beach
                    </label>

                </div>

                <div class="checkbox-option">

                    <input
                        type="checkbox"
                        id="location-museum"
                        name="locations[]"
                        value="Queens Museum">

                    <label for="location-museum">
                        Queens Museum
                    </label>

                </div>

            </fieldset>


            <!--Group Size-->
            <div class="form-section">

                <label for="group-number">
                    How many people visited Queens with you?
                </label>

                <input
                    type="number"
                    id="group-number"
                    name="groupNum"
                    min="1"
                    max="10"
                    value="1">

            </div>


            <!--Visit Date-->
            <div class="form-section">

                <label for="visit-date">
                    When did you last visit Queens?
                </label>

                <input
                    type="date"
                    id="visit-date"
                    name="vdate">

            </div>


            <!--Rating-->
            <div class="form-section rating-section">

                <label for="rating">
                    How would you rate Queens?
                </label>

                <input
                    type="range"
                    id="rating"
                    name="rating"
                    min="0"
                    max="10"
                    value="5">

                <div class="rating-labels">
                    <span>0</span>
                    <span>5</span>
                    <span>10</span>
                </div>

            </div>


            <!--Multiple Visits-->
            <div class="previous-visit">

                <input
                    type="checkbox"
                    id="multiple-visits"
                    name="multipleVisits"
                    value="Yes">

                <label for="multiple-visits">
                    I have visited Queens, NY multiple times.
                </label>

            </div>


            <!--Submit-->
            <div class="submit-section">

                <input
                    type="submit"
                    value="Submit Survey">

            </div>

        </form>

    </main>


    <!-- Footer -->
    <footer>

        <p>
            Last Updated:
            <?php
                date_default_timezone_set("America/New_York");
                echo date("F j, Y - g:i A");
            ?>
        </p>

        <div class="validators">

            <a href="https://validator.w3.org/nu/?doc=https%3A%2F%2Fpeople.rit.edu%2F~em5694%2FEx03%2Findex.php" target="_blank">
                HTML Validator
            </a>

            <a href="https://jigsaw.w3.org/css-validator/validator?uri=https%3A%2F%2Fpeople.rit.edu%2F%7Eem5694%2FEx03%2Findex.php&profile=css3svg&usermedium=all&warning=1&vextwarning=&lang=en" target="_blank">
                CSS Validator
            </a>

        </div>

    </footer>


    <!-- External JavaScript -->
    <script src="js/script.js"></script>

</body>

</html>