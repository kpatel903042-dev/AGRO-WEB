
<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include("includes/header.php");

$answer = "";

if(isset($_POST['ask']))
{
    $question = strtolower(trim($_POST['question']));

    if(strpos($question, "cotton") !== false)
    {
        $answer = "For Cotton Crop: Use NPK fertilizer and maintain proper irrigation.";
    }

    elseif(strpos($question, "wheat") !== false)
    {
        $answer = "For Wheat Crop: Urea and DAP fertilizers are recommended.";
    }

    elseif(strpos($question, "rice") !== false)
    {
        $answer = "For Rice Crop: Maintain water level and use DAP fertilizer.";
    }

    elseif(strpos($question, "yellow leaves") !== false)
    {
        $answer = "Yellow leaves may indicate Nitrogen deficiency. Use Urea fertilizer.";
    }

    elseif(strpos($question, "fertilizer") !== false)
    {
        $answer = "Recommended fertilizers depend on crop type and soil condition.";
    }

    elseif(strpos($question, "soil") !== false)
    {
        $answer = "Please test soil pH and nutrient levels before selecting crops.";
    }

    elseif(strpos($question, "disease") !== false)
    {
        $answer = "Crop disease can be controlled using suitable pesticides and proper monitoring.";
    }

    else
    {
        $answer = "Sorry, I couldn't understand your question. Please provide more details.";
    }
}
?>

<div class="container mt-4">
    

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h3>🤖 Farmer Assistant</h3>

        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Ask Your Farming Question
                    </label>

                    <textarea
                    name="question"
                    class="form-control"
                    rows="5"
                    placeholder="Example: Which fertilizer should I use for cotton?"
                    required></textarea>

                </div>

                <button
                type="submit"
                name="ask"
                class="btn btn-success">

                Ask Assistant

                </button>

            </form>

            <?php if($answer!=""){ ?>

<div class="card mt-4 border-success shadow">
    <div class="card-header bg-success text-white">
        🤖 Assistant Response
    </div>

    <div class="card-body">
        <p class="mb-0">
            <?php echo $answer; ?>
        </p>
    </div>
</div>

<?php } ?>

        </div>

    </div>

</div>

<?php include("includes/footer.php"); ?>