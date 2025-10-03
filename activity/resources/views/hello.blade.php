<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Brew & Bean Café</title>
  <style>
    /* CSS Reset & styling */
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #fff8f0;
      color: #4b3b2b;
    }
    header {
      background: #6f4e37;
      color: white;
      padding: 1rem 0;
      text-align: center;
      font-size: 2.5rem;
      font-weight: bold;
    }
    nav {
      background: #d2b48c;
      display: flex;
      justify-content: center;
      gap: 2rem;
      padding: 1rem 0;
      font-weight: 600;
    }
    nav a {
      color: #4b3b2b;
      text-decoration: none;
      font-size: 1.2rem;
      transition: color 0.3s ease;
    }
    nav a:hover {
      color: #3e2f1c;
      text-decoration: underline;
    }
    main {
      max-width: 900px;
      margin: 2rem auto;
      padding: 0 1rem;
    }
    section {
      margin-bottom: 3rem;
    }
    h2 {
      border-bottom: 2px solid #6f4e37;
      padding-bottom: 0.5rem;
      margin-bottom: 1rem;
      font-weight: 700;
    }
    .menu-list {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      list-style: none;
      padding: 0;
      max-width: 600px;
      margin: 0 auto;
    }
    .menu-list li {
      background: #e6ccb2;
      border-radius: 8px;
      padding: 1rem;
      font-weight: 600;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    #about p, #home p {
      max-width: 700px;
      margin: 0 auto;
      font-size: 1.1rem;
      color: #5a4532;
      text-align: center;
    }
    #contact address {
      font-style: normal;
      max-width: 500px;
      margin: 0 auto;
      line-height: 1.5;
      color: #5a4532;
      text-align: center;
    }
    footer {
      background: #6f4e37;
      color: white;
      text-align: center;
      padding: 1rem 0;
      font-size: 0.9rem;
    }
    .image-gallery {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 1rem;
      margin-top: 1rem;
    }
    .image-gallery img {
      width: 280px;
      height: 180px;
      border-radius: 10px;
      object-fit: cover;
      box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    }
    @media(max-width: 600px) {
      nav {
        flex-direction: column;
        gap: 1rem;
      }
      .menu-list {
        grid-template-columns: 1fr;
      }
      .image-gallery img {
        width: 100%;
        height: auto;
      }
    }
  </style>
</head>
<body>

<header>Brew & Bean Café</header>

<nav>
  <a href="#home">Home</a>
  <a href="#menu">Product</a>
  <a href="#about">About</a>
  <a href="#contact">Contact</a>
</nav>

<main>
  <section id="home">
    <h2>Welcome to Brew & Bean Café!</h2>
    <p>Your neighborhood spot for fresh, ethically sourced coffee and cozy vibes. From classic espresso to seasonal specialties, every cup is brewed with care.</p>

    <div class="image-gallery">
      <img src="{{ asset('images/1.jpg') }}" alt="Cup of coffee" />
      <img src="{{ asset('images/2.jpg') }}" alt="Coffee beans" />
      <img src="{{ asset('images/3.jpg') }}" alt="Cafe interior" />
    </div>
  </section>

  <section id="menu">
    <h2>Product</h2>
    <ul class="menu-list">
      <li><span>Espresso</span><span>$3</span></li>
      <li><span>Americano</span><span>$3.50</span></li>
      <li><span>Cappuccino</span><span>$4</span></li>
      <li><span>Latte</span><span>$4.50</span></li>
      <li><span>Cold Brew</span><span>$4.50</span></li>
      <li><span>Seasonal Special</span><span>$5</span></li>
    </ul>
    <p style="font-style: italic; text-align:center; margin-top: 10px;">*Vegan and gluten-free options available</p>
  </section>

  <section id="about">
    <h2>About Us</h2>
    <p>At Brew & Bean Café, we believe coffee is more than just a beverage — it’s a way to bring people together. Since opening our doors in 2015, our mission has been to serve ethically sourced, expertly roasted coffee in a warm, welcoming environment.
    We partner with small-scale farmers from around the world to bring you the freshest, highest-quality beans. Every batch is roasted in-house by our passionate team to highlight the unique flavors and aromas of each origin.
    Whether you’re stopping by for a quick espresso or settling in with a latte and a book, Brew & Bean Café is your neighborhood refuge for community, creativity, and connection. We invite you to savor every sip and enjoy the cozy atmosphere we’ve crafted just for you.</p>
  </section>

  <section id="contact">
    <h2>Contact Us</h2>
    <address>
      <strong>Location:</strong> 123 Coffee Manila<br />
      <strong>Hours:</strong> Mon-Fri: 7:00 AM – 8:00 PM | Sat-Sun: 8:00 AM – 9:00 PM<br />
      <strong>Phone:</strong> (555) 123-4567<br />
      <strong>Email:</strong> @brewandbeancafe.com</a>
    </address>
    <p style="text-align:center; margin-top: 1rem;">
      Follow us on  
      <a href="#" style="color:#6f4e37; font-weight:bold; text-decoration:none;">Instagram</a> |  
      <a href="#" style="color:#6f4e37; font-weight:bold; text-decoration:none;">Facebook</a> |  
      <a href="#" style="color:#6f4e37; font-weight:bold; text-decoration:none;">Twitter</a>
    </p>
  </section>
</main>
</body>
</html>
