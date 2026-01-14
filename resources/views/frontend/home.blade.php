<!DOCTYPE html>
<html lang="en">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Arial', sans-serif;
        line-height: 1.6;
        color: #333;
    }

    header {
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        padding: 1rem 0;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .header-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-size: 2rem;
        font-weight: bold;
        color: #fff;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 2rem;
    }

    nav a {
        color: #fff;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s;
    }

    nav a:hover {
        color: #ff6b6b;
        transform: translateY(-2px);
    }

    .banner {
        position: relative;
        height: 500px;
        background: url('{{ asset('/storage/images/banner/'.$banners->image)}}') center/cover;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.4);
    }

    .banner-content {
        position: relative;
        z-index: 1;
        text-align: center;
        color: white;
    }

    .banner h1 {
        font-size: 3.5rem;
        margin-bottom: 0;
        animation: fadeInDown 1s;
        text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.5);
        font-weight: bold;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 3rem 20px;
    }

    .section-heading {
        text-align: center;
        margin-bottom: 3rem;
    }

    .section-heading h2 {
        font-size: 2.5rem;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .section-heading p {
        color: #666;
        font-size: 1.1rem;
    }

    /* Car Grid */
    .car-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 4rem;
    }

    .car-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        cursor: pointer;
    }

    .car-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .car-image {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
    }

    .car-info {
        padding: 1.5rem;
    }

    .car-info h3 {
        font-size: 1.4rem;
        margin-bottom: 0.5rem;
        color: #333;
    }

    .car-info p {
        color: #666;
        margin-bottom: 1rem;
    }

    .car-price {
        font-size: 1.5rem;
        color: #ff6b6b;
        font-weight: bold;
    }

    .car-details {
        display: flex;
        justify-content: space-between;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #eee;
    }

    .car-details span {
        font-size: 0.9rem;
        color: #888;
    }

    /* Inquiry Form */
    .inquiry-section {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        padding: 4rem 20px;
    }

    .form-container {
        max-width: 600px;
        margin: 0 auto;
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 2rem;
        color: #333;
        font-size: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #555;
        font-weight: 500;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.8rem;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #ff6b6b;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .checkbox-group {
        margin-bottom: 1.5rem;
    }

    .checkbox-group label {
        display: block;
        margin-bottom: 1rem;
        color: #555;
        font-weight: 500;
    }

    .checkbox-options {
        display: flex;
        flex-direction: column;
        gap: 0.8rem;
    }

    .checkbox-item {
        display: flex;
        align-items: center;
        padding: 0.8rem;
        background: #f8f9fa;
        border-radius: 8px;
        transition: all 0.3s;
    }

    .checkbox-item:hover {
        background: #e9ecef;
    }

    .checkbox-item input {
        width: auto;
        margin-right: 0.8rem;
        cursor: pointer;
        width: 18px;
        height: 18px;
    }

    .checkbox-item span {
        cursor: pointer;
        user-select: none;
    }

    .submit-btn {
        width: 100%;
        padding: 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }

    /* Footer */
    footer {
        background: #2c3e50;
        color: white;
        padding: 3rem 20px;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .footer-section h3 {
        margin-bottom: 1rem;
        font-size: 1.3rem;
    }

    .footer-section ul {
        list-style: none;
    }

    .footer-section ul li {
        margin-bottom: 0.5rem;
    }

    .footer-section a {
        color: #bdc3c7;
        text-decoration: none;
        transition: color 0.3s;
    }

    .footer-section a:hover {
        color: #ff6b6b;
    }

    .footer-bottom {
        text-align: center;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #34495e;
        color: #bdc3c7;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .header-container {
            flex-direction: column;
            gap: 1rem;
        }

        nav ul {
            flex-direction: column;
            gap: 0.5rem;
            text-align: center;
        }

        .banner h1 {
            font-size: 2.5rem;
        }

        .banner {
            height: 350px;
        }

        .car-grid {
            grid-template-columns: 1fr;
        }

        .section-heading h2 {
            font-size: 2rem;
        }
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>
</head>

<body>
    <header>
        <div class="header-container">
            <div class="logo">MySite</div>
            <nav>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#inquiry">Inquiry</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="banner" id="home">
        <div class="banner-content">
            <h1>{{$banners->title}}</h1>
        </div>
    </section>
    <section class="container" id="cars">
        <div class="section-heading">
            <h2>Most Searched Cars</h2>
        </div>
        <div class="car-grid">
            @foreach($mostCars as $car)
            <div class="car-card">
                <div class="car-image"><img src="{{ asset('storage/images/car/'.$car->image)}}" alt="car image"></div>
                <div class="car-info">
                    <h3>{{ $car->name }}</h3>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section class="container">
        <div class="section-heading">
            <h2>Latest Cars</h2>
        </div>
        <div class="car-grid">
            @foreach($latestCars as $car)
            <div class="car-card">
                <div class="car-image"><img src="{{ asset('storage/images/car/'.$car->image)}}" alt="car image"></div>
                <div class="car-info">
                    <h3>{{ $car->name }}</h3>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    <section class="inquiry-section" id="inquiry">
        <div class="form-container">
            <h2>Car Inquiry Form</h2>
            @if(session('success'))
            <div class="success-message text-success" id="successMessage">
                {{ session('success') }}
            </div>
            @endif
            <form action="{{ route('enquiry.store') }}" method="post">
                @csrf
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name">
                    @error('name')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">
                    @error('phone')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email address">
                    @error('email')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address">Address *</label>
                    <textarea id="address" name="address" placeholder="Enter your complete address"></textarea>
                </div>

                <div class="checkbox-group">
                    <label>Car Type Preference *</label>
                    <div class="checkbox-options">
                        <div class="checkbox-item">
                            <input type="checkbox" id="hatchback" name="car_type[]" value="Hatchback">
                            <span>Hatchback</span>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="sedan" name="car_type[]" value="Sedan">
                            <span>Sedan</span>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="suv" name="car_type[]" value="SUV">
                            <span>SUV</span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Submit Inquiry</button>
            </form>
        </div>
    </section>

    <footer id="contact">
        <div class="footer-container">
            <div class="footer-section">
                <h3>About</h3>
                <p>This my dummy site </p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#inquiry">Inquiry</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <ul>
                    <li>info@carsdekho.com</li>
                    <li>+91 1800-123-4567</li>
                    <li>India</li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Follow Us</h3>
                <ul>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">Twitter</a></li>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">YouTube</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 My Site All rights reserved.</p>
        </div>
    </footer>
</body>

</html>