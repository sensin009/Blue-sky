<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="offers.css" />
    <title>FRS | Special Offers</title>
    <style>
        /* General Styles */
        body {
            font-family: "Poppins", sans-serif;
            background-color: #ffffff;
            color: #0f172a;
        }

        .section__container {
            max-width: 1200px;
            margin: auto;
            padding: 2rem 1rem;
        }

        .section__header {
            font-size: 2.5rem;
            font-weight: 600;
            line-height: 3rem;
            color: #0f172a;
            text-align: center;
            margin-bottom: 1rem;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            background-color: #3d5cb8;
            border: none;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }

        .btn:hover {
            background-color: #334c99;
            transform: scale(1.05);
        }

        /* Header Section */
        .header__container {
            text-align: center;
            padding: 4rem 1rem;
            background-color: #ffffff;
            color: #fff;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        .header__container h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .header__container img {
            width: 100%;
            max-width: 600px;
            height: auto;
            border-radius: 8px;
            margin-top: 2rem;
        }

        /* Offers Grid */
        .offers__grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .offer__card {
            background-color: #fff;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease-in-out;
        }

        .offer__card:hover {
            transform: translateY(-10px);
        }

        .offer__card img {
            width: 100%;
            max-width: 250px;
            height: auto;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .offer__card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .offer__card p {
            font-size: 1rem;
            color: #64748b;
            margin-bottom: 1.5rem;
        }

        /* Newsletter Section */
        .newsletter__container {
    text-align: center;
    padding: 4rem 1rem;
    background-color: #ffffff; /* Set background color to white */
    color: #000000; /* Set text color to black */
    border-radius: 8px;
    margin-top: 2rem;
}

.newsletter__container h2 {
    font-size: 2rem;
    margin-bottom: 1rem;
    color: #000000; /* Ensure the heading text is black */
}

.newsletter__container p {
    font-size: 1rem;
    margin-bottom: 2rem;
    color: #000000; /* Ensure the paragraph text is black */
}

.newsletter__container form {
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.newsletter__container input[type="email"] {
    padding: 12px;
    font-size: 16px;
    border: 1px solid #ccc; /* Add a border for better visibility */
    border-radius: 8px;
    width: 300px;
    max-width: 100%;
    background-color: #ffffff; /* Ensure input background is white */
    color: #000000; /* Ensure input text is black */
}

.newsletter__container .btn {
    background-color: #3d5cb8; /* Set button background color */
    color: #ffffff; /* Set button text color to white */
}

.newsletter__container .btn:hover {
    background-color: #334c99; /* Darken button on hover */
    color: #ffffff; /* Ensure button text remains white on hover */
}

        /* Responsive Design */
        @media (max-width: 768px) {
            .header__container h1 {
                font-size: 2rem;
            }

            .offers__grid {
                grid-template-columns: 1fr;
            }

            .newsletter__container form {
                flex-direction: column;
                align-items: center;
            }

            .newsletter__container input[type="email"] {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <?php include '../MainPage/navbar.php'; ?>

    <!-- Header Section -->
    <header class="section__container header__container">
        <h1 class="section__header">Exclusive Flight Offers</h1>
        <img src="../MainPage/assets/2.png" alt="Special travel deals" />
    </header>

    <!-- Offers Section -->
    <section class="section__container offers__container">
        <h2>Limited Time Offers</h2>
        <div class="offers__grid">
            <!-- Offer 1 -->
            <div class="offer__card">
                <img src="../MainPage/assets/30.jpg" alt="Discount on flights to Nepal" />
                <h3>Nepal Getaway - 30% Off</h3>
                <p>Book now and enjoy 30% off flights to Nepal. Limited seats available!</p>
                <a href="booknow.php" class="btn">Book Now</a>
            </div>

            <!-- Offer 2 -->
            <div class="offer__card">
                <img src="../MainPage/assets/kathamandu.jpg" alt="Kathmandu vacation package" />
                <h3>Kathmandu Dream Vacation</h3>
                <p>Special flight and hotel package to Kathmandu. Experience culture like never before.</p>
                <a href="booknow.php" class="btn">Book Now</a>
            </div>

            <!-- Offer 3 -->
            <div class="offer__card">
                <img src="../MainPage/assets/seat.jpg" alt="Business class deal" />
                <h3>Business Class Upgrade</h3>
                <p>Upgrade to Business Class for just NPR 90000 on select flights to Nepal.</p>
                <a href="booknow.php" class="btn">Upgrade Now</a>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="section__container newsletter__container">
        <h2>Stay Updated on New Deals</h2>
        <p>Subscribe to our newsletter and never miss a travel offer!</p>
        <form action="#" method="post">
            <input type="email" placeholder="Enter your email" required />
            <button type="submit" class="btn">Subscribe</button>
        </form>
    </section>

    <?php include '../MainPage/footer.php'; ?>
</body>
</html>