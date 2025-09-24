@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

<!-- Hero Section -->

<section class="hero-section">

    <div class="container">

        <img src="{{ $portfolio['profile_image'] }}" alt="{{ $portfolio['name'] }}" class="profile-img">

        <h1 class="display-4 mb-3">{{ $portfolio['name'] }}</h1>

        <h3 class="mb-4">{{ $portfolio['title'] }}</h3>

        <p class="lead mb-4">{{ $portfolio['bio'] }}</p>

    </div>

</section>

<!-- About Section -->

<section id="about" class="section">

    <div class="container">

        <h2 class="section-title">About Me</h2>

        <img src="https://static.vecteezy.com/system/resources/thumbnails/025/282/026/small/stock-of-mix-a-cup-coffee-latte-more-motive-top-view-foodgraphy-generative-ai-photo.jpg" alt="">

        <img src="https://static.vecteezy.com/system/resources/thumbnails/025/282/026/small/stock-of-mix-a-cup-coffee-latte-more-motive-top-view-foodgraphy-generative-ai-photo.jpg" alt="">    

        <img src="https://static.vecteezy.com/system/resources/thumbnails/025/282/026/small/stock-of-mix-a-cup-coffee-latte-more-motive-top-view-foodgraphy-generative-ai-photo.jpg" alt="">

        <h1>Coffee is more than just a beverage; it's a global ritual, a cultural cornerstone, and a daily necessity for millions. Brewed from the roasted seeds of the Coffea plant—primarily Coffea arabica and Coffea canephora (robusta)—coffee offers a rich tapestry of flavors, aromas, and experiences.</h1>
        <!-- About content -->

    </div>

</section>

<!-- Projects Section -->

<section id="projects" class="sectionbg-light">

    <div class="container">

        <h2 class="section-title">TESTIMONIAL</h2>

        <div>
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSStusl3EhruAHoG9CaaXsd9jG8w4pmcmIQcw&s" alt="">
            <p>It's a great experience. The ambiance is very welcoming and charming. Amazing wines, food and service. Staff are extremely knowledgeable and make great recommendations</p>
        </div>
        
        <!-- Projects content -->

    </div>

</section>

<!-- Contact Section -->

<section id="contact" class="contact">

    <div class="container">

        <h2 class="section-title">Contact</h2>

        <?php
$name = $email = $message = "";
$nameErr = $emailErr = $messageErr = $successMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["name"]))) $nameErr = "Name is required";
    else $name = htmlspecialchars(trim($_POST["name"]));

    if (empty(trim($_POST["email"]))) $emailErr = "Email is required";
    elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) $emailErr = "Invalid email format";
    else $email = htmlspecialchars(trim($_POST["email"]));

    if (empty(trim($_POST["message"]))) $messageErr = "Message is required";
    else $message = htmlspecialchars(trim($_POST["message"]));

    if (!$nameErr && !$emailErr && !$messageErr) {
        $to = "your-email@example.com"; // your email here
        $subject = "Contact Form Message from $name";
        $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
        $headers = "From: $email";

        if (mail($to, $subject, $body, $headers)) {
            $successMsg = "Thank you for contacting us!";
            $name = $email = $message = "";
        } else {
            $successMsg = "Sorry, something went wrong.";
        }
    }
}
?>

<?php if ($successMsg): ?>
    <p style="color: green;"><?php echo $successMsg; ?></p>
<?php endif; ?>

<form method="post" action="" style="max-width: 400px;">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $name; ?>">
    <br><small style="color:red;"><?php echo $nameErr; ?></small><br>

    <label>Mobile Number:</label><br>
    <input type="email" name="email" value="<?php echo $email; ?>">
    <br><small style="color:red;"><?php echo $emailErr; ?></small><br>

    <label>Message:</label><br>
    <textarea name="message" rows="4"><?php echo $message; ?></textarea>
    <br><small style="color:red;"><?php echo $messageErr; ?></small><br>

    <button type="submit">Submit</button>
</form>

        
        <!-- Contact content -->

    </div>

</section>

@endsection