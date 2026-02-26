<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Haven</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f4f4;
            color: #333;
        }

        .hero {
            background: linear-gradient(135deg, #6b48ff, #00ddeb);
            color: white;
            text-align: center;
            padding: 60px 20px;
        }

        .hero h1 {
            font-size: 48px;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .blog-container {
            max-width: 1200px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            padding: 0 20px;
        }

        .blog-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .blog-card:hover {
            transform: translateY(-5px);
        }

        .blog-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .blog-card h2 {
            font-size: 24px;
            margin: 15px;
            color: #6b48ff;
        }

        .blog-card p {
            margin: 0 15px 15px;
            font-size: 16px;
            color: #666;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #fff;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <div class="hero">
        <h1>Welcome to Blog Haven</h1>
        <p>Discover stories that inspire and captivate.</p>
    </div>

    <!-- Blog Posts Section -->
    <div class="blog-container">
        @forelse ($blogs as $blog)
            <div class="blog-card">
                @if (isset($blog->data->featured_image->url))
                    <img src="{{ $blog->data->featured_image->url }}" alt="{{ $blog->data->title[0]->text }}">
                @else
                    <img src="https://via.placeholder.com/300x200" alt="Placeholder">
                @endif

                <h2>{{ $blog->data->title[0]->text }}</h2>
                @if (isset($blog->data->content[0]->text))
                    <p>{{ $blog->data->content[0]->text }}</p>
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
        <p>© 2025 Blog Haven. All rights reserved.</p>
    </footer>
</body>

</html>
