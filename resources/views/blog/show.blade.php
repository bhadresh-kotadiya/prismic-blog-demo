<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $blog->data->title[0]->text }} - Blog Haven</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f4f4;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .blog-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .blog-header h1 {
            font-size: 36px;
            color: #6b48ff;
        }

        .blog-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }

        .blog-content {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .blog-content p {
            font-size: 16px;
            line-height: 1.6;
            color: #666;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #6b48ff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #fff;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
            margin-top: 40px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="blog-header">
            <h1>{{ $blog->data->title[0]->text }}</h1>
        </div>
        @if (isset($blog->data->featured_image->url))
            <div class="blog-image">
                <img src="{{ $blog->data->featured_image->url }}" alt="{{ $blog->data->title[0]->text }}">
            </div>
        @endif
        <div class="blog-content">
            @if (isset($blog->data->content[0]->text))
                <p>{{ $blog->data->content[0]->text }}</p>
            @else
                <p>No content available.</p>
            @endif
        </div>
        <a href="{{ route('welcome') }}" class="back-link">← Back to Blog Haven</a>
    </div>
    <footer>
        <p>© 2025 Blog Haven. All rights reserved.</p>
    </footer>
</body>

</html>
