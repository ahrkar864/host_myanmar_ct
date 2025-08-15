<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{


/**
 * @group Movies
 *
 * Anyone can comment on the movie
 *
 *(Commenter required a valid email address to comment)
 *
 * @urlParam id int required The ID of the movie to comment on. Example: 1
 *
 * @bodyParam name string required Name of the commenter. Example: Jane Doe
 * @bodyParam email string required Email of the commenter. Example: jane@example.com
 * @bodyParam comment string required The comment content. Example: Loved this movie!
 *
 * @response 200 {
 *   "status": 1,
 *   "message": "Comment added successfully",
 *   "data": {
 *     "id": 1,
 *     "movie_id": 1,
 *     "name": "Jane Doe",
 *     "email": "jane@example.com",
 *     "comment": "Loved this movie!",
 *     "created_at": "2025-08-14T00:10:00.000000Z",
 *     "updated_at": "2025-08-14T00:10:00.000000Z"
 *   }
 * }
 *
 * @response 404 {
 *   "status": 0,
 *   "message": "Movie not found"
 * }
 *
 * @response 422 {
 *   "status": 0,
 *   "message": "Validation error",
 *   "errors": {
 *     "email": ["The email field is required."]
 *   }
 * }
 */
    public function store(Request $request, $movieId)
    {
        $movie = Movie::find($movieId);
        if (!$movie) {
            return response()->json([
                'status' => 0,
                'message' => 'Movie not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'comment' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $comment = Comment::create([
            'movie_id' => $movie->id,
            'name' => $request->name,
            'email' => $request->email,
            'comment' => $request->comment
        ]);

        return response()->json([
            'status' => 1,
            'message' => 'Comment added successfully',
            'data' => $comment
        ]);
    }


}
