<?php
include "../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <title> Registration </title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <h1> Registration Form </h1>
        <form method="post" action="">

            <label for="Name"> Name </label>
            <input type="text" id="Name" name="Name" value="<?php echo $Name; ?>">
            <span class="error"> <?php echo $NameError; ?> </span>

            <label for="Email"> Email </label>
            <input type="text" id="Email" name="Email" value="<?php echo $Email; ?>">
            <span class="error"> <?php echo $EmailError; ?> </span>

            <label for="Website"> Website </label>
            <input type="text" id="Website" name="Website" value="<?php echo $Website; ?>">
            <span class="error"> <?php echo $WebsiteError; ?> </span>

            <label for="Comment"> Comment </label>
            <textarea id="Comment" name="Comment" rows="5" cols="40"><?php echo $Comment; ?></textarea>
            <span class="error"> <?php echo $CommentError; ?> </span>

            <label> Gender </label>
            <input type="radio" id="Female" name="Gender" value="Female" <?php if ($Gender == "Female") echo "checked"; ?>>
            <label for="Female"> Female </label>

            <input type="radio" id="Male" name="Gender" value="Male" <?php if ($Gender == "Male") echo "checked"; ?>>
            <label for="Male"> Male </label>

            <input type="radio" id="Other" name="Gender" value="Other" <?php if ($Gender == "Other") echo "checked"; ?>>
            <label for="Other"> Other </label>
            <span class="error"> <?php echo $GenderError; ?> </span>

            <input type="submit" id="submit" value="Register">

        </form>
    </body>
</html>