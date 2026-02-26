<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Haven</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f4f4;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero {
            position: relative;
            height: 100vh;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1506748686214-e9df14d4d9d0?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') no-repeat center center/cover;
            opacity: 0.3;
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            animation: zoomIn 1.5s ease;
        }

        @keyframes zoomIn {
            from { transform: scale(0.5); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .hero h1 {
            font-size: 80px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 5px;
            text-shadow: 4px 4px 10px rgba(0, 0, 0, 0.5);
        }

        .hero p {
            font-size: 24px;
            margin-top: 10px;
            opacity: 0.9;
        }

        /* Blog Container */
        .blog-container {
            max-width: 1200px;
            margin: 80px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            padding: 0 20px;
        }

        .blog-card {
            background: linear-gradient(145deg, #ffffff, #e6e6e6);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            position: relative;
            opacity: 0;
            animation: slideUp 0.8s ease forwards;
        }

        .blog-card:nth-child(1) { animation-delay: 0s; }
        .blog-card:nth-child(2) { animation-delay: 0.2s; }
        .blog-card:nth-child(3) { animation-delay: 0.4s; }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .blog-card:hover {
            transform: translateY(-10px) rotate(1deg);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .blog-image {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .blog-card:hover .blog-image img {
            transform: scale(1.1);
        }

        .blog-card h2 {
            font-size: 28px;
            margin: 20px;
            color: #1e3c72;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .blog-card h2 a {
            color: #1e3c72;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .blog-card h2 a:hover {
            color: #3498db;
        }

        .blog-card p {
            margin: 0 20px 20px;
            font-size: 16px;
            color: #666;
            line-height: 1.8;
        }

        /* Footer */
        footer {
            background: #1e3c72;
            color: white;
            padding: 50px 20px;
            text-align: center;
            position: relative;
        }

        .footer-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .social-links a {
            color: white;
            margin: 0 20px;
            font-size: 32px;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .social-links a:hover {
            transform: scale(1.2);
            color: #3498db;
        }

        .newsletter {
            margin: 30px 0;
        }

        .newsletter p {
            font-size: 20px;
            margin-bottom: 15px;
        }

        .newsletter input {
            padding: 15px;
            border: none;
            border-radius: 50px;
            width: 300px;
            margin-right: 10px;
            font-size: 16px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .newsletter button {
            padding: 15px 30px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .newsletter button:hover {
            background: #2a5298;
            transform: scale(1.05);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 { font-size: 50px; }
            .hero p { font-size: 20px; }
            .blog-card h2 { font-size: 24px; }
            .newsletter input { width: 250px; }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero">
        <div class="hero-content">
            <h1>Blog Haven</h1>
            <p>Explore stories that inspire and captivate</p>
        </div>
    </div>

    <!-- Blog Container -->
    <div class="blog-container">
        @forelse ($blogs as $blog)
            <div class="blog-card">
                <div class="blog-image">
                    @if (isset($blog->data->featured_image->url))
                        <img src="{{ $blog->data->featured_image->url }}" alt="{{ $blog->data->title[0]->text }}">
                    @else
                        <img src="https://via.placeholder.com/350x250" alt="Placeholder">
                    @endif
                </div>
                <h2>
                    <a href="{{ route('blog.show', $blog->id) }}">{{ $blog->data->title[0]->text }}</a>
                </h2>
                @if (isset($blog->data->content[0]->text))
                    <p>{{ Str::limit($blog->data->content[0]->text, 120) }}</p>
                @else
                    <p>No content available.</p>
                @endif
            </div>
        @empty
            <p>No blog posts found.</p>
        @endforelse
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
            <div class="newsletter">
                <p>Subscribe to our newsletter</p>
                <form>
                    <input type="email" placeholder="Enter your email">
                    <button type="submit">Subscribe</button>
                </form>
            </div>
            <p>© 2025 Blog Haven. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
