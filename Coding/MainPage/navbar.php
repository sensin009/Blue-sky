<!-- navbar.php -->
<nav>
        <a href="Home.php"><div class="nav__logo">Blue Sky</div></a>
        <ul class="nav__links">
            <li class="link"><a href="../MainPage/Home.php">Home</a></li>
            <li class="link"><a href="../MainPage/about.php">About</a></li>
            <li class="link"><a href="../MainPage/offer.php">Offers</a></li>
            <li class="link"><a href="../ContactForm/Contact.html">Contact Us</a></li>
            <li class="link"><a href="../MainPage/my_ticket.php">My Tickets</a></li>
        </ul>
        <a href="../MainPage/logout.php">
            <button class="logout-button">Logout</button>
        </a>
    </nav>

<!-- Include this in your CSS file (e.g., styles.css) -->
<style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap");
        :root {
    --primary-color: #3d5cb8;
    --primary-color-dark: #334c99;
    --text-dark: #0f172a;
    --text-light: #64748b;
    --extra-light: #f1f5f9;
    --white: #ffffff;
    --max-width: 1200px;
      }
      * {
    padding: 0;
    margin: 0;
    box-sizing: border-box;
}

.section__container {
    max-width: var(--max-width);
    margin: auto;
    padding: 5rem 1rem;
}

.section__header {
    font-size: 2.5rem;
    font-weight: 600;
    line-height: 3rem;
    color: var(--text-dark);
}

a {
    text-decoration: none;
}
    body {
    font-family: "Poppins", sans-serif;
}

nav {
    max-width: var(--max-width);
    margin: auto;
    padding: 1rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    position: sticky;
    top: 0;
    background-color: var(--white);
    z-index: 100;
}

.nav__logo {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-dark);
}

.nav__links {
    list-style: none;
    display: flex;
    align-items: center;
    gap: 2rem;
}
.link a {
    font-weight: 500;
    color: var(--text-light);
    transition: 0.3s;
}

.link a:hover {
    color: var(--text-dark);
}
.logout-button {
    padding: 0.75rem 2rem;
    outline: none;
    border: none;
    font-size: 1rem;
    font-weight: 500;
    color: var(--white);
    border-radius: 2rem;
    cursor: pointer;
    transition: 0.3s;
    background-color: #FF5733 !important;
    /* Use with caution */
}

.logout-button:hover {
    background-color: #a42306 !important;
    /* Use with caution */
}

</style>
