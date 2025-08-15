<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use App\Http\Requests\MovieRequest;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

 /**
 * @group Movies
 *
 * login user
 *
 * can see movie listings(with pagination)
 *
 * @authenticated
 *
 * @queryParam per_page int Optional. Number of movies per page. Default is 10. Example: 1
 *
 * @response 200 {
 *   "status": 1,
 *   "message": "Movies retrieved successfully",
 *   "data": {
 *     "current_page": 1,
 *     "data": [
 *       {
 *         "id": 1,
 *         "title": "Inception",
 *         "summary": "A mind-bending thriller...",
 *         "cover_image": "movies/abc123.jpg",
 *         "genres": "Sci-Fi,Action",
 *         "author": "Christopher Nolan",
 *         "tags": "thriller,dream",
 *         "imdb_rating": 8.8,
 *         "pdf_link": "https://example.com/movie.pdf",
 *         "created_at": "2025-08-14T00:00:00.000000Z",
 *         "updated_at": "2025-08-14T00:00:00.000000Z",
 *         "comments": [
 *           {
 *             "id": 1,
 *             "name": "John Doe",
 *             "email": "john@example.com",
 *             "comment": "Great movie!",
 *             "created_at": "2025-08-14T00:10:00.000000Z"
 *           }
 *         ]
 *       }
 *     ],
 *     "first_page_url": "http://localhost/api/movies?page=1",
 *     "last_page_url": "http://localhost/api/movies?page=1",
 *     "per_page": 1,
 *     "total": 1
 *   }
 * }
 *
 * @response 401 {
 *   "status": 0,
 *   "message": "Unauthenticated",
 *   "data": null
 * }
 */
