<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="home.css" />
    <title>About Us | Blue Sky</title>
    <style>
        .header__container img {
    max-width: 500px; /* Adjust as needed */
    height: auto;
    display: block;
    margin: 0 auto;
}

.plan__grid img {
    max-width: 1    00px; /* Adjust as needed */
    height: 20px;
    border-radius: 8px;
}
</style>
</head>
<body>
    <?php include '../MainPage/navbar.php'; // Adjust the path if navbar.php is in a different directory ?>

    <!-- Header Section -->
    <header class="section__container header__container">
        <h1 class="section__header">About Blue Sky</h1>
        <img src="../MainPage/assets/kathamandu.jpg" alt="A scenic view of a blue sky" />
    </header>

    <!-- About Us Content Section -->
    <section class="section__container booking__container">
        <h2 class="section__header">Who We Are</h2>
        <p>
            Welcome to Blue Sky, your trusted partner in flight reservations. At Blue Sky, we are dedicated to providing you with a seamless and hassle-free experience when booking your flights. Whether you're traveling for business or leisure, we are here to ensure that your journey is as smooth as possible.
        </p>

        <h2 class="section__header">Our Mission</h2>
        <p>
            Our mission is to make air travel accessible and convenient for everyone. We strive to offer the best prices, a wide range of flight options, and exceptional customer service. Our goal is to be your go-to platform for all your flight reservation needs.
        </p>

        <h2 class="section__header">Why Choose Blue Sky?</h2>
        <div class="plan__grid">
            <div class="plan__content">
                <span class="number">01</span>
                <h4>Competitive Prices</h4>
                <p>
                    We offer some of the best deals on flights, ensuring you get the most value for your money.
                </p>
            </div>
            <div class="plan__content">
                <span class="number">02</span>
                <h4>Wide Selection</h4>
                <p>
                    With access to a vast network of airlines, we provide a wide range of flight options to suit your needs.
                </p>
            </div>
            <div class="plan__content">
                <span class="number">03</span>
                <h4>User-Friendly Platform</h4>
                <p>
                    Our easy-to-use website and mobile app make booking flights a breeze.
                </p>
            </div>
            <div class="plan__content">
                <span class="number">04</span>
                <h4>24/7 Customer Support</h4>
                <p>
                    Our dedicated support team is available around the clock to assist you with any queries or issues.
                </p>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="section__container plan__container">
        <p class="subheader">OUR TEAM</p>
        <h2 class="section__header">Meet the Team Behind Blue Sky</h2>
        <p class="description">
            Our team of passionate professionals is committed to delivering the best travel experience for you.
        </p>
        <div class="plan__grid">
            <div class="plan__content">
                <span class="number">01</span>
                <h4>Somit Roka</h4>
                <p>CEO & Founder</p>
            </div>
            <div class="plan__content">
                <span class="number">02</span>
                <h4>Sujan Shrestha </h4>
                <p>Chief Operations Officer</p>
            </div>
            <div class="plan__content">
                <span class="number">03</span>
                <h4>Michael Johnson</h4>
                <p>Head of Customer Support</p>
            </div>
            <div class="plan__content">
                <span class="number">04</span>
                <h4>Emily Davis</h4>
                <p>Lead Developer</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section__container booking__container">
        <h2 class="section__header">Contact Us</h2>
        <p>If you have any questions or need assistance, please feel free to reach out to us:</p>
        <p><strong>Email:</strong> info@bluesky.com</p>
        <p><strong>Phone:</strong> +1 (123) 456-7890</p>
        <p><strong>Address:</strong> 123 Blue Sky Avenue, Sky City, SC 12345</p>
    </section>

    <?php include '../MainPage/footer.php'; ?>
</body>
</html>