<link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet" />
<footer class="footer">
        <div class="section__container footer__container">
          <div class="footer__col">
            <h3>Blue Sky</h3>
            <p>
              Where Excellence Takes Flight. With a strong commitment to customer
              satisfaction and a passion for air travel, Blue Sky Airlines offers
              exceptional service and seamless journeys.
            </p>
            <p>
              From friendly smiles to state-of-the-art aircraft, we connect the
              world, ensuring safe, comfortable, and unforgettable experiences.
            </p>
          </div>
          <div class="footer__col">
            <h4>INFORMATION</h4>
            <p>Home</p>
            <p>About</p>
            <p>Offers</p>
            <p>Seats</p>
            <p>Destinations</p>
          </div>
          <div class="footer__col">
            <h4>CONTACT</h4>
            <p>Support</p>
            <p>Media</p>
            <p>Socials</p>
          </div>
        </div>
        <div class="section__container footer__bar">
          <p>Copyright © 2023 Blue Sky. All rights reserved.</p>
          <div class="socials">
            <span><i class="ri-facebook-fill"></i></span>
            <span><i class="ri-twitter-fill"></i></span>
            <span><i class="ri-instagram-line"></i></span>
            <span><i class="ri-youtube-fill"></i></span>
          </div>
        </div>
      </footer>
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
              body {
          font-family: "Poppins", sans-serif;
      }
      .footer {
          background-color: var(--primary-color);
      }

      .footer__container {
          display: grid;
          grid-template-columns: 2fr repeat(2, 1fr);
          gap: 5rem;
      }

      .footer__col h3 {
          font-size: 1.5rem;
          font-weight: 500;
          color: var(--white);
          margin-bottom: 1rem;
      }

      .footer__col h4 {
          font-size: 1.2rem;
          font-weight: 500;
          color: var(--white);
          margin-bottom: 1rem;
      }

      .footer__col p {
          color: var(--extra-light);
          margin-bottom: 1rem;
          cursor: pointer;
          transition: 0.3s;
      }

      .footer__col p:hover {
          color: var(--white);
      }

      .footer__bar {
          padding: 0.5rem;
          display: flex;
          align-items: center;
          justify-content: space-between;
          gap: 1rem;
          border-top: 1px solid var(--extra-light);
      }

      .footer__bar p {
          font-size: 0.9rem;
          color: var(--extra-light);
      }

      .socials {
          display: flex;
          align-items: center;
          gap: 1rem;
      }

      .socials span {
          font-size: 1.2rem;
          color: var(--extra-light);
      }
</Style>