public function index(Request $request)
{
    $perPage = $request->input('per_page', 10); // Default 10 items per page
    $movies = Movie::with('comments')->latest()->paginate($perPage);

    return response()->json([
        'status' => 1,
        'message' => 'Movies retrieved successfully',
        'data' => $movies
    ]);
}


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    /**
 * @group Movies
 *
 * Login user
 *
 * can create movies
 *
 * @bodyParam title string required Movie title. Example: Inception
 * @bodyParam summary string required Movie summary. Example: A mind-bending thriller...
 * @bodyParam cover_image file required Movie cover image file.
 * @bodyParam genres string required Movie genres (comma separated). Example: Sci-Fi,Action
 * @bodyParam author string required Movie author/director. Example: Christopher Nolan
 * @bodyParam tags string required Tags for the movie (comma separated). Example: thriller,dream
 * @bodyParam imdb_rating number required IMDb rating (0-10). Example: 8.8
 * @bodyParam pdf_link string required PDF download link. Example: https://example.com/movie.pdf
 *
 * @response 201 {
 *   "id": 1,
 *   "title": "Inception",
 *   "summary": "A mind-bending thriller...",
 *   "cover_image": "movies/abc123.jpg",
 *   "genres": "Sci-Fi,Action",
 *   "author": "Christopher Nolan",
 *   "tags": "thriller,dream",
 *   "imdb_rating": 8.8,
 *   "pdf_link": "https://example.com/movie.pdf",
 *   "created_at": "2025-08-14T00:00:00.000000Z",
 *   "updated_at": "2025-08-14T00:00:00.000000Z"
 * }
 */
    public function store(MovieRequest $request)
    {
        $imagePath = $request->file('cover_image')->store('movies', 'public');

        $movie = Movie::create([
            'title'       => $request->title,
            'summary'     => $request->summary,
            'cover_image' => $imagePath,
            'genres'      => $request->genres,
            'author'      => $request->author,
            'tags'        => $request->tags,
            'imdb_rating' => $request->imdb_rating,
            'pdf_link'    => $request->pdf_link,
        ]);

        return response()->json($movie, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

     /**
 * @group Movies
 *
 *Anyone can see movies detail
 *
 *(include relative comment && relative movies with top 7 related to current movie, based on the author, geners, tags, and IMDb rating)
 *
 *
 * @urlParam id int required The ID of the movie. Example: 1
 *
 * @response 200 {
 *   "status": 1,
 *   "message": "Movie retrieved successfully",
 *   "data": {
 *     "movie": {
 *       "id": 1,
 *       "title": "Inception",
 *       "summary": "A mind-bending thriller...",
 *       "cover_image": "movies/abc123.jpg",
 *       "genres": "Sci-Fi,Action",
 *       "author": "Christopher Nolan",
 *       "tags": "thriller,dream",
 *       "imdb_rating": 8.8,
 *       "pdf_link": "https://example.com/movie.pdf",
 *       "created_at": "2025-08-14T00:00:00.000000Z",
 *       "updated_at": "2025-08-14T00:00:00.000000Z",
 *       "comments": []
 *     },
 *     "related_movies": [
 *       {
 *         "id": 2,
 *         "title": "Interstellar",
 *         "genres": "Sci-Fi,Adventure",
 *         "author": "Christopher Nolan",
 *         "tags": "space,time",
 *         "imdb_rating": 8.6,
 *         "comments": []
 *       }
 *     ]
 *   }
 * }
 *
 * @response 404 {
 *   "status": 0,
 *   "message": "Movie not found"
 * }
 */

 public function show($id)
 {

     $movie = Movie::with('comments')->find($id);

     if (!$movie) {
         return response()->json([
             'status' => 0,
             'message' => 'Movie not found'
         ], 404);
     }


     $genres = explode(',', $movie->genres);
     $tags = explode(',', $movie->tags);
     $author = $movie->author;

     $relatedMovies = Movie::where('id', '!=', $movie->id)
         ->where(function ($query) use ($author, $genres, $tags) {
             $query->where('author', $author) // Same author
                   ->orWhere(function ($q) use ($genres) {
                       foreach ($genres as $genre) {
                           $q->orWhere('genres', 'like', "%$genre%");
                       }
                   })
                   ->orWhere(function ($q) use ($tags) {
                       foreach ($tags as $tag) {
                           $q->orWhere('tags', 'like', "%$tag%");
                       }
                   });
         })
         ->orderBy('imdb_rating', 'desc')            // Top-rated first
         ->orderByRaw("CHAR_LENGTH(genres) DESC")    // More genres = more relevant
         ->orderByRaw("CHAR_LENGTH(tags) DESC")      // More tags = more relevant
         ->take(7)                                   // Only 7 related movies
         ->with('comments')
         ->get();

     return response()->json([
         'status' => 1,
         'message' => 'Movie retrieved successfully',
         'data' => [
             'movie' => $movie,
             'related_movies' => $relatedMovies
         ]
     ]);
 }



   /**
 * @group Movies
 *
 * Login user
 *
 * can edit movies
 *
 * @authenticated
 *
 * @urlParam id int required The ID of the movie to edit. Example: 1
 *
 * @response 200 {
 *   "status": 1,
 *   "data": {
 *     "id": 1,
 *     "title": "Inception",
 *     "summary": "A mind-bending thriller about dreams within dreams.",
 *     "genres": "Sci-Fi,Action",
 *     "author": "Christopher Nolan",
 *     "tags": "thriller,dream",
 *     "imdb_rating": 8.8,
 *     "pdf_link": "https://example.com/movie.pdf",
 *     "cover_image": "movies/inception.jpg",
 *     "created_at": "2025-08-15T10:00:00.000000Z",
 *     "updated_at": "2025-08-15T11:00:00.000000Z"
 *   }
 * }
 *
 * @response 404 {
 *   "status": 0,
 *   "message": "Movie not found"
 * }
 */
public function edit($id)
{
    $movie = Movie::find($id);

    if (!$movie) {
        return response()->json([
            'status' => 0,
            'message' => 'Movie not found'
        ], 404);
    }

    return response()->json([
        'status' => 1,
        'data' => $movie
    ]);
}


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

 /**
 * @group Movies
 *
 * Login user
 *
 * can update movies
 *
 * @authenticated
 * @urlParam id int required The ID of the movie. Example: 1
 *
 * @bodyParam title string required Movie title. Example: Inception
 * @bodyParam summary string required Movie summary. Example: A mind-bending thriller...
 * @bodyParam cover_image file optional Movie cover image file.
 * @bodyParam genres string required Movie genres (comma separated). Example: Sci-Fi,Action
 * @bodyParam author string required Movie author/director. Example: Christopher Nolan
 * @bodyParam tags string required Tags for the movie (comma separated). Example: thriller,dream
 * @bodyParam imdb_rating number required IMDb rating (0-10). Example: 8.8
 * @bodyParam pdf_link string required PDF download link. Example: https://example.com/movie.pdf
 */
public function update(MovieRequest $request, $id)
{
    $movie = Movie::find($id);

    if (!$movie) {
        return response()->json([
            'status' => 0,
            'message' => 'Movie not found'
        ], 404);
    }


    $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'summary'     => 'required|string',
        'genres'      => 'required|string',
        'author'      => 'required|string|max:255',
        'tags'        => 'required|string',
        'imdb_rating' => 'required|numeric|min:0|max:10',
        'pdf_link'    => 'required|url',
        'cover_image' => 'nullable|file|mimes:jpg,jpeg,png|max:2048'
    ]);

    if ($request->hasFile('cover_image')) {
        if ($movie->cover_image) {
            Storage::delete('public/' . $movie->cover_image);
        }
        $validated['cover_image'] = $request->file('cover_image')->store('movies', 'public');
    } else {
        unset($validated['cover_image']);
    }


    $movie->update($validated);

    return response()->json([
        'status'  => 1,
        'message' => 'Movie updated successfully',
        'data'    => $movie
    ]);
}




    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

     /**
 * @group Movies
 *
 * Login user
 *
 * can delete movies
 *
 * @authenticated
 * @urlParam id int required The ID of the movie. Example: 1
 *
 * @response 200 {
 *   "status": 1,
 *   "message": "Movie deleted successfully"
 * }
 *
 * @response 404 {
 *   "status": 0,
 *   "message": "Movie not found"
 * }
 *
 * @response 401 {
 *   "status": 0,
 *   "message": "Unauthenticated",
 *   "data": null
 * }
 */

    public function destroy($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'status' => 0,
                'message' => 'Movie not found'
            ], 404);
        }
        if ($movie->cover_image) {
            Storage::delete('public/'.$movie->cover_image);
        }
        $movie->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Movie deleted successfully'
        ]);

    }

    /**
 * @group Movies
 *
 * Anyone can see movies
 *
 *  listings (with pagination)
 *
 * @queryParam per_page int Optional. Number of movies per page. Default is 10 Example: 1
 *
 * @response 200 {
 *   "status": 1,
 *   "message": "Movies retrieved successfully",
 *   "data": {
 *     "current_page": 1,
 *     "data": [
 *       {
 *         "id": 2,
 *         "title": "The Matrix",
 *         "summary": "A hacker discovers reality is an illusion...",
 *         "cover_image": "movies/matrix.jpg",
 *         "genres": "Sci-Fi,Action",
 *         "author": "The Wachowskis",
 *         "tags": "virtual reality,ai",
 *         "imdb_rating": 8.7,
 *         "pdf_link": "https://example.com/matrix.pdf",
 *         "created_at": "2025-08-14T00:00:00.000000Z",
 *         "updated_at": "2025-08-14T00:00:00.000000Z",
 *         "comments": []
 *       }
 *     ],
 *     "first_page_url": "http://localhost/api/public-movies?page=1",
 *     "last_page_url": "http://localhost/api/public-movies?page=1",
 *     "per_page": 1,
 *     "total": 1
 *   }
 * }
 */
public function publicIndex(Request $request)
{
    $perPage = $request->input('per_page', 10);
    $movies = Movie::with('comments')->latest()->paginate($perPage);

    return response()->json([
        'status' => 1,
        'message' => 'Movies retrieved successfully',
        'data' => $movies
    ]);
}


}