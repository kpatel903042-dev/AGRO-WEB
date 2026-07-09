<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include("includes/header.php");

$crop = "";
$fertilizer = "";

if(isset($_POST['recommend']))
{
    $soil = $_POST['soil'];
    $season = $_POST['season'];
    $water = $_POST['water'];

    // Crop Recommendation Logic

    if($soil=="Black" && $season=="Kharif")
    {
        $crop = "Cotton";
        $fertilizer = "NPK Fertilizer";
    }

    elseif($soil=="Red" && $season=="Rabi")
    {
        $crop = "Wheat";
        $fertilizer = "Urea + DAP";
    }

    elseif($soil=="Alluvial" && $season=="Kharif")
    {
        $crop = "Rice";
        $fertilizer = "DAP";
    }

    elseif($soil=="Sandy" && $water=="High")
    {
        $crop = "Groundnut";
        $fertilizer = "Organic Compost";
    }

    else
    {
        $crop = "Maize";
        $fertilizer = "Balanced NPK";
    }
}
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3>🌱 Crop Recommendation System</h3>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Soil Type
                    </label>

                    <select
                    name="soil"
                    class="form-control"
                    required>

                        <option value="">
                            Select Soil
                        </option>

                        <option>
                            Black
                        </option>

                        <option>
                            Red
                        </option>

                        <option>
                            Alluvial
                        </option>

                        <option>
                            Sandy
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Season
                    </label>

                    <select name="season" class="form-control">

    <option value="">Select Season</option>

    <option value="Kharif">
        Kharif (Monsoon / Rainy Season)
    </option>

    <option value="Rabi">
        Rabi (Winter Season)
    </option>

    <option value="Zaid">
        Zaid (Summer Season)
    </option>

</select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Water Availability
                    </label>

                    <select
                    name="water"
                    class="form-control"
                    required>

                        <option value="">
                            Select Water Level
                        </option>

                        <option>
                            Low
                        </option>

                        <option>
                            Medium
                        </option>

                        <option>
                            High
                        </option>

                    </select>

                </div>

                <button
                type="submit"
                name="recommend"
                class="btn btn-success">

                Get Recommendation

                </button>

            </form>

            <?php
            if($crop!="")
            {
            ?>

            <div class="alert alert-success mt-4">

                <h4>
                    Recommended Crop:
                    <?php echo $crop; ?>
                </h4>

                <hr>

                <h5>
                    Suggested Fertilizer:
                    <?php echo $fertilizer; ?>
                </h5>

            </div>

            <?php
            }
            ?>

        </div>

    </div>

</div>

<?php include("includes/footer.php"); ?>