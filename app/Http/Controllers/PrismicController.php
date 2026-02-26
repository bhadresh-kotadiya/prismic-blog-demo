<?php
namespace App\Http\Controllers;

use Prismic\Api;
use Prismic\Predicates;

class PrismicController extends Controller
{
    // public function index()
    // {
    //     // Initialize the Prismic API
    //     $api = Api::get(env('PRISMIC_URL'));

    //     // Query all documents of type "page"
    //     $response = $api->query(
    //         Predicates::at('document.type', 'blog')
    //     );

    //     // Pass the results to a view
    //     $blogs = $response->results;
    //     return view('welcome', compact('blogs'));
    // }

    public function index()
    {
        $apiUrl = env('PRISMIC_URL');
        $apiToken = env('PRISMIC_TOKEN', null);

        try {
            $api = Api::get($apiUrl, $apiToken);
            if (!$api) {
                dd("Failed to connect to Prismic at: $apiUrl");
            }

            $response = $api->query(Predicates::at('document.type', 'blog'));
            $blogs = $response->results;
        } catch (\Exception $e) {
            dd("Error: " . $e->getMessage());
        }

        return view('blog.index', compact('blogs'));
    }

    public function show($id)
    {
        $apiUrl = env('PRISMIC_URL');
        $apiToken = env('PRISMIC_TOKEN', null);

        try {
            $api = Api::get($apiUrl, $apiToken);
            if (!$api) {
                dd("Failed to connect to Prismic at: $apiUrl");
            }

            $blog = $api->getByID($id);
            if (!$blog) {
                abort(404, 'Blog post not found');
            }

            return view('blog.show', compact('blog'));
        } catch (\Exception $e) {
            dd("Error: " . $e->getMessage());
        }
    }
}
