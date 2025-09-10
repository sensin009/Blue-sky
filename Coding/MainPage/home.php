<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="home.css" />
    <title>FRS | Blue Sky</title>

    <script>
        // JavaScript function to validate the form
        function validateForm() {
            const classSelect = document.getElementById('class_type');
            const departureSelect = document.getElementById('departure');
            const destinationSelect = document.getElementById('destination');
            const departureDate = document.getElementById('departureDate');
            const returnDate = document.getElementById('returnDate');
            const adultCount = document.getElementById('adultCount');
            const childCount = document.getElementById('childCount');
            const errorMessage = document.getElementById('error-message');
    
            errorMessage.textContent = ""; // Clear previous error message
    
            if (classSelect.value === "") {
                errorMessage.textContent = "Please select a travel class.";
                return false;
            }
            if (departureSelect.value === "") {
                errorMessage.textContent = "Please select a departure city.";
                return false;
            }
            if (destinationSelect.value === "") {
                errorMessage.textContent = "Please select a destination city.";
                return false;
            }
            if (departureDate.value === "") {
                errorMessage.textContent = "Please select a departure date.";
                return false;
            }
    
            // Ensure that the departure date is not in the past
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Set the time to midnight to only compare dates
            const depDate = new Date(departureDate.value);
            if (depDate < today) {
                errorMessage.textContent = "Departure date cannot be in the past.";
                return false;
            }
    
            if (adultCount.value === "" || childCount.value === "") {
                errorMessage.textContent = "Please select the number of adults and children.";
                return false;
            }
    
            // Ensure that at least one adult or child is selected
            if (adultCount.value === "0" && childCount.value === "0") {
                errorMessage.textContent = "Please select at least one adult or one child.";
                return false;
            }
    
            if (returnDate.value && new Date(returnDate.value) < depDate) {
                errorMessage.textContent = "Return date cannot be before departure date.";
                return false;
            }
    
            return true; // Form is valid
        }
    </script>
    
</head>
<body>
    <?php include '../MainPage/navbar.php'; // Adjust the path if navbar.php is in a different directory ?>

    <header class="section__container header__container">
        <h1 class="section__header">Find And Book<br />A Great Experience</h1>
        <img src="assets/header.jpg" alt="A scenic view of a blue sky" />
    </header>

    <section class="section__container booking__container">
        <form id="flightBookingForm" action="../MainPage/search.php" method="post" onsubmit="return validateForm()">
            <h3>Flight Details</h3>

            <div id="error-message" style="color: red;"></div>

            <label for="class_type">Class Type:</label>
            <select id="class_type" name="class_type" required>
                <option value="">Select Class</option>
                <option value="economy">Economy Class</option>
                <option value="business">Business Class</option>
                <option value="first">First Class</option>
            </select>

            <label for="departure">Departure City:</label>
            <select id="departure" name="departure" required>
                <option value="">Select Departure City</option>
                <option value="Kathamandu">Kathamandu</option>
                <option value="Pokahara">Pokahara</option>
                <option value="Lubini">Lubini</option>
                <option value="Nepalgunj">Nepalgunj</option>
                <option value="Dhangadhi">Dhangadhi</option>
            </select>

            <label for="destination">Destination City:</label>
            <select id="destination" name="destination" required>
                <option value="">Select Destination City</option>
                <option value="Bhairahawa">Bhairahawa</option>
                <option value="Bharatpur">Bharatpur</option>
                <option value="Biratnagar">Biratnagar</option>
                <option value="Dolpa">Dolpa</option>
                <option value="Jumala">Jumala</option>
            </select>

            <label for="departureDate">Departure Date:</label>
            <input type="date" id="departureDate" name="departureDate" required />

            <label for="returnDate">Return Date (optional):</label>
            <input type="date" id="returnDate" name="returnDate" />

            <h3>Passenger Information</h3>
            <label for="adultCount">Number of Adults:</label>
            <select id="adultCount" name="adultCount" required>
                <option value="">Select Number of Adults</option>
                <option value="0">0</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
                <option value="9">9</option>
                <option value="10">10</option>
                <option value="11">11</option>
                <option value="12">12</option>
                <option value="13">13</option>
                <option value="14">14</option>
                <option value="15">15</option>
            </select>

            <label for="childCount">Number of Children:</label>
            <select id="childCount" name="childCount" required>
                <option value="">Select Number of Children</option>
                <option value="0">0</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
                <option value="9">9</option>
                <option value="10">10</option>
                <option value="11">11</option>
                <option value="12">12</option>
                <option value="13">13</option>
                <option value="14">14</option>
                <option value="15">15</option>
            </select>

            <input type="submit" value="Search Now" class="btn" />
        </form>
    </section>

    <section class="section__container plan__container">
        <p class="subheader">TRAVEL SUPPORT</p>
        <h2 class="section__header">Plan your travel with confidence</h2>
        <p class="description">
            Find help with your bookings and travel plans, and see what to expect
            along your journey.
        </p>
        <div class="plan__grid">
            <div class="plan__content">
                <span class="number">01</span>
                <h4>Travel Requirements for Dubai</h4>
                <p>
                    Stay informed and prepared for your trip to Nepal with essential
                    travel requirements, ensuring a smooth and hassle-free experience in
                    this vibrant and captivating city.
                </p>
                <span class="number">02</span>
                <h4>Multi-risk travel insurance</h4>
                <p>
                    Comprehensive protection for your peace of mind, covering a range of
                    potential travel risks and unexpected situations.
                </p>
                <span class="number">03</span>
                <h4>Travel Requirements by destinations</h4>
                <p>
                    Stay informed and plan your trip with ease, as we provide up-to-date
                    information on travel requirements specific to your desired
                    destinations.
                </p>
            </div>
            <div class="plan__image">
                <img src="assets/plan-1.jpg" alt="Travel requirements for Dubai" />
                <img src="assets/plan-2.jpg" alt="Travel insurance options" />
                <img src="assets/plan-3.jpg" alt="Travel information resources" />
            </div>
        </div>
    </section>

    <?php include '../MainPage/footer.php'; ?>
      </body>
      </html>
